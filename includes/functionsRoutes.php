<?php
/**
 * Save route in session
 * 
 * @param array $route Route data to save
 * @return int generated routeID
 */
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

function getRouteDataByID(int $id): ?array {
    $formOptions = require __DIR__ . "/../config/formOptions.php";
    $difficulties = $formOptions['routes']['difficulty'];
    $provinces = $formOptions['common']['provinces'];

    $route = getRouteByID($id);

    if ($route) {
        $route['difficultyLabel'] = $difficulties[$route['difficulty']];
        $route['provinceLabel'] = $provinces[$route['province']];
    }
    
    return $route;
}

function getAllRoutesData(): ?array {
    $formOptions = require __DIR__ . "/../config/formOptions.php";
    $difficulties = $formOptions['routes']['difficulty'];
    $provinces = $formOptions['common']['provinces'];

    $routes = getAllRoutes();
    $routesData = [];

    foreach ($routes as $route) {
        $route['difficultyLabel'] = $difficulties[$route['difficulty']] ?? 'Desconocida';
        $route['provinceLabel']   = $provinces[$route['province']] ?? 'Desconocida';
        $routesData[] = $route;
    }

    return $routesData;
}

function getRoutesByUserID(int $userID): ?array {
    $routes = getAllRoutesData();

    if ($routes) {
        $routes = array_filter($routes, fn($r) => $r['userID'] == $userID);
    }

    return $routes;
}

function deleteRouteByID(int $id): void {
    unset($_SESSION['routes'][$id]);
}
?>