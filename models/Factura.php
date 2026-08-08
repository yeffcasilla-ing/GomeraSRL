<?php
/**
 * Modelo Factura
 * Manejo de operaciones del sistema de facturación y comprobantes fiscales (NCF)
 */
class Factura {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Obtener todas las facturas registradas con información del usuario
    public function getAll() {
        $sql = "SELECT f.*, u.nombre_completo as usuario_nombre,
                       (SELECT COUNT(*) FROM factura_detalles fd WHERE fd.factura_id = f.id) as total_items
                FROM facturas f
                INNER JOIN usuarios u ON f.usuario_id = u.id
                ORDER BY f.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener cabecera de factura por ID
    public function getById($id) {
        $sql = "SELECT f.*, u.nombre_completo as usuario_nombre, u.username
                FROM facturas f
                INNER JOIN usuarios u ON f.usuario_id = u.id
                WHERE f.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Obtener detalles (artículos) de una factura
    public function getDetails($facturaId) {
        $sql = "SELECT fd.*, p.codigo, p.nombre as producto_nombre, p.medida, m.nombre as marca_nombre, c.nombre as categoria_nombre
                FROM factura_detalles fd
                INNER JOIN productos p ON fd.producto_id = p.id
                LEFT JOIN marcas m ON p.marca_id = m.id
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE fd.factura_id = :factura_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':factura_id', $facturaId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Generar próximo número de factura secuencial (FAC-2026-XXXX)
    public function generateNumeroFactura() {
        $sql = "SELECT MAX(id) as max_id FROM facturas";
        $stmt = $this->db->query($sql);
        $row = $stmt->fetch();
        $nextId = ($row['max_id'] ?? 0) + 1;
        return 'FAC-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }

    // Generar NCF comprobante fiscal secuencial (B020000000X)
    public function generateNCF() {
        $sql = "SELECT MAX(id) as max_id FROM facturas";
        $stmt = $this->db->query($sql);
        $row = $stmt->fetch();
        $nextId = ($row['max_id'] ?? 0) + 1;
        return 'B02' . str_pad($nextId, 8, '0', STR_PAD_LEFT);
    }

    // Crear una nueva factura completa con descuento automático de inventario
    public function create($data, $detalles) {
        try {
            $this->db->beginTransaction();

            $numFactura = $this->generateNumeroFactura();
            $ncf = $this->generateNCF();

            // 1. Registrar Salida en Movimientos de Inventario (para auditoría)
            $firstItem = $detalles[0] ?? null;
            $movimientoId = null;
            if ($firstItem) {
                $sqlMov = "INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo_movimiento, cantidad, referencia, observaciones, fecha_movimiento)
                           VALUES (:producto_id, :usuario_id, 'salida', :cantidad, :referencia, :observaciones, NOW())";
                $stmtMov = $this->db->prepare($sqlMov);
                $stmtMov->execute([
                    ':producto_id' => $firstItem['producto_id'],
                    ':usuario_id' => $data['usuario_id'],
                    ':cantidad' => $firstItem['cantidad'],
                    ':referencia' => $numFactura,
                    ':observaciones' => "Venta mediante factura $numFactura a " . $data['cliente_nombre']
                ]);
                $movimientoId = $this->db->lastInsertId();
            }

            // 2. Registrar Factura Cabecera
            $sqlFac = "INSERT INTO facturas (numero_factura, ncf, cliente_nombre, cliente_rnc_cedula, usuario_id, movimiento_id, metodo_pago, subtotal, itbis, total, estado, observaciones, created_at)
                       VALUES (:numero_factura, :ncf, :cliente_nombre, :cliente_rnc_cedula, :usuario_id, :movimiento_id, :metodo_pago, :subtotal, :itbis, :total, 'emitida', :observaciones, NOW())";
            $stmtFac = $this->db->prepare($sqlFac);
            $stmtFac->execute([
                ':numero_factura' => $numFactura,
                ':ncf' => $ncf,
                ':cliente_nombre' => $data['cliente_nombre'],
                ':cliente_rnc_cedula' => $data['cliente_rnc_cedula'] ?? '',
                ':usuario_id' => $data['usuario_id'],
                ':movimiento_id' => $movimientoId,
                ':metodo_pago' => $data['metodo_pago'],
                ':subtotal' => $data['subtotal'],
                ':itbis' => $data['itbis'],
                ':total' => $data['total'],
                ':observaciones' => $data['observaciones'] ?? 'Factura generada desde el sistema de ventas.'
            ]);
            $facturaId = $this->db->lastInsertId();

            // 3. Registrar Detalles y Descontar Stock
            $stmtDet = $this->db->prepare("INSERT INTO factura_detalles (factura_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (:factura_id, :producto_id, :cantidad, :precio_unitario, :subtotal)");
            $stmtStock = $this->db->prepare("UPDATE inventario SET cantidad = cantidad - :cantidad WHERE producto_id = :producto_id");

            foreach ($detalles as $det) {
                $subtotalDet = $det['cantidad'] * $det['precio_unitario'];
                $stmtDet->execute([
                    ':factura_id' => $facturaId,
                    ':producto_id' => $det['producto_id'],
                    ':cantidad' => $det['cantidad'],
                    ':precio_unitario' => $det['precio_unitario'],
                    ':subtotal' => $subtotalDet
                ]);

                $stmtStock->execute([
                    ':cantidad' => $det['cantidad'],
                    ':producto_id' => $det['producto_id']
                ]);
            }

            $this->db->commit();
            return $facturaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Anular factura y reponer inventario
    public function anular($id) {
        try {
            $this->db->beginTransaction();

            $details = $this->getDetails($id);
            $stmtStock = $this->db->prepare("UPDATE inventario SET cantidad = cantidad + :cantidad WHERE producto_id = :producto_id");

            foreach ($details as $det) {
                $stmtStock->execute([
                    ':cantidad' => $det['cantidad'],
                    ':producto_id' => $det['producto_id']
                ]);
            }

            $stmtFac = $this->db->prepare("UPDATE facturas SET estado = 'anulada' WHERE id = :id");
            $stmtFac->bindParam(':id', $id, PDO::PARAM_INT);
            $stmtFac->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
