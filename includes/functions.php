<?php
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
?>