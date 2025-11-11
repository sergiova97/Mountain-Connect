<?php
function getUserByID(int $userID): ?array {
    $users = $_SESSION['users'] ?? [];

    $matches = array_filter($users, fn($u) => $u['userID'] === $userID);
    $user = $matches ? reset($matches) : null;

    return $user;
}

function getUserDataByID(int $userID): ?array {
    $formOptions = require __DIR__ . "/../config/formOptions.php";
    $expLevels = $formOptions['register']['expLevels'];
    $specialties = $formOptions['register']['specialties'];
    $provinces = $formOptions['common']['provinces'];

    $user = getUserByID($userID);

    if ($user) {
        $user['levelLabel'] = $expLevels[$user['level']];
        $user['specialtyLabel'] = $specialties[$user['specialty']];
        $user['provinceLabel'] = $provinces[$user['province']];
    }

    return $user;
}
?>