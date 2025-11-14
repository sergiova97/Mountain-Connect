<?php
require_once __DIR__ . "/../includes/functions.php";

/**
 * Validates if required fields are not empty
 * 
 * @param array $entry Form input data
 * @param array $fields Form fields to validate
 * @return array $errors Error messages. Empty if no empty field
 */
function validateForm(array $entry, array $fields): array {
    $errors = [];

    foreach ($fields as $field) {

        if (!isset($entry[$field]) || (
            (is_array($entry[$field]) && empty($entry[$field])) ||
            (!is_array($entry[$field]) && trim($entry[$field]) === '')
        )) {
            $errors[$field] = "El campo {$field} es obligatorio";
        }
    }

    return $errors;
}

/**
 * Validates the registration form and fills an array of error messages if validation fails.
 * 
 * Note: for security reasons, existing email is only checked if there are no other errors.
 * @param array $entry User input data
 * @return array $errors Error messages. Empty if no empty field
 */
function validateRegister(array $entry): array {
    $formFields = require __DIR__ . "/../config/formFields.php";
    $requiredFields = $formFields['register'];
    $errors = validateForm($entry, $requiredFields);

    if (empty($errors)) {
        $username = $entry['username'];
        $email = $entry['email'];
        $password = $entry['password'];
        $confirmPassword = $entry['confirmPassword'];

        if (!isValidEmail($email)) {
            $errors['email'] = "Formato de email incorrecto";
        }

        if (strlen($password) < 6) {
            $errors['password'] = "La contraseña debe tener al menos 6 caracteres";
        }

        if (!stringMatch($password, $confirmPassword)) {
            $errors['password'] = "Las contraseñas no coinciden";
            $errors['confirmPassword'] = "Las contraseñas no coinciden";
        }

        if (empty($errors) && isset($_SESSION['users'][$username])) {
            $errors['username'] = "Ya existe una cuenta con ese nombre de usuario";
        }

        $users = $_SESSION['users'] ?? [];
        $matches = array_filter($users, fn($u) => $u['email'] == $email);
        
        if (empty($errors) && !empty($matches)) {
            $errors['email'] = "Ya existe una cuenta con ese email";
        }
    }

    return $errors;
}

/**
 * Validates the login form and fills an array of error messages if validation fails.
 * 
 * @param array $entry User input data
 * @return array $errors Error messages. Empty if no empty field
 */
function validateLogin(array $entry): array {
    $formFields = require __DIR__ . "/../config/formFields.php";
    $requiredFields = $formFields['login'];
    $errors = validateForm($entry, $requiredFields);

    if (empty($errors)) {
        $username = $entry['username'];
        $password = $entry['password'];

        $user = isValidUser($username, $password);
        
        if (!$user) {
            $errors['username'] = "Usuario/Contraseña no válido";
            $errors['password'] = "Usuario/Contraseña no válido";
        }
    }

    return [$errors, $user];
}

/**
 * Validates the edit profile form and fills an array of error messages if validation fails.
 * 
 * Note: for security reasons, existing email is only checked if there are no other errors.
 * @param array $entry User input data
 * @param array $requiredFields Required form fields
 * @param array $user User data before update
 * @return array $errors Error messages. Empty if no empty field
 */
function validateEditProfile(array $entry, array $user): array {
    $formFields = require __DIR__ . "/../config/formFields.php";
    $requiredFields = $formFields['editProfile'];
    $errors = validateForm($entry, $requiredFields);

    if (empty($errors)) {
        $newUsername = $entry['username'];
        $newEmail = $entry['email'];
        $password = $entry['password'] ?? '';

        if (!isValidEmail($newEmail)) {
            $errors['email'] = "Formato de email incorrecto";
        }

        if ($password != '' && strlen($password) < 6) {
            $errors['password'] = "La contraseña debe tener al menos 6 caracteres";
        }

        if (empty($errors) && $newUsername != $user['username'] && isset($_SESSION['users'][$newUsername])) {
            $errors['username'] = "Ya existe una cuenta con ese nombre de usuario";
        }

        $users = $_SESSION['users'] ?? [];
        $matches = array_filter($users, fn($u) => $u['email'] == $newEmail);
        
        if (empty($errors) && $newEmail != $user['email'] && !empty($matches)) {
            $errors['email'] = "Ya existe una cuenta con ese email";
        }
    }

    return $errors;
}

/**
 * Validates the create route form and fills an array of error messages if validation fails.
 * 
 * Note: for security reasons, existing email is only checked if there are no other errors.
 * @param array $entry User input data
 * @param array $requiredFields Required form fields
 * @return array $errors Error messages. Empty if no empty field
 */
function validateCreateRoute(array $entry): array {
    $formFields = require __DIR__ . "/../config/formFields.php";
    $requiredFields = $formFields['routeCreate'];
    $errors = validateForm($entry, $requiredFields);

    return $errors;
}
?>