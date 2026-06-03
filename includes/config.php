<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'site_template');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME',    'SiteTemplate');
define('SITE_URL', 'http://localhost/project');

define('ROOT_PATH',    dirname(__DIR__) . '/');
define('UPLOAD_PATH',  ROOT_PATH . 'assets/uploads/');
define('UPLOAD_URL',   SITE_URL . '/assets/uploads/');

define('AVATAR_MAX_SIZE',  2 * 1024 * 1024);
define('AVATAR_ALLOWED',   ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}

date_default_timezone_set('Europe/Moscow');

define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
