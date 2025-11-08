<?php
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/auth_check.php";
include_once __DIR__ . "/../includes/header.php";
$errors = [];

$formFields = require __DIR__ . "/../config/formFields.php";
$requiredFields = $formFields['editProfile'];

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
function validateEntry(array $entry, array $requiredFields, array $user): array {

    $errors = validateForm($entry, $requiredFields);

    if (empty($errors)) {
        $newUsername = $entry['username'];
        $newEmail = $entry['email'];
        $password = $entry['password'] ?? '';

        if (!isValidEmail($newEmail)) {
            $errors['email'] = "Formato de email incorrecto";
        }

        if ($password != '' && strlen($password) < 6) {
            $errors['password'] = "La contraseña debe tener al menos 6 caracteres";
        }

        if (empty($errors) && $newUsername != $user['username'] && isset($_SESSION['users'][$newUsername])) {
            $errors['username'] = "Ya existe una cuenta con ese nombre de usuario";
        }

        $users = $_SESSION['users'] ?? [];
        $matches = array_filter($users, fn($u) => $u['email'] == $newEmail);
        
        if (empty($errors) && $newEmail != $user['email'] && !empty($matches)) {
            $errors['email'] = "Ya existe una cuenta con ese email";
        }
    }

    return $errors;
}

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$user = getUserByID($_SESSION['user']['userID']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die("Error de seguridad");
    }

    $errors = validateEntry($_POST, $requiredFields, $user);

    if (empty($errors)) {
        $newUser = [
            'userID'    => $user['userID'],
            'username'   => isset($_POST['username']) ? $_POST['username'] : $user['username'],
            'email'      => isset($_POST['email']) ? $_POST['email'] : $user['email'],
            'password'   => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'],
            'level'      => isset($_POST['level']) ? $_POST['level'] : $user['level'],
            'specialty'  => isset($_POST['specialty']) ? $_POST['specialty'] : $user['specialty'],
            'province'   => isset($_POST['province']) ? $_POST['province'] : $user['province']
        ];

        unset($_SESSION['users'][$user['username']]);
        $_SESSION['users'][$newUser['username']] = $newUser;
        $_SESSION['user'] = [
            'userID' => $newUser['userID'],
            'username' => $newUser['username']
        ];

        $user = getUserByID($_SESSION['user']['userID']);
    }
}
// TODO: hacer dos partes, una que muestre las actividades creadas, otra que muestre los datos de perfil y ahí el botón para editar perfil
?>

<div class="container my-5">
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
        <div class="alert alert-success text-center" role="alert">
            Datos modificados correctamente
        </div>
    <?php endif; ?>

    <form method="post" class="border p-4 rounded bg-light">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <div class="mb-3">
            <label for="username" class="form-label">Nombre de usuario</label>
            <?php if (!empty($errors['username'])): ?>
                <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['username']); ?></span>
            <?php endif; ?>
            <input 
                type="text" 
                name="username"
                id="username" 
                class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : ''; ?>" 
                value="<?= htmlspecialchars($user['username']) ?>">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <?php if (!empty($errors['email'])): ?>
                <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['email']); ?></span>
            <?php endif; ?>
            <input type="email" 
                name="email" 
                id="email" 
                class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>"
                value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nueva contraseña</label>
            <?php if (!empty($errors['password'])): ?>
                <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['password']); ?></span>
            <?php endif; ?>
            <input 
                type="password" 
                name="password" 
                id="password" 
                class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>"
                placeholder="Déjalo en blanco si no quieres cambiarla">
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
                    <?= ($user['level'] == $i) ? 'selected' : '' ?>>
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
                    <?= ($user['specialty'] == $i) ? 'selected' : '' ?>>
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
                    <?= ($user['province'] == $i) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($province) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="index.php" class="btn btn-outline-secondary">Ver mis Actividades</a>
        </div>
    </form>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php"
?>