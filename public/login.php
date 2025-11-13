<?php
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/forms.php";
require_once __DIR__ . "/../includes/auth_check.php";
include_once __DIR__ . "/../includes/header.php";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die("Error de seguridad");
    }

    [$errors, $user] = validateLogin($_POST);
    
    if (empty($errors)) {
        $_SESSION['user'] = $user;
        
        header('Location: index.php');
        exit();
    }
}

?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h2 class="text-center mb-4">Login de usuario</h2>

        <form action="login.php" method="post" class="p-4 border rounded bg-light shadow-sm">
            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

            <div class="mb-3">
                <label for="username" class="form-label">Nombre de usuario / Email</label>
                <?php if (!empty($errors['username'])): ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['username']); ?></span>
                <?php endif; ?>
                <input 
                    type="text" 
                    class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : ''; ?>" 
                    id="username"   
                    name="username" 
                    placeholder="Introduce tu nombre de usuario o email"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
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
                    placeholder="Tu contraseña">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-user me-2"></i>Iniciar sesión
                </button>
                <a href="register.php" class="text-center mt-3 text-decoration-none d-block">
                    ¿No tienes cuenta? <span class="fw-semibold">Regístrate</span>
                </a>
            </div>
        </form>
    </div>
</div>