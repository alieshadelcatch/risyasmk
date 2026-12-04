<?php
declare(strict_types=1);

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (substr($scriptDirectory, -6) === '/admin') {
    $scriptDirectory = substr($scriptDirectory, 0, -6);
}

define('BASE_URL', $scriptDirectory === '/' ? '' : rtrim($scriptDirectory, '/'));
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'db_bangsa');
define('DB_USER', 'bnb');
define('DB_PASS', 'bnbjaya@');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
