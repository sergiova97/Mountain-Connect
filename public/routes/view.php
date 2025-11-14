<?php
require_once __DIR__ . "/../../includes/functions.php";
require_once __DIR__ . "/../../includes/functionsRoutes.php";
include_once __DIR__ . "/../../includes/header.php";

$route = getRouteDataByID($_GET['routeID']);

if ($route) {
  $user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
  ?>

  <div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
      <div class="card-img-top position-relative">
        <img src="<?= BASE_URL ?>/../<?= isset($route['photos'][0]) ? 'uploads/photos/' . htmlspecialchars($route['photos'][0]) : 'assets/images/default.png' ?>" 
            alt="<?= htmlspecialchars($route['name']) ?>" 
            class="img-fluid w-100" 
            style="object-fit: cover; max-height: 400px;">
        <span class="position-absolute top-0 start-0 m-3 badge bg-primary fs-6">
          <?= htmlspecialchars(ucfirst($route['difficultyLabel'])) ?>
        </span>
        <?php if ($user['userID'] == $route['userID']) {?>
          <div class="position-absolute top-0 end-0 m-3">
            <a class="btn btn-warning">Editar</a>
            <a href="delete.php?routeID=<?= $route['routeID'] ?>" class="btn btn-danger">Eliminar</a>
          </div>
        <?php } ?>
      </div>

      <div class="card-body p-4">
        <h2 class="card-title mb-3 fw-bold text-primary">
          <?= htmlspecialchars($route['name']) ?>
        </h2>

        <div class="row mb-3">
          <div class="col-md-3 col-6">
            <p class="mb-1 fw-semibold">Distancia</p>
            <p><?= htmlspecialchars($route['distance']) ?> km</p>
          </div>
          <div class="col-md-3 col-6">
            <p class="mb-1 fw-semibold">Desnivel</p>
            <p><?= htmlspecialchars($route['slope']) ?> m</p>
          </div>
          <div class="col-md-3 col-6">
            <p class="mb-1 fw-semibold">Duración</p>
            <p><?= htmlspecialchars($route['time']) ?> h</p>
          </div>
          <div class="col-md-3 col-6">
            <p class="mb-1 fw-semibold">Provincia</p>
            <p><?= htmlspecialchars($route['provinceLabel']) ?></p>
          </div>
        </div>

        <hr>

        <div class="row mb-4">
          <div class="col-md-6">
            <p class="fw-semibold mb-1">Nivel técnico</p>
            <div class="progress" style="height: 25px;">
              <div class="progress-bar bg-info" role="progressbar" 
                  style="width: <?= $route['technicalLevel'] * 20 ?>%;" 
                  aria-valuenow="<?= $route['technicalLevel'] ?>" 
                  aria-valuemin="0" aria-valuemax="5">
                <?= $route['technicalLevel'] ?>/5
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <p class="fw-semibold mb-1">Nivel físico</p>
            <div class="progress" style="height: 25px;">
              <div class="progress-bar bg-success" role="progressbar" 
                  style="width: <?= $route['physicalLevel'] * 20 ?>%;" 
                  aria-valuenow="<?= $route['physicalLevel'] ?>" 
                  aria-valuemin="0" aria-valuemax="5">
                <?= $route['physicalLevel'] ?>/5
              </div>
            </div>
          </div>
        </div>

        <p class="fw-semibold mb-1">Época recomendada</p>
        <div class="mb-4">
          <?php foreach ($route['season'] as $season): ?>
            <span class="badge bg-secondary me-1"><?= htmlspecialchars($season) ?></span>
          <?php endforeach; ?>
        </div>

        <div class="mb-4">
          <h5 class="fw-semibold">Descripción</h5>
          <p class="text-muted"><?= nl2br(htmlspecialchars($route['description'])) ?></p>
        </div>

        <?php if (!empty($route['photos'])): ?>
          <div class="mt-4">
            <h5 class="fw-semibold mb-3">Galería de imágenes</h5>
            <div class="row g-3">
              <?php foreach ($route['photos'] as $photo): ?>
                <div class="col-md-4 col-sm-6">
                  <img src="<?= BASE_URL ?>/../uploads/photos/<?= htmlspecialchars($photo) ?>" 
                      alt="Foto de <?= htmlspecialchars($route['name']) ?>" 
                      class="img-fluid rounded-3 shadow-sm">
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php
  include_once __DIR__ . "/../../includes/footer.php";
} else {
  header('Location: ../');
  exit();
}