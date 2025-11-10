<?php
session_start();
require_once __DIR__ . "/../../includes/functionsRoutes.php";

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

if ($user && isset($_GET['routeID'])) {
    $route = getRouteByID($_GET['routeID']);
    if ($route && $user['userID'] == $route['userID']){
        echo "Borrando ruta " . $route['routeID'];
        deleteRouteByID($route['routeID']);
        header('Location: ../index.php');
        exit();
    } else {
        echo "Ande andas";
        sleep(5);
        header('Location: ../index.php');
        exit();
    }
}

?>