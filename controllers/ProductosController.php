<?php
require_once APP_DIR . 'Controller.php';

/**
 * Controlador de Productos
 * Manejo de operaciones del CRUD de productos e inventario
 */
class ProductosController extends Controller {
    private $productoModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
        $this->productoModel = $this->model('Producto');
    }

    // Renderizar listado de productos
    public function index() {
        $productos = $this->productoModel->getAll();
        $categorias = $this->productoModel->getCategories();
        $marcas = $this->productoModel->getBrands();

        $data = [
            'productos' => $productos,
            'categorias' => $categorias,
            'marcas' => $marcas,
            'success' => $_SESSION['success_msg'] ?? '',
            'error' => $_SESSION['error_msg'] ?? ''
        ];
        unset($_SESSION['success_msg']);
        unset($_SESSION['error_msg']);

        $this->view('productos/index', $data);
    }

    // Guardar nuevo producto
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'categoria_id' => intval($_POST['categoria_id']),
                'marca_id' => intval($_POST['marca_id']),
                'codigo' => trim(filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS)),
                'nombre' => trim(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS)),
                'medida' => trim(filter_input(INPUT_POST, 'medida', FILTER_SANITIZE_SPECIAL_CHARS)),
                'ancho' => trim(filter_input(INPUT_POST, 'ancho', FILTER_SANITIZE_SPECIAL_CHARS)),
                'perfil' => trim(filter_input(INPUT_POST, 'perfil', FILTER_SANITIZE_SPECIAL_CHARS)),
                'aro' => trim(filter_input(INPUT_POST, 'aro', FILTER_SANITIZE_SPECIAL_CHARS)),
                'indice_carga_velocidad' => trim(filter_input(INPUT_POST, 'indice_carga_velocidad', FILTER_SANITIZE_SPECIAL_CHARS)),
                'descripcion' => trim(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_SPECIAL_CHARS)),
                'precio_compra' => floatval($_POST['precio_compra']),
                'precio_venta' => floatval($_POST['precio_venta']),
                'stock_minimo' => intval($_POST['stock_minimo']),
                'ubicacion' => trim(filter_input(INPUT_POST, 'ubicacion', FILTER_SANITIZE_SPECIAL_CHARS))
            ];

            if ($this->productoModel->create($data)) {
                $_SESSION['success_msg'] = 'Producto agregado exitosamente al catálogo.';
            } else {
                $_SESSION['error_msg'] = 'Error al agregar el producto. Verifique que el código no esté duplicado.';
            }
        }
        $this->redirect('index.php?controller=Productos&action=index');
    }

    // Obtener datos de un producto en formato JSON para edicion via AJAX
    public function edit() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $producto = $this->productoModel->getById($id);
            header('Content-Type: application/json');
            echo json_encode($producto);
            exit();
        }
    }

    // Actualizar producto
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $data = [
                'categoria_id' => intval($_POST['categoria_id']),
                'marca_id' => intval($_POST['marca_id']),
                'codigo' => trim(filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS)),
                'nombre' => trim(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS)),
                'medida' => trim(filter_input(INPUT_POST, 'medida', FILTER_SANITIZE_SPECIAL_CHARS)),
                'ancho' => trim(filter_input(INPUT_POST, 'ancho', FILTER_SANITIZE_SPECIAL_CHARS)),
                'perfil' => trim(filter_input(INPUT_POST, 'perfil', FILTER_SANITIZE_SPECIAL_CHARS)),
                'aro' => trim(filter_input(INPUT_POST, 'aro', FILTER_SANITIZE_SPECIAL_CHARS)),
                'indice_carga_velocidad' => trim(filter_input(INPUT_POST, 'indice_carga_velocidad', FILTER_SANITIZE_SPECIAL_CHARS)),
                'descripcion' => trim(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_SPECIAL_CHARS)),
                'precio_compra' => floatval($_POST['precio_compra']),
                'precio_venta' => floatval($_POST['precio_venta']),
                'stock_minimo' => intval($_POST['stock_minimo']),
                'ubicacion' => trim(filter_input(INPUT_POST, 'ubicacion', FILTER_SANITIZE_SPECIAL_CHARS))
            ];

            if ($this->productoModel->update($id, $data)) {
                $_SESSION['success_msg'] = 'Producto actualizado exitosamente.';
            } else {
                $_SESSION['error_msg'] = 'Error al actualizar los datos del producto.';
            }
        }
        $this->redirect('index.php?controller=Productos&action=index');
    }

    // Desactivar un producto (Soft Delete)
    public function delete() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            if ($this->productoModel->delete($id)) {
                $_SESSION['success_msg'] = 'El producto ha sido desactivado del catalogo.';
            } else {
                $_SESSION['error_msg'] = 'Error al desactivar el producto.';
            }
        }
        $this->redirect('index.php?controller=Productos&action=index');
    }
}