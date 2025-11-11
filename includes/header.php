<?php
include_once "_head.php";

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<body>
  <header class="py-3 mb-4 border-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-decoration-none">
        <img src="<?= BASE_URL ?>/../assets/images/logo.png" alt="Logo MountainConnect" width="40" height="40" class="rounded">
        <span class="fs-4 fw-semibold">Mountain Connect</span>
      </a>

      <div class="d-flex align-items-center">
        <?php if (!empty($_SESSION['user'])) { ?>
          <a href="/profile.php" class="me-3 text-decoration-none text-dark fw-medium">
            <i class="fa-solid fa-user me-1"></i>
            <?= htmlspecialchars($_SESSION['user']['username']) ?>
          </a>
          <a href="/logout.php" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
          </a>
        <?php } else { ?>
          <a href="/login.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-user-lock me-1"></i> Acceso de usuarios
          </a>
        <?php } ?>
      </div>
    </div>

    <nav class="navbar navbar-expand bg-light border-top shadow-sm mt-2">
      <div class="container justify-content-center">
        <ul class="navbar-nav d-flex flex-row gap-5">
          <li class="nav-item">
            <a class="nav-link text-dark fw-medium d-flex align-items-center" href="<?= BASE_URL ?>/routes/list.php">
              <i class="fa-solid fa-route me-2 text-primary"></i> Rutas
            </a>
          </li>

          <?php if ($user) { ?>
            <li class="nav-item">
              <a class="nav-link text-dark fw-medium d-flex align-items-center" href="<?= BASE_URL ?>/routes/list.php?userID=<?= $user['userID'] ?>">
                <i class="fa-solid fa-user me-2 text-primary"></i> Mis Rutas
              </a>
            </li>
          <?php } ?>

          <li class="nav-item">
            <a class="nav-link text-dark fw-medium d-flex align-items-center" href="/ferratas.php">
              <i class="fa-solid fa-person-hiking me-2 text-success"></i> Vías Ferratas
            </a>
          </li>

          <?php if ($user) { ?>
            <li class="nav-item">
              <a class="nav-link text-dark fw-medium d-flex align-items-center" href="<?= BASE_URL ?>/ferratas/list.php?userID=<?= $user['userID'] ?>">
                <i class="fa-solid fa-user me-2 text-success"></i> Mis Ferratas
              </a>
            </li>
          <?php } ?>
          
          <li class="nav-item">
            <a class="nav-link text-dark fw-medium d-flex align-items-center" href="/escalada.php">
              <i class="fa-solid fa-mountain me-2 text-danger"></i> Escalada
            </a>
          </li>

          <?php if ($user) { ?>
            <li class="nav-item">
              <a class="nav-link text-dark fw-medium d-flex align-items-center" href="<?= BASE_URL ?>/climbings/list.php?userID=<?= $user['userID'] ?>">
                <i class="fa-solid fa-user me-2 text-danger"></i> Mis Escaladas
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </nav>
  </header>
  <main class="container py-5">