<?php
require_once __DIR__ . "/../../includes/functionsRoutes.php";
include_once __DIR__ . "/../../includes/header.php";

$routes = getAllRoutesData();
?>

<div class="container my-5">
  <h2 class="mb-4 text-center fw-bold text-primary">
    Todas las rutas
  </h2>

  <div class="row g-4">
    <?php foreach ($routes as $route): ?>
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
    <?php endforeach; ?>
  </div>
</div>

<?php
include_once __DIR__ . "/../../includes/footer.php";
?>