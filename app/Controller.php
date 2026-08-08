<?php
/**
 * Clase Base Controller
 * Proporciona métodos para cargar modelos y vistas
 */
class Controller {
    // Cargar modelo
    public function model($model) {
        require_once MODELS_DIR . $model . '.php';
        return new $model();
    }

    // Cargar vista
    public function view($view, $data = []) {
        if (file_exists(VIEWS_DIR . $view . '.php')) {
            require_once VIEWS_DIR . $view . '.php';
        } else {
            die("La vista no existe.");
        }
    }

    // Redirección
    public function redirect($url) {
        header('Location: ' . BASE_URL . $url);
        exit();
    }
}
