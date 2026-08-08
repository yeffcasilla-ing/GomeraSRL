<?php
require_once APP_DIR . 'Controller.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function login() {
        // Redirigir si ya está logueado
        if (isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Dashboard&action=index');
        }

        $data = ['error' => ''];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitización básica, filter_var puede usarse para correos o URLs específicos
            $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
            $password = trim($_POST['password']);

            // Registro de depuración del intento
            $debug_msg = date('Y-m-d H:i:s') . " - [AuthController] Intento de login recibido: Username='$username', Password_Len=" . strlen($password) . "\n";
            file_put_contents(ROOT_DIR . 'logs/debug.log', $debug_msg, FILE_APPEND);

            if (empty($username) || empty($password)) {
                $data['error'] = 'Por favor, ingrese usuario y contraseña.';
            } else {
                $loggedInUser = $this->userModel->login($username, $password);

                if ($loggedInUser) {
                    $debug_msg = date('Y-m-d H:i:s') . " - [AuthController] Login exitoso para el usuario '$username'. Redirigiendo...\n";
                    file_put_contents(ROOT_DIR . 'logs/debug.log', $debug_msg, FILE_APPEND);
                    $this->createUserSession($loggedInUser);
                } else {
                    $debug_msg = date('Y-m-d H:i:s') . " - [AuthController] Login fallido para el usuario '$username'.\n";
                    file_put_contents(ROOT_DIR . 'logs/debug.log', $debug_msg, FILE_APPEND);
                    $data['error'] = 'Usuario o contraseña incorrectos, o cuenta inactiva.';
                }
            }
        }

        $this->view('auth/login', $data);
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nombre_completo'] = $user['nombre_completo'];
        $_SESSION['rol_id'] = $user['rol_id'];
        $_SESSION['rol_nombre'] = $user['rol_nombre'];
        $this->redirect('index.php?controller=Dashboard&action=index');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['nombre_completo']);
        unset($_SESSION['rol_id']);
        unset($_SESSION['rol_nombre']);
        session_destroy();
        $this->redirect('index.php?controller=Auth&action=login');
    }
}
