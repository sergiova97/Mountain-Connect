<?php
require_once __DIR__ . "/../config/options.php";

include_once __DIR__ . "/../includes/header.php";
?>


<main class="container py-5">

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // TODO: Validar datos recibidos desde $_POST
        // Ejemplo:
        // $username = trim($_POST['username'] ?? '');
        // $email = trim($_POST['email'] ?? '');
        // ...

        // TODO: Comprobar campos obligatorios

        // TODO: Validar formato del email

        // TODO: Verificar coincidencia de contraseñas

        // TODO: Guardar datos temporalmente en un array global de usuarios

        // TODO: Mostrar mensajes de éxito o error
    } else {
    ?>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
        <h2 class="text-center mb-4">Registro de usuario</h2>

        <form action="register.php" method="post" class="p-4 border rounded bg-light shadow-sm">
            <div class="mb-3">
            <label for="username" class="form-label">Nombre de usuario</label>
            <input 
                type="text" 
                class="form-control" 
                id="username"   
                name="username" 
                placeholder="Introduce tu nombre de usuario" 
                required>
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input 
                type="email" 
                class="form-control" 
                id="email" 
                name="email" 
                placeholder="nombre@ejemplo.com" 
                required>
            </div>

            <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input 
                type="password" 
                class="form-control" 
                id="password" 
                name="password" 
                placeholder="Mínimo 6 caracteres" 
                minlength="6" 
                required>
            </div>

            <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
            <input 
                type="password" 
                class="form-control" 
                id="confirmPassword" 
                name="confirmPassword" 
                placeholder="Repite la contraseña" 
                minlength="6" 
                required>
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

    <?php } ?>
</main>

<?php
include_once __DIR__ . "/../includes/footer.php"
?>