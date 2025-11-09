<?php
include_once __DIR__ . "/../includes/header.php";

$totalUsers = isset($_SESSION['users']) ? count($_SESSION['users']) : 0;
$totalRoutes = isset($_SESSION['routes']) ? count($_SESSION['routes']) : 0;
$totalFerratas = isset($_SESSION['ferratas']) ? count($_SESSION['ferratas']) : 0;
$totalClimbs = isset($_SESSION['climbs']) ? count($_SESSION['climbs']) : 0;
?>

<div class="container py-5">
    <div class="row text-center mb-5">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="fa-solid fa-route fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Rutas</h5>
                    <p class="card-text">Explora las mejores rutas de montaña compartidas por la comunidad.</p>
                    <a href="/routes/list.php" class="btn btn-outline-primary">Ver Rutas</a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/routes/create.php" class="btn btn-primary ms-2">Crear nueva</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="fa-solid fa-person-hiking fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Vías Ferratas</h5>
                    <p class="card-text">Aventúrate por las vías ferratas más impresionantes del país.</p>
                    <a href="/ferratas/list.php" class="btn btn-outline-success">Ver Vías</a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/ferratas/create.php" class="btn btn-success ms-2">Crear nueva</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="fa-solid fa-mountain fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Escalada</h5>
                    <p class="card-text">Descubre y comparte zonas y rutas de escalada.</p>
                    <a href="/climbing/list.php" class="btn btn-outline-danger">Ver Escaladas</a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/climbing/create.php" class="btn btn-danger ms-2">Crear nueva</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 border-end">
                            <h2 class="text-primary"><?= $totalUsers ?></h2>
                            <p class="mb-0">Usuarios registrados</p>
                        </div>
                        <div class="col-md-3 border-end">
                            <h2 class="text-success"><?= $totalRoutes ?></h2>
                            <p class="mb-0">Rutas</p>
                        </div>
                        <div class="col-md-3 border-end">
                            <h2 class="text-warning"><?= $totalFerratas ?></h2>
                            <p class="mb-0">Vías Ferratas</p>
                        </div>
                        <div class="col-md-3">
                            <h2 class="text-danger"><?= $totalClimbs ?></h2>
                            <p class="mb-0">Escaladas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card shadow-sm bg-white">
                <div class="card-body">
                    <h4 class="card-title mb-3">Sobre Mountain Connect</h4>
                    <p>
                        <strong>Mountain Connect</strong> es una plataforma creada por y para amantes de la montaña.
                        Aquí podrás compartir tus rutas, vías ferratas y experiencias de escalada, conocer a otros
                        aventureros y descubrir nuevas formas de conectar con la naturaleza.
                    </p>
                    <p class="mb-0">
                        Únete a nuestra comunidad para colaborar, aprender y disfrutar del aire libre de una manera responsable y segura.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>