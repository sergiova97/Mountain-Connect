<?php
require_once __DIR__ . "/../../includes/functions.php";
require_once __DIR__ . "/../../includes/auth_check.php";
include_once __DIR__ . "/../../includes/header.php";
$errors = [];
$photoWarnings = [];
$photoUploads = [];

$formFields = require __DIR__ . "/../../config/formFields.php";
$requiredFields = $formFields['routeCreate'];

$formOptions = require __DIR__ . "/../../config/formOptions.php";
$difficulties = $formOptions['routes']['difficulty'];
$provinces = $formOptions['common']['provinces'];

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
    }

    return $errors;
}

if (empty($_SESSION['user'])) {
    header('Location: /../index.php');
    exit();
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        die("Error de seguridad");
    }

    $errors = validateEntry($_POST, $requiredFields);
    
    if (isset($_FILES['photos']) && !empty($_FILES['photos']['tmp_name'][0])) {
        $uploadDir = __DIR__ . '/../../uploads/photos/';
        foreach ($_FILES['photos']['tmp_name'] as $index => $tmpPath) {
            if ($_FILES['photos']['error'][$index] === UPLOAD_ERR_OK && is_uploaded_file($tmpPath)) {
                $originalName = $_FILES['photos']['name'][$index];
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);

                $allowedExtensions = ['jpg', 'jpeg', 'png'];
                $allowedMimeTypes = ['image/jpeg', 'image/png']; // Mirar el binario, más seguridad

                $fileMimeType = mime_content_type($tmpPath);

                if (!in_array($extension, $allowedExtensions) || !in_array($fileMimeType, $allowedMimeTypes)) {
                    $photoWarnings[$originalName] = "El archivo '{$originalName}' no tiene un formato válido. Solo se permiten JPG, JPEG o PNG.";
                }

                $maxFileSize = 2 * 1024 * 1024; // 2 MB en bytes. TODO: pasarlo a config.php
                if ($_FILES['photos']['size'][$index] > $maxFileSize) {
                    $photoWarnings[$originalName] = "El archivo '{$originalName}' supera el tamaño máximo permitido (2 MB).";
                }

                if (!isset($photoWarnings[$originalName])) {
                    $newFileName = uniqid('route_', true) . '.' . $extension;

                    if (!move_uploaded_file($tmpPath, $uploadDir . $newFileName)) {
                        $photoWarnings[$originalName] = "Error al mover el archivo $originalName al directorio de destino.";
                    } else {
                        $photoUploads[] = $newFileName;
                    }
                }
            } else {
                if ($_FILES['photos']['error'][$index] !== UPLOAD_ERR_NO_FILE) {
                    $photoWarnings[$originalName] = "Error al subir el archivo " . $_FILES['photos']['name'][$index];
                }
            }
        }
    }

    if (empty($errors)) {
        $route = [
            'routeID'           => isset($_SESSION['routes']) ? count($_SESSION['routes']) : 0,
            'userID'            => $user['userID'],
            'name'              => $_POST['name'],
            'difficulty'        => $_POST['difficulty'],
            'distance'          => $_POST['distance'],
            'slope'             => $_POST['slope'],
            'time'              => $_POST['time'],
            'province'          => $_POST['province'],
            'season'            => $_POST['season'],
            'description'       => $_POST['description'],
            'technicalLevel'    => $_POST['technicalLevel'],
            'physicalLevel'     => $_POST['physicalLevel'],
            'photos'            => $photoUploads
        ];

        $_SESSION['routes'][] = $route;
        
        header('Location: view.php?routeID=' . urlencode($route['routeID']));
        exit();
    }
}

?>

<div class="container my-5">
  <h2 class="mb-4 text-center">
    <i class="fa-solid fa-route me-2 text-primary"></i>Crear nueva ruta
  </h2>

  <form method="post" enctype="multipart/form-data" class="border p-4 rounded bg-light shadow-sm">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nombre de la ruta</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Ruta del Cares" required>
            </div>

            <div class="mb-3">
                <label for="difficulty" class="form-label fw-semibold">Dificultad</label>
                <select 
                    class="form-select" 
                    id="difficulty" 
                    name="difficulty" 
                    required>
                    <option value="">Selecciona una dificultad</option>
                    <?php foreach ($difficulties as $i => $difficulty): ?>
                    <option 
                        value="<?= $i ?>">
                        <?= htmlspecialchars($difficulty) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="distance" class="form-label fw-semibold">Distancia (km)</label>
                <input type="number" id="distance" name="distance" class="form-control" step="0.1" min="0" required>
            </div>

            <div class="mb-3">
                <label for="slope" class="form-label fw-semibold">Desnivel positivo (m)</label>
                <input type="number" id="slope" name="slope" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label for="time" class="form-label fw-semibold">Duración estimada (horas)</label>
                <input type="number" id="time" name="time" class="form-control" step="0.1" min="0" required>
            </div>

            <div class="mb-3">
                <label for="province" class="form-label fw-semibold">Provincia</label>
                <select 
                    class="form-select" 
                    id="province" 
                    name="province" 
                    required>
                    <option value="">Selecciona tu provincia</option>
                    <?php foreach ($provinces as $i => $province): ?>
                    <option 
                        value="<?= $i ?>">
                        <?= htmlspecialchars($province) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-semibold">Época recomendada</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="season[]" id="spring" value="Primavera">
                    <label class="form-check-label" for="spring">Primavera</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="season[]" id="summer" value="Verano">
                    <label class="form-check-label" for="summer">Verano</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="season[]" id="fall" value="Otoño">
                    <label class="form-check-label" for="fall">Otoño</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="season[]" id="winter" value="Invierno">
                    <label class="form-check-label" for="winter">Invierno</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Descripción</label>
                <textarea id="description" name="description" rows="5" class="form-control" placeholder="Describe brevemente la ruta..." required></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="technicalLevel" class="form-label fw-semibold">Nivel técnico (1-5)</label>
                    <div class="d-flex justify-content-between">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-check form-check-inline text-center">
                                <input class="form-check-input" type="radio" name="technicalLevel" id="tech<?= $i ?>" value="<?= $i ?>" required>
                                <label class="form-check-label small d-block" for="tech<?= $i ?>"><?= $i ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>1 — Muy bajo</span>
                        <span>5 — Muy alto</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="physicalLevel" class="form-label fw-semibold">Nivel físico (1-5)</label>
                    <div class="d-flex justify-content-between">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-check form-check-inline text-center">
                                <input class="form-check-input" type="radio" name="physicalLevel" id="phys<?= $i ?>" value="<?= $i ?>" required>
                                <label class="form-check-label small d-block" for="phys<?= $i ?>"><?= $i ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>1 — Muy bajo</span>
                        <span>5 — Muy alto</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label for="photos" class="form-label fw-semibold">Fotografías (opcional)</label>
                <input type="file" id="photos" name="photos[]" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Puedes seleccionar varias imágenes.</small>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i>Volver
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus me-2"></i>Crear ruta
            </button>
        </div>
    </div>
  </form>
</div>

<?php
include_once __DIR__ . "/../../includes/footer.php";
?>