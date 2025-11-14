<?php
require_once __DIR__ . "/../../includes/functionsRoutes.php";
include_once __DIR__ . "/../../includes/header.php";

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$userRoutes = isset($_GET['userID']) ? $_GET['userID'] : [];
$ownRoutes = !empty($userRoutes) ? $userRoutes === $user['userID'] : [];

if ($ownRoutes) {
  $routes = getRoutesByUserID($userRoutes);
} else {
  $routes = getAllRoutesData();
}

?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-4 text-center fw-bold text-primary">
      <?php if ($ownRoutes) { ?>
        Mis rutas
      <?php } else { ?>
        Todas las rutas
      <?php } ?>
    </h2>

    <?php if (!empty($_SESSION['user'])) { ?>
      <a href="<?= BASE_URL ?>/routes/create.php" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Crear ruta
      </a>
    <?php } ?>
  </div>

  <div class="row g-4">
    <?php if (count($routes) == 0) { ?>
      <p>No hay rutas</p>
    <?php } else {
      foreach ($routes as $route) { ?>
        <div class="col-md-4">
          <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            
            <div class="position-relative">
              <img src="<?= BASE_URL ?>/<?= isset($route['photos'][0]) ? '../uploads/photos/' . htmlspecialchars($route['photos'][0]) : '../assets/images/default.png' ?>" 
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
      <?php }
      }
    ?>
  </div>
</div>

<?php
include_once __DIR__ . "/../../includes/footer.php";
?>