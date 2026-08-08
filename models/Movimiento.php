<?php
/**
 * Modelo Movimiento
 * Controla el registro de entradas y salidas de stock con transacciones ACID
 */
class Movimiento {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Obtener todas las entradas de inventario registradas
    public function getEntradas() {
        $sql = "SELECT m.*, p.nombre as producto_nombre, p.medida, p.codigo, b.nombre as marca_nombre, u.nombre_completo as usuario_nombre 
                FROM movimientos_inventario m
                INNER JOIN productos p ON m.producto_id = p.id
                INNER JOIN marcas b ON p.marca_id = b.id
                INNER JOIN usuarios u ON m.usuario_id = u.id
                WHERE m.tipo_movimiento = 'entrada'
                ORDER BY m.fecha_movimiento DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener todas las salidas de inventario registradas vinculadas con sus facturas
    public function getSalidas() {
        $sql = "SELECT m.*, p.nombre as producto_nombre, p.medida, p.codigo, b.nombre as marca_nombre, u.nombre_completo as usuario_nombre,
                       f.id as factura_id, f.numero_factura, f.ncf, f.cliente_nombre, f.total as total_facturado
                FROM movimientos_inventario m
                INNER JOIN productos p ON m.producto_id = p.id
                INNER JOIN marcas b ON p.marca_id = b.id
                INNER JOIN usuarios u ON m.usuario_id = u.id
                LEFT JOIN facturas f ON (f.movimiento_id = m.id OR f.numero_factura = m.referencia COLLATE utf8mb4_unicode_ci)
                WHERE m.tipo_movimiento = 'salida'
                ORDER BY m.fecha_movimiento DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Registrar Entrada de Stock (Suma al Inventario)
    public function registrarEntrada($data) {
        try {
            $this->db->beginTransaction();

            // 1. Insertar el movimiento
            $sql = "INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo_movimiento, cantidad, referencia, observaciones) 
                    VALUES (:producto_id, :usuario_id, 'entrada', :cantidad, :referencia, :observaciones)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $data['usuario_id'], PDO::PARAM_INT);
            $stmt->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
            $stmt->bindParam(':referencia', $data['referencia'], PDO::PARAM_STR);
            $stmt->bindParam(':observaciones', $data['observaciones'], PDO::PARAM_STR);
            $stmt->execute();

            // 2. Sumar stock actual
            $sql_inv = "UPDATE inventario SET cantidad = cantidad + :cantidad WHERE producto_id = :producto_id";
            $stmt_inv = $this->db->prepare($sql_inv);
            $stmt_inv->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt_inv->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
            $stmt_inv->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Registrar Salida de Stock (Resta al Inventario con validación de existencia)
    public function registrarSalida($data) {
        try {
            $this->db->beginTransaction();

            // 1. Verificar stock actual disponible
            $sql_check = "SELECT cantidad FROM inventario WHERE producto_id = :producto_id FOR UPDATE";
            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt_check->execute();
            $inv = $stmt_check->fetch();

            if (!$inv || $inv['cantidad'] < $data['cantidad']) {
                // Stock insuficiente
                $this->db->rollBack();
                return false;
            }

            // 2. Insertar el movimiento de salida
            $sql = "INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo_movimiento, cantidad, referencia, observaciones) 
                    VALUES (:producto_id, :usuario_id, 'salida', :cantidad, :referencia, :observaciones)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $data['usuario_id'], PDO::PARAM_INT);
            $stmt->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
            $stmt->bindParam(':referencia', $data['referencia'], PDO::PARAM_STR);
            $stmt->bindParam(':observaciones', $data['observaciones'], PDO::PARAM_STR);
            $stmt->execute();

            // 3. Restar stock actual
            $sql_inv = "UPDATE inventario SET cantidad = cantidad - :cantidad WHERE producto_id = :producto_id";
            $stmt_inv = $this->db->prepare($sql_inv);
            $stmt_inv->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
            $stmt_inv->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
            $stmt_inv->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}