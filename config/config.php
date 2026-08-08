<?php
/**
 * Configuración Principal del Sistema
 * Proyecto: GOMERARD-INV-2026-01
 */

// Configuración de Errores (Desactivar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// URL Principal del Sistema (Detección Dinámica Local vs Producción)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'gomerasrl.online';

if ($host === 'localhost' || $host === '127.0.0.1') {
    define('BASE_URL', $protocol . $host . '/GOMERAsrl/');
} else {
    define('BASE_URL', 'https://gomerasrl.online/');
}

// Configuración de Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Modificar según entorno
define('DB_PASS', ''); // Modificar según entorno
define('DB_NAME', 'gomerard_db');
define('DB_CHARSET', 'utf8mb4');

// Rutas de Directorios Absolutos
define('ROOT_DIR', dirname(__DIR__) . '/');
define('APP_DIR', ROOT_DIR . 'app/');
define('MODELS_DIR', ROOT_DIR . 'models/');
define('VIEWS_DIR', ROOT_DIR . 'views/');
define('CONTROLLERS_DIR', ROOT_DIR . 'controllers/');
define('UPLOADS_DIR', ROOT_DIR . 'uploads/');

// Configuración de Sesión
session_start();
session_regenerate_id(true); // Prevenir Session Fixation
