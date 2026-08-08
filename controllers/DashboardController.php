<?php
require_once APP_DIR . 'Controller.php';

class DashboardController extends Controller {

    public function __construct() {
        // Proteger la ruta: si no hay sesión iniciada, redirigir al Login
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
    }

    public function index() {
        $db = Database::getInstance();

        // 1. Total Productos Activos
        $stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE estado = 'activo'");
        $totalProductos = $stmt->fetch()['total'];

        // 2. Stock Critico (Productos con stock menor o igual al minimo)
        $stmt = $db->query("SELECT COUNT(*) as total FROM inventario i 
                            INNER JOIN productos p ON i.producto_id = p.id 
                            WHERE i.cantidad <= p.stock_minimo AND p.estado = 'activo'");
        $stockCritico = $stmt->fetch()['total'];

        // 3. Entradas del mes
        $stmt = $db->query("SELECT SUM(cantidad) as total FROM movimientos_inventario 
                            WHERE tipo_movimiento = 'entrada' AND MONTH(fecha_movimiento) = MONTH(CURRENT_DATE()) AND YEAR(fecha_movimiento) = YEAR(CURRENT_DATE())");
        $entradasMes = $stmt->fetch()['total'] ?? 0;

        // 4. Salidas del mes
        $stmt = $db->query("SELECT SUM(cantidad) as total FROM movimientos_inventario 
                            WHERE tipo_movimiento = 'salida' AND MONTH(fecha_movimiento) = MONTH(CURRENT_DATE()) AND YEAR(fecha_movimiento) = YEAR(CURRENT_DATE())");
        $salidasMes = $stmt->fetch()['total'] ?? 0;

        // 5. Total Facturado del Mes
        $stmt = $db->query("SELECT SUM(total) as total FROM facturas WHERE estado = 'emitida' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
        $totalFacturadoMes = $stmt->fetch()['total'] ?? 0;

        // 6. Desglose por Categorías para Gráfico Donut
        $stmt = $db->query("SELECT c.nombre, COUNT(p.id) as cantidad FROM categorias c LEFT JOIN productos p ON c.id = p.categoria_id AND p.estado = 'activo' GROUP BY c.id ORDER BY cantidad DESC LIMIT 5");
        $categoriasData = $stmt->fetchAll();

        // 7. Tendencia Mensual (Últimos 6 meses)
        $stmt = $db->query("SELECT DATE_FORMAT(fecha_movimiento, '%b %Y') as mes,
                                   SUM(CASE WHEN tipo_movimiento = 'entrada' THEN cantidad ELSE 0 END) as entradas,
                                   SUM(CASE WHEN tipo_movimiento = 'salida' THEN cantidad ELSE 0 END) as salidas
                            FROM movimientos_inventario
                            WHERE fecha_movimiento >= DATE_SUB(CURRENT_DATE(), INTERVAL 6 MONTH)
                            GROUP BY YEAR(fecha_movimiento), MONTH(fecha_movimiento)
                            ORDER BY fecha_movimiento ASC");
        $movimientosMeses = $stmt->fetchAll();

        // 8. Ultimos 8 Movimientos para la tabla del Panel General
        $stmt = $db->query("SELECT m.*, p.nombre as producto_nombre, p.medida, u.nombre_completo as usuario_nombre 
                            FROM movimientos_inventario m 
                            INNER JOIN productos p ON m.producto_id = p.id 
                            INNER JOIN usuarios u ON m.usuario_id = u.id 
                            ORDER BY m.fecha_movimiento DESC LIMIT 8");
        $ultimosMovimientos = $stmt->fetchAll();

        $data = [
            'totalProductos' => $totalProductos,
            'stockCritico' => $stockCritico,
            'entradasMes' => $entradasMes,
            'salidasMes' => $salidasMes,
            'totalFacturadoMes' => $totalFacturadoMes,
            'categoriasData' => $categoriasData,
            'movimientosMeses' => $movimientosMeses,
            'ultimosMovimientos' => $ultimosMovimientos
        ];

        $this->view('dashboard/index', $data);
    }

    // Endpoint JSON para Búsqueda Global en tiempo real (Autocompletado)
    public function searchJson() {
        if (!isset($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['productos' => [], 'movimientos' => [], 'usuarios' => []]);
            exit();
        }

        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 1) {
            header('Content-Type: application/json');
            echo json_encode(['productos' => [], 'movimientos' => [], 'usuarios' => []]);
            exit();
        }

        $db = Database::getInstance();
        $searchTerm = "%$q%";

        // 1. Buscar Productos / Inventario
        $sqlProd = "SELECT p.id, p.codigo, p.nombre, p.medida, m.nombre as marca, c.nombre as categoria, i.cantidad as stock
                    FROM productos p
                    INNER JOIN marcas m ON p.marca_id = m.id
                    INNER JOIN categorias c ON p.categoria_id = c.id
                    LEFT JOIN inventario i ON p.id = i.producto_id
                    WHERE p.estado = 'activo' AND (
                        p.codigo LIKE :q OR p.nombre LIKE :q OR p.medida LIKE :q OR m.nombre LIKE :q OR c.nombre LIKE :q
                    )
                    ORDER BY p.nombre ASC LIMIT 8";
        $stmtProd = $db->prepare($sqlProd);
        $stmtProd->bindValue(':q', $searchTerm);
        $stmtProd->execute();
        $productos = $stmtProd->fetchAll();

        // 2. Buscar Movimientos (Entradas / Salidas)
        $sqlMov = "SELECT m.id, m.tipo_movimiento, m.cantidad, m.fecha_movimiento, m.referencia, m.observaciones, p.nombre as producto_nombre, p.medida
                   FROM movimientos_inventario m
                   INNER JOIN productos p ON m.producto_id = p.id
                   WHERE p.nombre LIKE :q OR p.medida LIKE :q OR m.referencia LIKE :q OR m.observaciones LIKE :q
                   ORDER BY m.fecha_movimiento DESC LIMIT 8";
        $stmtMov = $db->prepare($sqlMov);
        $stmtMov->bindValue(':q', $searchTerm);
        $stmtMov->execute();
        $movimientos = $stmtMov->fetchAll();

        // 3. Buscar Facturas
        $sqlFac = "SELECT f.id, f.numero_factura, f.ncf, f.cliente_nombre, f.total, f.created_at, f.estado
                   FROM facturas f
                   WHERE f.numero_factura LIKE :q OR f.ncf LIKE :q OR f.cliente_nombre LIKE :q OR f.cliente_rnc_cedula LIKE :q
                   ORDER BY f.created_at DESC LIMIT 5";
        $stmtFac = $db->prepare($sqlFac);
        $stmtFac->bindValue(':q', $searchTerm);
        $stmtFac->execute();
        $facturas = $stmtFac->fetchAll();

        // 4. Buscar Usuarios (Solo si es administrador)
        $usuarios = [];
        if (isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1) {
            $sqlUser = "SELECT u.id, u.nombre_completo, u.username, u.email, r.nombre as rol
                        FROM usuarios u
                        INNER JOIN roles r ON u.rol_id = r.id
                        WHERE u.estado = 'activo' AND (
                            u.nombre_completo LIKE :q OR u.username LIKE :q OR u.email LIKE :q OR r.nombre LIKE :q
                        )
                        ORDER BY u.nombre_completo ASC LIMIT 5";
            $stmtUser = $db->prepare($sqlUser);
            $stmtUser->bindValue(':q', $searchTerm);
            $stmtUser->execute();
            $usuarios = $stmtUser->fetchAll();
        }

        header('Content-Type: application/json');
        echo json_encode([
            'productos' => $productos,
            'movimientos' => $movimientos,
            'facturas' => $facturas,
            'usuarios' => $usuarios
        ]);
        exit();
    }
}