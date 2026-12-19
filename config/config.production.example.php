<?php
/**
 * Plantilla de Configuración de Producción — GomeraRD SRL
 * Copie este archivo a config.php o configure las variables de entorno en su servidor web.
 * NUNCA suba credenciales reales al repositorio Git.
 */
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', getenv('APP_BASE_URL') ?: ($protocol . $host . '/'));

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'REEMPLAZAR_USUARIO_MYSQL');
define('DB_PASS', getenv('DB_PASS') ?: 'REEMPLAZAR_PASSWORD_MYSQL');
define('DB_NAME', getenv('DB_NAME') ?: 'gomerard_db');
define('DB_CHARSET', 'utf8mb4');

define('ROOT_DIR', dirname(__DIR__) . '/');
define('APP_DIR', ROOT_DIR . 'app/');
define('MODELS_DIR', ROOT_DIR . 'models/');
define('VIEWS_DIR', ROOT_DIR . 'views/');
define('CONTROLLERS_DIR', ROOT_DIR . 'controllers/');
define('UPLOADS_DIR', ROOT_DIR . 'uploads/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
