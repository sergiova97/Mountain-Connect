<?php
if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/..'));
}

if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];

    if ($host === 'mountain-connect.local') {
        $baseUrl = $protocol . $host;
    } else {
        $baseUrl = $protocol . $host . '/mountain-connect/public';
    }
    define('BASE_URL', $baseUrl);
}

if (!defined('MAX_FILE_SIZE_MB')) {
    define('MAX_FILE_SIZE_MB', 2);
}
?>