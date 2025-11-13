<?php
/**
 * Get user by its id
 * 
 * @param int $userID user id to get info from SESSION
 * @return array $user user recovered from SESSION, null if not exists
 */
function getUserByID(int $userID): ?array {
    $users = $_SESSION['users'] ?? [];

    $matches = array_filter($users, fn($u) => $u['userID'] === $userID);
    $user = $matches ? reset($matches) : null;

    return $user;
}

/**
 * Get user data by its id, transform level, specialty and province id to label
 * 
 * @param int $userID user id to get info from SESSION
 * @return array $user user recovered from SESSION, null if not exists
 */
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