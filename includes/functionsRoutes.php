<?php
function saveRoute(array $route): int {
    $routeID = count($_SESSION['routes']);
    $route['routeID'] = $routeID;
    $_SESSION['routes'][$route['routeID']] = $route;

    return $route['routeID'];
}

function getRouteByID(int $id): ?array {
    return $_SESSION['routes'][$id] ?? null;
}

function getAllRoutes(): array {
    return $_SESSION['routes'] ?? [];
}
?>