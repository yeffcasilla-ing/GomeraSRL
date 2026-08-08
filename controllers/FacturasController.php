<?php
require_once APP_DIR . 'Controller.php';

/**
 * Controlador de Facturación y Comprobantes Fiscales (NCF)
 */
class FacturasController extends Controller {
    private $facturaModel;
    private $productoModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
        $this->facturaModel = $this->model('Factura');
        $this->productoModel = $this->model('Producto');
    }

    // Listado general de facturas e indicadores financieros
    public function index() {
        $facturas = $this->facturaModel->getAll();
        $productos = $this->productoModel->getAll();

        // Totales financieros de facturación activa
        $totalFacturado = 0;
        $totalItbis = 0;
        $totalEmitidas = 0;
        $facturasMes = 0;
        $currentMonth = date('Y-m');

        foreach ($facturas as $f) {
            if ($f['estado'] === 'emitida') {
                $totalFacturado += floatval($f['total']);
                $totalItbis += floatval($f['itbis']);
                $totalEmitidas++;

                if (strpos($f['created_at'], $currentMonth) === 0) {
                    $facturasMes++;
                }
            }
        }

        $data = [
            'facturas' => $facturas,
            'productos' => $productos,
            'stats' => [
                'totalFacturado' => $totalFacturado,
                'totalItbis' => $totalItbis,
                'totalEmitidas' => $totalEmitidas,
                'facturasMes' => $facturasMes
            ],
            'success' => $_SESSION['success_msg'] ?? '',
            'error' => $_SESSION['error_msg'] ?? ''
        ];
        unset($_SESSION['success_msg']);
        unset($_SESSION['error_msg']);

        $this->view('facturas/index', $data);
    }

    // Obtener datos de factura por AJAX (para modal de vista rápida)
    public function getInvoiceJson() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $header = $this->facturaModel->getById($id);
            $details = $this->facturaModel->getDetails($id);

            header('Content-Type: application/json');
            echo json_encode([
                'header' => $header,
                'details' => $details
            ]);
            exit();
        }
    }

    // Vista imprimible de la factura (Plantilla de Impresión / Formato Ticket / A4)
    public function imprimir() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $header = $this->facturaModel->getById($id);
            $details = $this->facturaModel->getDetails($id);

            if (!$header) {
                die("Factura no encontrada.");
            }

            $data = [
                'header' => $header,
                'details' => $details
            ];

            $this->view('facturas/imprimir', $data);
        } else {
            $this->redirect('index.php?controller=Facturas&action=index');
        }
    }

    // Crear nueva factura desde el módulo POS / Facturación rápida
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $clienteNombre = trim(filter_input(INPUT_POST, 'cliente_nombre', FILTER_SANITIZE_SPECIAL_CHARS));
            $clienteRnc = trim(filter_input(INPUT_POST, 'cliente_rnc_cedula', FILTER_SANITIZE_SPECIAL_CHARS));
            $metodoPago = $_POST['metodo_pago'] ?? 'efectivo';
            $observaciones = trim(filter_input(INPUT_POST, 'observaciones', FILTER_SANITIZE_SPECIAL_CHARS));

            $productoIds = $_POST['producto_id'] ?? [];
            $cantidades = $_POST['cantidad'] ?? [];
            $precios = $_POST['precio_unitario'] ?? [];

            if (empty($clienteNombre)) {
                $clienteNombre = 'Cliente Contado';
            }

            if (empty($productoIds) || count($productoIds) === 0) {
                $_SESSION['error_msg'] = 'Debe seleccionar al menos un artículo para generar la factura.';
                $this->redirect('index.php?controller=Facturas&action=index');
                return;
            }

            $detalles = [];
            $subtotalGeneral = 0;

            for ($i = 0; $i < count($productoIds); $i++) {
                $pId = intval($productoIds[$i]);
                $cant = intval($cantidades[$i]);
                $precio = floatval($precios[$i]);

                if ($pId > 0 && $cant > 0) {
                    // Verificar stock disponible
                    $prod = $this->productoModel->getById($pId);
                    if ($prod && $prod['stock'] < $cant) {
                        $_SESSION['error_msg'] = "Stock insuficiente para '{$prod['nombre']}'. Disponible: {$prod['stock']}, Solicitado: {$cant}.";
                        $this->redirect('index.php?controller=Facturas&action=index');
                        return;
                    }

                    $subtotalItem = $cant * $precio;
                    $subtotalGeneral += $subtotalItem;

                    $detalles[] = [
                        'producto_id' => $pId,
                        'cantidad' => $cant,
                        'precio_unitario' => $precio,
                        'subtotal' => $subtotalItem
                    ];
                }
            }

            $itbis = round($subtotalGeneral * 0.18, 2);
            $total = $subtotalGeneral + $itbis;

            $data = [
                'cliente_nombre' => $clienteNombre,
                'cliente_rnc_cedula' => $clienteRnc,
                'usuario_id' => $_SESSION['user_id'],
                'metodo_pago' => $metodoPago,
                'subtotal' => $subtotalGeneral,
                'itbis' => $itbis,
                'total' => $total,
                'observaciones' => $observaciones
            ];

            $facturaId = $this->facturaModel->create($data, $detalles);

            if ($facturaId) {
                $_SESSION['success_msg'] = 'Factura emitida correctamente. Código de comprobante registrado.';
                $this->redirect('index.php?controller=Facturas&action=imprimir&id=' . $facturaId);
            } else {
                $_SESSION['error_msg'] = 'Error al registrar y emitir la factura.';
                $this->redirect('index.php?controller=Facturas&action=index');
            }
        }
    }

    // Anular factura
    public function anular() {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            if ($this->facturaModel->anular($id)) {
                $_SESSION['success_msg'] = 'La factura ha sido anulada y el inventario fue repuesto.';
            } else {
                $_SESSION['error_msg'] = 'Error al anular la factura.';
            }
        }
        $this->redirect('index.php?controller=Facturas&action=index');
    }
}
