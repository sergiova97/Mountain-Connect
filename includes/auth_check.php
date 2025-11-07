<?php
/**
 * Check if user exists in SESSION
 * 
 * Note: check first in keys, then element by element email
 * @param string $username Username or email
 * @param string $password
 * @return array $user Existing user or null
 */
function isValidUser(string $username, string $password): ?array {
    $users = $_SESSION['users'] ?? [];

    $user = $users[$username] ?? null;

    if (!$user) {
        $matches = array_filter($users, fn($u) => $u['email'] === $username);
        $user = $matches ? reset($matches) : null;
    }
    $isValid = $user && password_verify($password, $user['password']);
    
    $userData = [
        'userID' => $user['userID'],
        'username' => $user['username']
    ];
    
    return $isValid ? $userData : null;
}

function getUserByID(int $userID): ?array {
    $users = $_SESSION['users'] ?? [];

    $matches = array_filter($users, fn($u) => $u['userID'] === $userID);
    $user = $matches ? reset($matches) : null;

    return $user;
}
?>