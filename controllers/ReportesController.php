<?php
require_once APP_DIR . 'Controller.php';

/**
 * Controlador de Reportes Financieros y de Inventario
 * Permite auditar el valor comercial de la mercancia y exportar reportes en CSV
 */
class ReportesController extends Controller {
    private $db;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=Auth&action=login');
        }
        $this->db = Database::getInstance();
    }

    // Mostrar el panel de reportes de valoracion comercial
    public function index() {
        // 1. Obtener valoración total
        $sql_val = "SELECT 
                        SUM(i.cantidad) as stock_total,
                        SUM(i.cantidad * p.precio_compra) as total_inversion,
                        SUM(i.cantidad * p.precio_venta) as total_retorno
                    FROM inventario i
                    INNER JOIN productos p ON i.producto_id = p.id
                    WHERE p.estado = 'activo'";
        $stmt_val = $this->db->query($sql_val);
        $valoracion = $stmt_val->fetch();

        // 2. Obtener desglose por marcas para analisis comercial
        $sql_marcas = "SELECT 
                            m.nombre as marca_nombre,
                            SUM(i.cantidad) as total_gomas,
                            SUM(i.cantidad * p.precio_compra) as inversion_marca,
                            SUM(i.cantidad * p.precio_venta) as retorno_marca
                       FROM inventario i
                       INNER JOIN productos p ON i.producto_id = p.id
                       INNER JOIN marcas m ON p.marca_id = m.id
                       WHERE p.estado = 'activo'
                       GROUP BY m.id
                       ORDER BY total_gomas DESC";
        $stmt_marcas = $this->db->query($sql_marcas);
        $reporte_marcas = $stmt_marcas->fetchAll();

        // 3. Obtener desglose general detallado de todos los productos
        $sql_detalles = "SELECT 
                            p.codigo,
                            m.nombre as marca_nombre,
                            p.nombre as modelo_nombre,
                            p.medida,
                            i.cantidad as stock,
                            p.precio_compra,
                            p.precio_venta,
                            (i.cantidad * p.precio_compra) as costo_total_invertido,
                            (i.cantidad * p.precio_venta) as valor_total_venta
                         FROM inventario i
                         INNER JOIN productos p ON i.producto_id = p.id
                         INNER JOIN marcas m ON p.marca_id = m.id
                         WHERE p.estado = 'activo'
                         ORDER BY i.cantidad DESC";
        $stmt_det = $this->db->query($sql_detalles);
        $reporte_detallado = $stmt_det->fetchAll();

        $data = [
            'valoracion' => $valoracion,
            'reporte_marcas' => $reporte_marcas,
            'reporte_detallado' => $reporte_detallado
        ];

        $this->view('reportes/index', $data);
    }

    // Exportar catalogo completo a Excel/CSV con el BOM adecuado para caracteres especiales
    public function exportar() {
        $sql = "SELECT 
                    p.codigo,
                    m.nombre as marca_nombre,
                    p.nombre as modelo_nombre,
                    p.medida,
                    c.nombre as categoria_nombre,
                    p.precio_compra,
                    p.precio_venta,
                    i.cantidad as stock,
                    i.ubicacion
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN inventario i ON p.id = i.producto_id
                WHERE p.estado = 'activo'
                ORDER BY p.codigo ASC";
        $stmt = $this->db->query($sql);
        $productos = $stmt->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte-inventario-' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        // Imprimir BOM para forzar a Excel a leer UTF-8 correctamente
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, [
            'Codigo', 
            'Marca', 
            'Modelo', 
            'Medida', 
            'Categoria', 
            'Precio Compra (RD$)', 
            'Precio Venta (RD$)', 
            'Stock Disponible', 
            'Ubicacion en Almacen'
        ]);

        foreach ($productos as $prod) {
            fputcsv($output, [
                $prod['codigo'],
                $prod['marca_nombre'],
                $prod['modelo_nombre'],
                $prod['medida'],
                $prod['categoria_nombre'],
                $prod['precio_compra'],
                $prod['precio_venta'],
                $prod['stock'],
                $prod['ubicacion'] ?: 'Sin ubicar'
            ]);
        }

        fclose($output);
        exit();
    }
}