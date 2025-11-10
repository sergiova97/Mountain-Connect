<?php
function getUserByID(int $userID): ?array {
    $users = $_SESSION['users'] ?? [];

    $matches = array_filter($users, fn($u) => $u['userID'] === $userID);
    $user = $matches ? reset($matches) : null;

    return $user;
}
?>