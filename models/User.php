<?php
/**
 * Modelo User
 * Manejo de operaciones de autenticacion y CRUD de usuarios
 */
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Lógica de Autenticación
    public function login($username, $password) {
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM usuarios u 
                INNER JOIN roles r ON u.rol_id = r.id 
                WHERE u.username = :username AND u.estado = 'activo'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // Logs de depuración
        $db_found = $user ? "SI" : "NO";
        $hash_ok = ($user && password_verify($password, $user['password'])) ? "SI" : "NO";
        $db_hash = $user ? $user['password'] : "N/A";
        
        $debug_msg = date('Y-m-d H:i:s') . " - [UserModel] DB_Found: $db_found, Hash_Match: $hash_ok, Hash_DB: '$db_hash'\n";
        file_put_contents(ROOT_DIR . 'logs/debug.log', $debug_msg, FILE_APPEND);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    // Obtener todos los usuarios activos
    public function getAll() {
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM usuarios u
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.estado = 'activo'
                ORDER BY u.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener roles activos para los select del formulario
    public function getRoles() {
        $sql = "SELECT * FROM roles ORDER BY id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Crear un nuevo usuario
    public function create($data) {
        try {
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            $sql = "INSERT INTO usuarios (rol_id, username, password, nombre_completo, email, estado) 
                    VALUES (:rol_id, :username, :password, :nombre_completo, :email, 'activo')";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':rol_id', $data['rol_id'], PDO::PARAM_INT);
            $stmt->bindParam(':username', $data['username'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':nombre_completo', $data['nombre_completo'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // Obtener usuario por ID para edicion
    public function getById($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Actualizar usuario
    public function update($id, $data) {
        try {
            if (!empty($data['password'])) {
                // Actualizar con nueva contraseña
                $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
                $sql = "UPDATE usuarios SET 
                        rol_id = :rol_id, 
                        username = :username, 
                        password = :password, 
                        nombre_completo = :nombre_completo, 
                        email = :email 
                        WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            } else {
                // Actualizar sin tocar la contraseña
                $sql = "UPDATE usuarios SET 
                        rol_id = :rol_id, 
                        username = :username, 
                        nombre_completo = :nombre_completo, 
                        email = :email 
                        WHERE id = :id";
                $stmt = $this->db->prepare($sql);
            }
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':rol_id', $data['rol_id'], PDO::PARAM_INT);
            $stmt->bindParam(':username', $data['username'], PDO::PARAM_STR);
            $stmt->bindParam(':nombre_completo', $data['nombre_completo'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // Soft delete de un usuario
    public function delete($id) {
        $sql = "UPDATE usuarios SET estado = 'inactivo' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}