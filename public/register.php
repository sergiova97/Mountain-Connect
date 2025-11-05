<?php
session_start();

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

/**
 * Validates a user entry form and returns an array of error messages if validation fails.
 * 
 * Note: for security reasons, existing email is only checked if there are no other errors.
 * @param array $entry User input data
 * @return array $errors Error messages. Empty if OK
 */
function validateEntry(array $entry): array {
    $errors = [];
    $email = trim($entry['email'] ?? '');
    $password = trim($entry['password'] ?? '');
    $confirmPassword = trim($entry['confirmPassword'] ?? '');

    if (empty(trim($entry['username'] ?? '')))
        $errors[] = "Nombre de usuario obligatorio";

    if (empty($email))
        $errors[] = "Email obligatorio";
    else if (!filter_var(trim($entry['email']), FILTER_VALIDATE_EMAIL))
        $errors[] = "Formato de email incorrecto";

    if (empty($password))
        $errors[] = "Contraseña obligatoria";
    else if (strlen($password) < 6)
        $errors[] = "Contraseña mínimo de 6 caracteres";

    if (empty($confirmPassword))
        $errors[] = "Confirmar contraseña obligatorio";

    if (!empty($password) && !empty($confirmPassword))
        if ($password != $confirmPassword)
            $errors[] = "Las contraseñas no coinciden";

    if ($entry['level'] == '')
        $errors[] = "Nivel obligatorio";

    if ($entry['specialty'] == '')
        $errors[] = "Especialidad obligatoria";

    if ($entry['province'] == '')
        $errors[] = "Provincia obligatoria";

    if (empty($errors) && isset($_SESSION['users'][$email]))
        $errors[] = "Ya existe un usuario con ese email";

    return $errors;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die("Error de seguridad");
    }

    $errors = validateEntry($_POST);

    if (empty($errors)) {
        $user = [];
        $user['username'] = trim($_POST['username']);
        $user['email'] = trim($_POST['email']);
        $user['password'] = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $user['level'] = trim($_POST['level']);
        $user['specialty'] = trim($_POST['specialty']);
        $user['province'] = trim($_POST['province']);

        $_SESSION['users'][$user['email']] = $user;
        $_SESSION['user'] = $user;
        
        header('Location: index.php');
        exit();
    }
}


require_once __DIR__ . "/../config/options.php";
include_once __DIR__ . "/../includes/header.php";
?>


<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
        <h2 class="text-center mb-4">Registro de usuario</h2>

        <?php if (!empty($errors)) {?>
        <div>
            <?php foreach ($errors as $error) { ?>
                <p><?php echo htmlspecialchars($error); ?> </p>
            <?php } ?>
        </div>
        <?php } ?>
        <form action="register.php" method="post" class="p-4 border rounded bg-light shadow-sm">
            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

            <div class="mb-3">
            <label for="username" class="form-label">Nombre de usuario</label>
            <input 
                type="text" 
                class="form-control" 
                id="username"   
                name="username" 
                placeholder="Introduce tu nombre de usuario">
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input 
                type="email" 
                class="form-control" 
                id="email" 
                name="email" 
                placeholder="nombre@ejemplo.com">
            </div>

            <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input 
                type="password" 
                class="form-control" 
                id="password" 
                name="password" 
                placeholder="Mínimo 6 caracteres">
            </div>

            <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
            <input 
                type="password" 
                class="form-control" 
                id="confirmPassword" 
                name="confirmPassword" 
                placeholder="Repite la contraseña">
            </div>

            <div class="mb-3">
            <label for="level" class="form-label">Nivel de experiencia</label>
            <select class="form-select" id="level" name="level" required>
                <option value="">Selecciona tu nivel</option>
                <?php foreach ($expLevels as $i => $level): ?>
                <option value="<?= $i ?>"><?= htmlspecialchars($level) ?></option>
                <?php endforeach; ?>
            </select>
            </div>

            <div class="mb-3">
            <label for="specialty" class="form-label">Especialidad</label>
            <select class="form-select" id="specialty" name="specialty" required>
                <option value="">Selecciona una especialidad</option>
                <?php foreach ($specialties as $i => $spec): ?>
                <option value="<?= $i ?>"><?= htmlspecialchars($spec) ?></option>
                <?php endforeach; ?>
            </select>
            </div>

            <div class="mb-3">
            <label for="province" class="form-label">Provincia</label>
            <select class="form-select" id="province" name="province" required>
                <option value="">Selecciona tu provincia</option>
                <?php foreach ($provinces as $i => $province): ?>
                <option value="<?= $i ?>"><?= htmlspecialchars($province) ?></option>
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
</main>

<?php
include_once __DIR__ . "/../includes/footer.php"
?>