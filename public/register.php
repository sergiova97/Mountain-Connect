<?php
require_once __DIR__ . "/../includes/functions.php";
include_once __DIR__ . "/../includes/header.php";
$errors = [];

$formFields = require __DIR__ . "/../config/formFields.php";
$requiredFields = $formFields['register'];

$formOptions = require __DIR__ . "/../config/formOptions.php";
$expLevels = $formOptions['register']['expLevels'];
$specialties = $formOptions['register']['specialties'];
$provinces = $formOptions['register']['provinces'];

/**
 * Validates a user entry form and fills an array of error messages if validation fails.
 * 
 * Note: for security reasons, existing email is only checked if there are no other errors.
 * @param array $entry User input data
 * @param array $requiredFields Required form fields
 * @return array $errors Error messages. Empty if no empty field
 */
function validateEntry(array $entry, array $requiredFields): array {

    $errors = validateForm($entry, $requiredFields);

    if (empty($errors)) {
        $username = $entry['username'];
        $email = $entry['email'];
        $password = $entry['password'];
        $confirmPassword = $entry['confirmPassword'];

        if (!isValidEmail($email)) {
            $errors['email'] = "Formato de email incorrecto";
        }

        if (strlen($password) < 6) {
            $errors['password'] = "La contraseña debe tener al menos 6 caracteres";
        }

        if (!stringMatch($password, $confirmPassword)) {
            $errors['password'] = "Las contraseñas no coinciden";
            $errors['confirmPassword'] = "Las contraseñas no coinciden";
        }

        if (empty($errors) && isset($_SESSION['users'][$username])) {
            $errors['username'] = "Ya existe una cuenta con ese nombre de usuario";
        }

        $users = $_SESSION['users'] ?? [];
        $matches = array_filter($users, fn($u) => $u['email'] == $email);
        
        if (empty($errors) && !empty($matches)) {
            $errors['email'] = "Ya existe una cuenta con ese email";
        }
    }

    return $errors;
}

if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die("Error de seguridad");
    }

    $errors = validateEntry($_POST, $requiredFields);

    if (empty($errors)) {
        $user = [
            'userID'    => $_SESSION['users'] ? count($_SESSION['users']) : 0,
            'username'   => $_POST['username'],
            'email'      => $_POST['email'],
            'password'   => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'passwordNoHash' => $_POST['password'], //TODO: delete
            'level'      => $_POST['level'],
            'specialty'  => $_POST['specialty'],
            'province'   => $_POST['province'],
        ];

        $_SESSION['users'][$user['username']] = $user;
        $_SESSION['user'] = [
            'userID' => $user['userID'],
            'username' => $user['username']
        ];
        
        header('Location: index.php');
        exit();
    }
}

?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h2 class="text-center mb-4">Registro de usuario</h2>

        <form action="register.php" method="post" class="p-4 border rounded bg-light shadow-sm">
            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

            <div class="mb-3">
                <label for="username" class="form-label">Nombre de usuario</label>
                <?php if (!empty($errors['username'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['username']); ?></span>
                <?php endif; ?>
                <input 
                    type="text" 
                    class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : ''; ?>" 
                    id="username"   
                    name="username" 
                    placeholder="Introduce tu nombre de usuario"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <?php if (!empty($errors['email'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['email']); ?></span>
                <?php endif; ?>
                <input 
                    type="email" 
                    class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>" 
                    id="email" 
                    name="email" 
                    placeholder="nombre@ejemplo.com"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <?php if (!empty($errors['password'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['password']); ?></span>
                <?php endif; ?>
                <input 
                    type="password" 
                    class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>" 
                    id="password" 
                    name="password" 
                    placeholder="Mínimo 6 caracteres">
            </div>

            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
                <?php if (!empty($errors['confirmPassword'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['confirmPassword']); ?></span>
                <?php endif; ?>
                <input 
                    type="password" 
                    class="form-control <?php echo !empty($errors['confirmPassword']) ? 'is-invalid' : ''; ?>" 
                    id="confirmPassword" 
                    name="confirmPassword" 
                    placeholder="Repite la contraseña">
            </div>

            <div class="mb-3">
                <label for="level" class="form-label">Nivel de experiencia</label>
                <?php if (!empty($errors['level'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['level']); ?></span>
                <?php endif; ?>
                <select 
                    class="form-select <?php echo !empty($errors['level']) ? 'is-invalid' : ''; ?>" 
                    id="level" 
                    name="level" 
                    required>
                    <option value="">Selecciona tu nivel</option>
                    <?php foreach ($expLevels as $i => $level): ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= (isset($_POST['level']) && $_POST['level'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="specialty" class="form-label">Especialidad</label>
                <?php if (!empty($errors['specialty'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['specialty']); ?></span>
                <?php endif; ?>
                <select 
                    class="form-select <?php echo !empty($errors['specialty']) ? 'is-invalid' : ''; ?>" 
                    id="specialty" 
                    name="specialty" 
                    required>
                    <option value="">Selecciona una especialidad</option>
                    <?php foreach ($specialties as $i => $spec): ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= (isset($_POST['specialty']) && $_POST['specialty'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($spec) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="province" class="form-label">Provincia</label>
                <?php if (!empty($errors['province'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['province']); ?></span>
                <?php endif; ?>
                <select 
                    class="form-select <?php echo !empty($errors['province']) ? 'is-invalid' : ''; ?>" 
                    id="province" 
                    name="province" 
                    required>
                    <option value="">Selecciona tu provincia</option>
                    <?php foreach ($provinces as $i => $province): ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= (isset($_POST['province']) && $_POST['province'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($province) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus me-2"></i>Registrarse
                </button>
            </div>
        </form>
    </div>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php"
?>