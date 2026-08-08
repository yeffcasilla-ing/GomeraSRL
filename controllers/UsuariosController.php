<?php
require_once APP_DIR . 'Controller.php';

/**
 * Controlador de Usuarios
 * Permite la administracion de operadores, encargados de inventario y administradores
 */
class UsuariosController extends Controller {
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
        // Restricción: Solo Administradores pueden gestionar usuarios
        if ($_SESSION['rol_id'] != 1) {
            $_SESSION['error_msg'] = 'No tiene permisos suficientes para acceder a la seccion de Usuarios.';
            $this->redirect('index.php?controller=Dashboard&action=index');
        }
        $this->userModel = $this->model('User');
    }

    // Listado de Usuarios
    public function index() {
        $usuarios = $this->userModel->getAll();
        $roles = $this->userModel->getRoles();

        $data = [
            'usuarios' => $usuarios,
            'roles' => $roles,
            'success' => $_SESSION['success_msg'] ?? '',
            'error' => $_SESSION['error_msg'] ?? ''
        ];
        unset($_SESSION['success_msg']);
        unset($_SESSION['error_msg']);

        $this->view('usuarios/index', $data);
    }

    // Guardar nuevo usuario
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'rol_id' => intval($_POST['rol_id']),
                'username' => trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS)),
                'password' => $_POST['password'],
                'nombre_completo' => trim(filter_input(INPUT_POST, 'nombre_completo', FILTER_SANITIZE_SPECIAL_CHARS)),
                'email' => trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL))
            ];

            if (empty($data['username']) || empty($data['password']) || empty($data['nombre_completo'])) {
                $_SESSION['error_msg'] = 'Todos los campos obligatorios deben estar llenos.';
            } elseif ($this->userModel->create($data)) {
                $_SESSION['success_msg'] = 'Usuario creado de manera exitosa.';
            } else {
                $_SESSION['error_msg'] = 'Error al crear el usuario. Nombre de usuario o correo ya registrados.';
            }
        }
        $this->redirect('index.php?controller=Usuarios&action=index');
    }

    // Cargar datos por JSON para edicion via AJAX
    public function edit() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $usuario = $this->userModel->getById($id);
            // Omitir el hash por seguridad antes de enviarlo
            if ($usuario) {
                unset($usuario['password']);
            }
            header('Content-Type: application/json');
            echo json_encode($usuario);
            exit();
        }
    }

    // Actualizar usuario
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $data = [
                'rol_id' => intval($_POST['rol_id']),
                'username' => trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS)),
                'password' => $_POST['password'], // Puede estar vacío si no se desea cambiar
                'nombre_completo' => trim(filter_input(INPUT_POST, 'nombre_completo', FILTER_SANITIZE_SPECIAL_CHARS)),
                'email' => trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL))
            ];

            if ($this->userModel->update($id, $data)) {
                $_SESSION['success_msg'] = 'Usuario actualizado de manera exitosa.';
            } else {
                $_SESSION['error_msg'] = 'Error al actualizar los datos del usuario.';
            }
        }
        $this->redirect('index.php?controller=Usuarios&action=index');
    }

    // Desactivar un usuario (Soft Delete)
    public function delete() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            // Prevenir auto-eliminación
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error_msg'] = 'No puede desactivarse a sí mismo.';
            } elseif ($this->userModel->delete($id)) {
                $_SESSION['success_msg'] = 'El usuario ha sido desactivado del sistema.';
            } else {
                $_SESSION['error_msg'] = 'Error al desactivar el usuario.';
            }
        }
        $this->redirect('index.php?controller=Usuarios&action=index');
    }
}