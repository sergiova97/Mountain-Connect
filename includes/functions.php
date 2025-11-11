<?php
/**
 * Validates if required fields are not empty
 * 
 * @param array $entry Form input data
 * @param array $fields Form fields to validate
 * @return array $errors Error messages. Empty if no empty field
 */
function validateForm(array $entry, array $fields): array { // TODO: añádir al array el valor, para no mostrar el id en inglés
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
 * Validates if the email matches the format
 * 
 * @param string $email Text to validate the format
 * @return bool true if valid email, false otherwise 
 */
function isValidEmail(string $email): bool {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

/**
 * Check if two strings are equal
 * 
 * @param string $str1
 * @param string $str2
 * @return bool true if $str1=$str2, false otherwise
 */
function stringMatch(string $str1, string $str2): bool {
    return trim($str1) == trim($str2);
}

/**
 * Get uploads directory
 * 
 * @return string uploads directory from project root
 */
function getUploadDir(): string {
    return BASE_URL . '/uploads/';
}

/**
 * Get image url
 * 
 * @return string image url from project root
 */
function getUploadUrl(string $filename): string {
    return BASE_URL . '/uploads/' . $filename;
}
?>