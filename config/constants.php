<?php
if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/..'));
}

if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST']; // localhost, IP, o mountain-connect.local

    // Detectar si estamos usando localhost o IP
    if ($host === 'mountain-connect.local') {
        // VirtualHost: DocumentRoot ya apunta a public, Alias sirve /assets
        $baseUrl = $protocol . $host;
    } else {
        // localhost o IP: la carpeta del proyecto debe incluirse
        $baseUrl = $protocol . $host . '/mountain-connect/public';
    }
    define('BASE_URL', $baseUrl);
}
?>