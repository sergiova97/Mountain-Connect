<?php
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/functionsUsers.php";
require_once __DIR__ . "/../includes/functionsRoutes.php";
include_once __DIR__ . "/../includes/header.php";
$errors = [];

$formFields = require __DIR__ . "/../config/formFields.php";
$requiredFields = $formFields['editProfile'];

$formOptions = require __DIR__ . "/../config/formOptions.php";
$expLevels = $formOptions['register']['expLevels'];
$specialties = $formOptions['register']['specialties'];
$provinces = $formOptions['common']['provinces'];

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

$viewUserID = $_GET['userID'] ?? $_SESSION['user']['userID'] ?? null;
$user = getUserDataByID($viewUserID);

if (!$user) {
    header('Location: index.php');
    exit();
}

$isOwnProfile = ($user['userID'] === $_SESSION['user']['userID']);
$isEditMode = isset($_GET['edit']) && $_GET['edit'] == 1 && $isOwnProfile;
$routesUser = getRoutesByUserID($user['userID']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isEditMode) {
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

        header("Location: profile.php?success=1");
        exit();
    }
}
?>

<div class="container my-5">
    <?php if ($isEditMode) { ?>
        <form method="post" class="border p-4 rounded bg-light">
            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

            <div class="mb-3">
                <label for="username" class="form-label">Nombre de usuario</label>
                <?php if (!empty($errors['username'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['username']); ?></span>
                <?php } ?>
                <input 
                    type="text" 
                    name="username"
                    id="username" 
                    class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : ''; ?>" 
                    value="<?= htmlspecialchars($user['username']) ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <?php if (!empty($errors['email'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['email']); ?></span>
                <?php } ?>
                <input type="email" 
                    name="email" 
                    id="email" 
                    class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>"
                    value="<?= htmlspecialchars($user['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Nueva contraseña</label>
                <?php if (!empty($errors['password'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['password']); ?></span>
                <?php } ?>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>"
                    placeholder="Déjalo en blanco si no quieres cambiarla">
            </div>

            <div class="mb-3">
                <label for="level" class="form-label">Nivel de experiencia</label>
                <?php if (!empty($errors['level'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['level']); ?></span>
                <?php } ?>
                <select 
                    class="form-select <?php echo !empty($errors['level']) ? 'is-invalid' : ''; ?>" 
                    id="level" 
                    name="level" 
                    required>
                    <option value="">Selecciona tu nivel</option>
                    <?php foreach ($expLevels as $i => $level) { ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= ($user['level'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level) ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="specialty" class="form-label">Especialidad</label>
                <?php if (!empty($errors['specialty'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['specialty']); ?></span>
                <?php } ?>
                <select 
                    class="form-select <?php echo !empty($errors['specialty']) ? 'is-invalid' : ''; ?>" 
                    id="specialty" 
                    name="specialty" 
                    required>
                    <option value="">Selecciona una especialidad</option>
                    <?php foreach ($specialties as $i => $spec) { ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= ($user['specialty'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($spec) ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="province" class="form-label">Provincia</label>
                <?php if (!empty($errors['province'])) { ?>
                    <span class="text-danger small ms-2"><?php echo htmlspecialchars($errors['province']); ?></span>
                <?php } ?>
                <select 
                    class="form-select <?php echo !empty($errors['province']) ? 'is-invalid' : ''; ?>" 
                    id="province" 
                    name="province" 
                    required>
                    <option value="">Selecciona tu provincia</option>
                    <?php foreach ($provinces as $i => $province) { ?>
                    <option 
                        value="<?= $i ?>" 
                        <?= ($user['province'] == $i) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($province) ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a href="profile.php" class="btn btn-danger">Cancelar cambios</a>
            </div>
        </form>
    <?php } else { ?>
        <div class="row g-4">
            <?php if (isset($_GET['success']) && $_GET['success'] == 1) { ?>
                <div class="alert alert-success text-center" role="alert">
                    Datos modificados correctamente
                </div>
            <?php } ?>
            <div class="col-md-3">
                <div class="border rounded p-3 bg-light">
                    <h4 class="mb-3">Perfil</h4>
                    <p><strong>Nombre de usuario:</strong><br><?= htmlspecialchars($user['username']) ?></p>
                    <p><strong>Email:</strong><br><?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Provincia:</strong> <?= htmlspecialchars($user['provinceLabel']) ?></p>

                    <?php if ($isOwnProfile) { ?>
                        <div class="mt-4">
                            <a href="profile.php?edit=1" class="btn btn-primary">Editar perfil</a>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="border rounded p-3 bg-white h-100">
                    <h4 class="mb-3">Datos profesionales</h4>
                    <p><strong>Nivel de experiencia:</strong> <?= htmlspecialchars($user['levelLabel']) ?></p>
                    <p><strong>Especialidad:</strong> <?= htmlspecialchars($user['specialtyLabel']) ?></p>
                    <hr>
                    
                    <h4 class="mb-3">Mis actividades</h4>
                    <div class="row g-4">
                        <?php foreach ($routesUser as $route) { ?>
                            <div class="col-md-4">
                                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                                
                                <div class="position-relative">
                                    <img src="<?= BASE_URL ?>/uploads/photos/<?= htmlspecialchars($route['photos'][0] ?? 'default.png') ?>" 
                                        class="card-img-top" 
                                        alt="<?= htmlspecialchars($route['name']) ?>" 
                                        style="height: 200px; object-fit: cover;">
                                    <span class="position-absolute top-0 start-0 m-2 badge bg-primary fs-6">
                                        <?= htmlspecialchars($route['difficultyLabel'] ?? 'Desconocida') ?>
                                    </span>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($route['name']) ?></h5>
                                    <p class="card-text text-muted" style="height: 60px; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($route['description']) ?>
                                    </p>
                                    <a href="<?= BASE_URL ?>/routes/view.php?routeID=<?= $route['routeID'] ?>" 
                                    class="btn btn-primary btn-sm">
                                    Ver detalles
                                    </a>
                                </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php"
?>