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

/**
 * Get route information by routeID
 * 
 * @param int $id Route id to get
 * @return ?array route data, null if not exist
 */
function getRouteByID(int $id): ?array {
    return $_SESSION['routes'][$id] ?? null;
}

/** 
 * Get all routes from SESSION
 * 
 * @return array all routes from SESSION
 */
function getAllRoutes(): array {
    return $_SESSION['routes'] ?? [];
}

/**
 * Get route data by routeID, transform difficulty and province from id to label
 * 
 * @param int $id Route id to get
 * @return ?array route data, null if not exist
 */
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

/**
 * Get data from all routes, transform difficulty and province from id to label
 * 
 * @return array route data
 */
function getAllRoutesData(): array {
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

/**
 * Get all routes from a user
 * 
 * @param int $userID user id to get their routes
 * @return array $routes routes data from the user, null if user has no routes
 */
function getRoutesByUserID(int $userID): ?array {
    $routes = getAllRoutesData();

    if ($routes) {
        $routes = array_filter($routes, fn($r) => $r['userID'] == $userID);
    }

    return $routes;
}

/**
 * Delete route given its id
 * 
 * @param int $id route id to delete
 */
function deleteRouteByID(int $id): void {
    unset($_SESSION['routes'][$id]);
}
?>