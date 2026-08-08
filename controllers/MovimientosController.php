<?php
require_once APP_DIR . 'Controller.php';

/**
 * Controlador de Movimientos de Inventario
 * Maneja las operaciones de Entradas y Salidas físicas de neumáticos
 */
class MovimientosController extends Controller {
    private $movimientoModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
        $this->movimientoModel = $this->model('Movimiento');
    }

    // Listar Entradas de Inventario
    public function entradas() {
        $entradas = $this->movimientoModel->getEntradas();
        $productoModel = $this->model('Producto');
        $productos = $productoModel->getAll();

        $data = [
            'entradas' => $entradas,
            'productos' => $productos,
            'success' => $_SESSION['success_msg'] ?? '',
            'error' => $_SESSION['error_msg'] ?? ''
        ];
        unset($_SESSION['success_msg']);
        unset($_SESSION['error_msg']);

        $this->view('movimientos/entradas', $data);
    }

    // Listar Salidas de Inventario
    public function salidas() {
        $salidas = $this->movimientoModel->getSalidas();
        $productoModel = $this->model('Producto');
        $productos = $productoModel->getAll();

        $data = [
            'salidas' => $salidas,
            'productos' => $productos,
            'success' => $_SESSION['success_msg'] ?? '',
            'error' => $_SESSION['error_msg'] ?? ''
        ];
        unset($_SESSION['success_msg']);
        unset($_SESSION['error_msg']);

        $this->view('movimientos/salidas', $data);
    }

    // Procesar Entrada de Stock
    public function storeEntrada() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'producto_id' => intval($_POST['producto_id']),
                'usuario_id' => $_SESSION['user_id'],
                'cantidad' => intval($_POST['cantidad']),
                'referencia' => trim(filter_input(INPUT_POST, 'referencia', FILTER_SANITIZE_SPECIAL_CHARS)),
                'observaciones' => trim(filter_input(INPUT_POST, 'observaciones', FILTER_SANITIZE_SPECIAL_CHARS))
            ];

            if ($data['cantidad'] <= 0) {
                $_SESSION['error_msg'] = 'La cantidad debe ser mayor a cero.';
            } elseif ($this->movimientoModel->registrarEntrada($data)) {
                $_SESSION['success_msg'] = 'Entrada de stock registrada exitosamente.';
            } else {
                $_SESSION['error_msg'] = 'Error al registrar la entrada de stock.';
            }
        }
        $this->redirect('index.php?controller=Movimientos&action=entradas');
    }

    // Procesar Salida de Stock (Integrado con Facturación Oficial NCF)
    public function storeSalida() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productoId = intval($_POST['producto_id']);
            $cantidad = intval($_POST['cantidad']);
            $referencia = trim(filter_input(INPUT_POST, 'referencia', FILTER_SANITIZE_SPECIAL_CHARS));
            $observaciones = trim(filter_input(INPUT_POST, 'observaciones', FILTER_SANITIZE_SPECIAL_CHARS));
            $generarFactura = isset($_POST['generar_factura']) && $_POST['generar_factura'] == '1';

            if ($cantidad <= 0) {
                $_SESSION['error_msg'] = 'La cantidad a despachar debe ser mayor a cero.';
                $this->redirect('index.php?controller=Movimientos&action=salidas');
                return;
            }

            // Verificar Stock disponible del producto
            $productoModel = $this->model('Producto');
            $prod = $productoModel->getById($productoId);

            if (!$prod || $prod['stock'] < $cantidad) {
                $_SESSION['error_msg'] = "Stock insuficiente para despachar '{$prod['nombre']}'. Disponible: " . ($prod['stock'] ?? 0) . ", Solicitado: {$cantidad}.";
                $this->redirect('index.php?controller=Movimientos&action=salidas');
                return;
            }

            if ($generarFactura) {
                // Registrar Salida mediante Emisión de Factura Oficial
                $facturaModel = $this->model('Factura');
                $clienteNombre = trim(filter_input(INPUT_POST, 'cliente_nombre', FILTER_SANITIZE_SPECIAL_CHARS)) ?: 'Cliente Contado';
                $clienteRnc = trim(filter_input(INPUT_POST, 'cliente_rnc_cedula', FILTER_SANITIZE_SPECIAL_CHARS));
                $metodoPago = $_POST['metodo_pago'] ?? 'efectivo';

                $subtotalItem = $cantidad * floatval($prod['precio_venta']);
                $itbis = round($subtotalItem * 0.18, 2);
                $total = $subtotalItem + $itbis;

                $dataFactura = [
                    'cliente_nombre' => $clienteNombre,
                    'cliente_rnc_cedula' => $clienteRnc,
                    'usuario_id' => $_SESSION['user_id'],
                    'metodo_pago' => $metodoPago,
                    'subtotal' => $subtotalItem,
                    'itbis' => $itbis,
                    'total' => $total,
                    'observaciones' => $observaciones ?: "Despacho directo desde salidas de stock."
                ];

                $detalles = [[
                    'producto_id' => $productoId,
                    'cantidad' => $cantidad,
                    'precio_unitario' => floatval($prod['precio_venta']),
                    'subtotal' => $subtotalItem
                ]];

                $facturaId = $facturaModel->create($dataFactura, $detalles);

                if ($facturaId) {
                    $_SESSION['success_msg'] = "Salida registrada exitosamente. Factura emitida. <a href='index.php?controller=Facturas&action=imprimir&id={$facturaId}' target='_blank' class='btn btn-sm btn-light ms-2 font-weight-bold'><i class='fa-solid fa-print me-1'></i>Imprimir Factura</a>";
                } else {
                    $_SESSION['error_msg'] = 'Error al generar la factura oficial de salida.';
                }
            } else {
                // Registrar Salida Estándar de Almacén
                $data = [
                    'producto_id' => $productoId,
                    'usuario_id' => $_SESSION['user_id'],
                    'cantidad' => $cantidad,
                    'referencia' => $referencia ?: 'DESPACHO-DIRECTO',
                    'observaciones' => $observaciones
                ];

                if ($this->movimientoModel->registrarSalida($data)) {
                    $_SESSION['success_msg'] = 'Salida de stock y despacho registrados exitosamente.';
                } else {
                    $_SESSION['error_msg'] = 'Error al registrar el despacho de stock.';
                }
            }
        }
        $this->redirect('index.php?controller=Movimientos&action=salidas');
    }
}