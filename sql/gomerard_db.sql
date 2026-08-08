-- Schema for GOMERARD-INV-2026-01
CREATE DATABASE IF NOT EXISTS `gomerard_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gomerard_db`;

-- Roles
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(50) NOT NULL,
    `descripcion` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `rol_id` INT NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nombre_completo` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE,
    `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`rol_id`) REFERENCES `roles`(`id`)
);

-- Categories
CREATE TABLE IF NOT EXISTS `categorias` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT,
    `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Brands
CREATE TABLE IF NOT EXISTS `marcas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products
CREATE TABLE IF NOT EXISTS `productos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `categoria_id` INT NOT NULL,
    `marca_id` INT NOT NULL,
    `codigo` VARCHAR(50) NOT NULL UNIQUE,
    `nombre` VARCHAR(150) NOT NULL,
    `medida` VARCHAR(50) NOT NULL,
    `ancho` VARCHAR(20) DEFAULT NULL,
    `perfil` VARCHAR(20) DEFAULT NULL,
    `aro` VARCHAR(20) DEFAULT NULL,
    `indice_carga_velocidad` VARCHAR(30) DEFAULT NULL,
    `descripcion` TEXT,
    `precio_compra` DECIMAL(10,2),
    `precio_venta` DECIMAL(10,2),
    `stock_minimo` INT DEFAULT 5,
    `imagen` VARCHAR(255),
    `estado` ENUM('activo', 'inactivo') DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`),
    FOREIGN KEY (`marca_id`) REFERENCES `marcas`(`id`)
);

-- Inventory (current stock)
CREATE TABLE IF NOT EXISTS `inventario` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `producto_id` INT NOT NULL UNIQUE,
    `cantidad` INT NOT NULL DEFAULT 0,
    `ubicacion` VARCHAR(100),
    `ultima_actualizacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
);

-- Movements (Entries and Exits history)
CREATE TABLE IF NOT EXISTS `movimientos_inventario` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `producto_id` INT NOT NULL,
    `usuario_id` INT NOT NULL,
    `tipo_movimiento` ENUM('entrada', 'salida', 'ajuste') NOT NULL,
    `cantidad` INT NOT NULL,
    `referencia` VARCHAR(100),
    `observaciones` TEXT,
    `fecha_movimiento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`),
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`)
);

-- Audit (logs of actions in the system)
CREATE TABLE IF NOT EXISTS `auditoria` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT,
    `accion` VARCHAR(255) NOT NULL,
    `tabla_afectada` VARCHAR(100),
    `registro_id` INT,
    `detalles` TEXT,
    `fecha` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
);

-- Facturas
CREATE TABLE IF NOT EXISTS `facturas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero_factura` VARCHAR(50) NOT NULL UNIQUE,
    `ncf` VARCHAR(20) DEFAULT NULL,
    `cliente_nombre` VARCHAR(150) NOT NULL DEFAULT 'Cliente Contado',
    `cliente_rnc_cedula` VARCHAR(20) DEFAULT NULL,
    `usuario_id` INT NOT NULL,
    `movimiento_id` INT DEFAULT NULL,
    `metodo_pago` ENUM('efectivo', 'tarjeta', 'transferencia', 'credito') DEFAULT 'efectivo',
    `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `itbis` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `estado` ENUM('emitida', 'anulada') DEFAULT 'emitida',
    `observaciones` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`),
    FOREIGN KEY (`movimiento_id`) REFERENCES `movimientos_inventario`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Detalles de Factura
CREATE TABLE IF NOT EXISTS `factura_detalles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `factura_id` INT NOT NULL,
    `producto_id` INT NOT NULL,
    `cantidad` INT NOT NULL,
    `precio_unitario` DECIMAL(10,2) NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`factura_id`) REFERENCES `facturas`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Data
INSERT INTO `roles` (`nombre`, `descripcion`) VALUES 
('Administrador', 'Acceso completo al sistema'),
('Encargado de Inventario', 'Gestión de entradas y salidas'),
('Operador', 'Consultas y movimientos autorizados')
ON DUPLICATE KEY UPDATE `nombre`=`nombre`;

-- Default admin user (password is 'admin' hashed with password_hash())
INSERT INTO `usuarios` (`rol_id`, `username`, `password`, `nombre_completo`, `email`, `estado`) VALUES 
(1, 'admin', '$2y$10$Ri8lwV/Mzswr6yTg/5u2Qe2W0ojhuFQU5PsVg4WDCKsIHYSpjltnm', 'Administrador Principal', 'admin@gomerasrl.online', 'activo')
ON DUPLICATE KEY UPDATE `username`=`username`;