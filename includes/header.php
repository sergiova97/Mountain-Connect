<?php
include_once "_head.php";
?>

<body>
  <header class="py-3 mb-4 border-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <a href="/index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-decoration-none">
        <img src="/assets/images/logo.png" alt="Logo MountainConnect" width="40" height="40" class="rounded">
        <span class="fs-4 fw-semibold">Mountain Connect</span>
      </a>

      <div class="d-flex align-items-center">
        <?php if (!empty($_SESSION['user'])): ?>
          <a href="/profile.php" class="me-3 text-decoration-none text-dark fw-medium">
            <i class="fa-solid fa-user me-1"></i>
            <?= htmlspecialchars($_SESSION['user']['username']) ?>
          </a>
          <a href="/logout.php" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
          </a>
        <?php else: ?>
          <a href="/login.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-user-lock me-1"></i> Iniciar sesión
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <main class="container py-5">