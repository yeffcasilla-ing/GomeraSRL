<?php
/**
 * Modelo Producto
 * Manejo de operaciones del catalogo de neumaticos (productos) y su inventario
 */
class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Obtener todos los productos activos con sus uniones (JOINs)
    public function getAll() {
        $sql = "SELECT p.*, c.nombre as categoria_nombre, m.nombre as marca_nombre, i.cantidad as stock, i.ubicacion 
                FROM productos p 
                INNER JOIN categorias c ON p.categoria_id = c.id 
                INNER JOIN marcas m ON p.marca_id = m.id 
                LEFT JOIN inventario i ON p.id = i.producto_id 
                WHERE p.estado = 'activo'
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener categorias activas para los select de los formularios
    public function getCategories() {
        $sql = "SELECT * FROM categorias WHERE estado = 'activo' ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener marcas activas para los select de los formularios
    public function getBrands() {
        $sql = "SELECT * FROM marcas WHERE estado = 'activo' ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Crear un producto e inicializar su inventario en 0
    public function create($data) {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO productos (categoria_id, marca_id, codigo, nombre, medida, ancho, perfil, aro, indice_carga_velocidad, descripcion, precio_compra, precio_venta, stock_minimo, estado) 
                    VALUES (:categoria_id, :marca_id, :codigo, :nombre, :medida, :ancho, :perfil, :aro, :indice_carga_velocidad, :descripcion, :precio_compra, :precio_venta, :stock_minimo, 'activo')";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':categoria_id', $data['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':marca_id', $data['marca_id'], PDO::PARAM_INT);
            $stmt->bindParam(':codigo', $data['codigo'], PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':medida', $data['medida'], PDO::PARAM_STR);
            $stmt->bindParam(':ancho', $data['ancho'], PDO::PARAM_STR);
            $stmt->bindParam(':perfil', $data['perfil'], PDO::PARAM_STR);
            $stmt->bindParam(':aro', $data['aro'], PDO::PARAM_STR);
            $stmt->bindParam(':indice_carga_velocidad', $data['indice_carga_velocidad'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $data['descripcion'], PDO::PARAM_STR);
            $stmt->bindParam(':precio_compra', $data['precio_compra'], PDO::PARAM_STR);
            $stmt->bindParam(':precio_venta', $data['precio_venta'], PDO::PARAM_STR);
            $stmt->bindParam(':stock_minimo', $data['stock_minimo'], PDO::PARAM_INT);
            $stmt->execute();

            $productoId = $this->db->lastInsertId();

            // Inicializar el stock en 0 en la tabla inventario
            $sql_inv = "INSERT INTO inventario (producto_id, cantidad, ubicacion) VALUES (:producto_id, 0, :ubicacion)";
            $stmt_inv = $this->db->prepare($sql_inv);
            $stmt_inv->bindParam(':producto_id', $productoId, PDO::PARAM_INT);
            $stmt_inv->bindParam(':ubicacion', $data['ubicacion'], PDO::PARAM_STR);
            $stmt_inv->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Obtener un producto por ID para edicion
    public function getById($id) {
        $sql = "SELECT p.*, i.cantidad as stock, i.ubicacion 
                FROM productos p 
                LEFT JOIN inventario i ON p.id = i.producto_id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Actualizar producto y su ubicacion
    public function update($id, $data) {
        try {
            $this->db->beginTransaction();

            $sql = "UPDATE productos SET 
                    categoria_id = :categoria_id, 
                    marca_id = :marca_id, 
                    codigo = :codigo, 
                    nombre = :nombre, 
                    medida = :medida, 
                    ancho = :ancho,
                    perfil = :perfil,
                    aro = :aro,
                    indice_carga_velocidad = :indice_carga_velocidad,
                    descripcion = :descripcion, 
                    precio_compra = :precio_compra, 
                    precio_venta = :precio_venta, 
                    stock_minimo = :stock_minimo 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':categoria_id', $data['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':marca_id', $data['marca_id'], PDO::PARAM_INT);
            $stmt->bindParam(':codigo', $data['codigo'], PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':medida', $data['medida'], PDO::PARAM_STR);
            $stmt->bindParam(':ancho', $data['ancho'], PDO::PARAM_STR);
            $stmt->bindParam(':perfil', $data['perfil'], PDO::PARAM_STR);
            $stmt->bindParam(':aro', $data['aro'], PDO::PARAM_STR);
            $stmt->bindParam(':indice_carga_velocidad', $data['indice_carga_velocidad'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $data['descripcion'], PDO::PARAM_STR);
            $stmt->bindParam(':precio_compra', $data['precio_compra'], PDO::PARAM_STR);
            $stmt->bindParam(':precio_venta', $data['precio_venta'], PDO::PARAM_STR);
            $stmt->bindParam(':stock_minimo', $data['stock_minimo'], PDO::PARAM_INT);
            $stmt->execute();

            // Actualizar ubicacion en inventario
            $sql_inv = "UPDATE inventario SET ubicacion = :ubicacion WHERE producto_id = :producto_id";
            $stmt_inv = $this->db->prepare($sql_inv);
            $stmt_inv->bindParam(':producto_id', $id, PDO::PARAM_INT);
            $stmt_inv->bindParam(':ubicacion', $data['ubicacion'], PDO::PARAM_STR);
            $stmt_inv->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Soft delete para mantener auditoria e historiales intactos
    public function delete($id) {
        $sql = "UPDATE productos SET estado = 'inactivo' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}