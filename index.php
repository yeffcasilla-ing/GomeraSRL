<?php
/**
 * Front Controller
 * Proyecto: GOMERARD-INV-2026-01
 */

require_once 'config/config.php';
require_once 'config/database.php';

// Carga automática de controladores y enrutamiento básico
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile = CONTROLLERS_DIR . $controllerClass . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerInstance = new $controllerClass();
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        // Manejo de Error 404 (Acción no encontrada)
        die("Error 404: Acción no encontrada.");
    }
} else {
    // Manejo de Error 404 (Controlador no encontrado)
    die("Error 404: Controlador no encontrado.");
}
