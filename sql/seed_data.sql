USE `gomerard_db`;

-- Insertar Categorias
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Pasajero / Turismo', 'Neumaticos para automoviles convencionales y sedanes', 'activo'),
(2, 'Camioneta / SUV', 'Neumaticos para vehiculos utilitarios deportivos y pick-ups', 'activo'),
(3, 'Carga / Comercial', 'Neumaticos reforzados para camiones ligeros y vehiculos de carga', 'activo'),
(4, 'Alto Rendimiento', 'Neumaticos deportivos con maximo agarre en curvas', 'activo')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`), `descripcion` = VALUES(`descripcion`);

-- Insertar Marcas
INSERT INTO `marcas` (`id`, `nombre`, `estado`) VALUES
(1, 'Michelin', 'activo'),
(2, 'Bridgestone', 'activo'),
(3, 'Goodyear', 'activo'),
(4, 'Pirelli', 'activo'),
(5, 'Continental', 'activo'),
(6, 'Hankook', 'activo'),
(7, 'Kumho', 'activo')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`);

-- Insertar Productos (Modelos de Neumaticos Reales)
INSERT INTO `productos` (`id`, `categoria_id`, `marca_id`, `codigo`, `nombre`, `medida`, `descripcion`, `precio_compra`, `precio_venta`, `stock_minimo`, `imagen`, `estado`) VALUES
(1, 1, 1, 'MICH-205-55-16', 'Michelin Primacy 4', '205/55R16', 'Neumatico de excelente durabilidad y frenado en mojado', 4500.00, 6200.00, 5, NULL, 'activo'),
(2, 1, 2, 'BRID-185-65-15', 'Bridgestone Ecopia EP150', '185/65R15', 'Diseno ecologico con baja resistencia al rodamiento y ahorro de combustible', 3800.00, 5100.00, 5, NULL, 'activo'),
(3, 2, 3, 'GOODY-265-65-17', 'Goodyear Wrangler Fortitude HT', '265/65R17', 'Excelente neumatico para SUV y camioneta con traccion todo terreno suave', 6800.00, 8900.00, 4, NULL, 'activo'),
(4, 2, 4, 'PIRE-215-65-16', 'Pirelli Scorpion ATR', '215/65R16', 'Neumatico mixto 50% asfalto y 50% tierra, excelente traccion todoterreno', 5400.00, 7300.00, 6, NULL, 'activo'),
(5, 4, 1, 'MICH-225-45-17', 'Michelin Pilot Sport 4', '225/45R17', 'Neumatico deportivo de ultra alto rendimiento, agarre excepcional', 7200.00, 9800.00, 5, NULL, 'activo'),
(6, 3, 5, 'CONT-195-75-16', 'Continental Vanco 2', '195/75R16C', 'Neumatico reforzado de carga para furgones y camiones ligeros', 5800.00, 7800.00, 3, NULL, 'activo')
ON DUPLICATE KEY UPDATE `codigo` = VALUES(`codigo`), `nombre` = VALUES(`nombre`), `medida` = VALUES(`medida`);

-- Insertar Inventario (Cantidad de Stock actual)
INSERT INTO `inventario` (`id`, `producto_id`, `cantidad`, `ubicacion`) VALUES
(1, 1, 15, 'Pasillo A - Estante 2'),
(2, 2, 22, 'Pasillo A - Estante 4'),
(3, 3, 3, 'Pasillo B - Estante 1'), -- CRITICO: Stock minimo 4, cantidad 3. Disparara alerta roja!
(4, 4, 18, 'Pasillo B - Estante 3'),
(5, 5, 2, 'Pasillo C - Estante 1'),  -- CRITICO: Stock minimo 5, cantidad 2. Disparara alerta roja!
(6, 6, 12, 'Pasillo C - Estante 3')
ON DUPLICATE KEY UPDATE `cantidad` = VALUES(`cantidad`), `ubicacion` = VALUES(`ubicacion`);

-- Insertar Historial de Movimientos de Prueba (Entradas y Salidas del mes actual)
INSERT INTO `movimientos_inventario` (`id`, `producto_id`, `usuario_id`, `tipo_movimiento`, `cantidad`, `referencia`, `observaciones`) VALUES
(1, 1, 1, 'entrada', 20, 'FAC-COMP-101', 'Compra inicial de inventario para Michelin Primacy'),
(2, 1, 1, 'salida', 5, 'VENT-10023', 'Venta a cliente de Toyota Corolla'),
(3, 2, 1, 'entrada', 25, 'FAC-COMP-101', 'Compra inicial de inventario Bridgestone Ecopia'),
(4, 2, 1, 'salida', 3, 'VENT-10024', 'Venta a cliente de Honda Civic'),
(5, 3, 1, 'entrada', 5, 'FAC-COMP-102', 'Compra de stock Goodyear Wrangler'),
(6, 3, 1, 'salida', 2, 'VENT-10025', 'Venta a cliente de Mitsubishi Montero'),
(7, 5, 1, 'entrada', 4, 'FAC-COMP-102', 'Compra inicial Michelin Pilot Sport'),
(8, 5, 1, 'salida', 2, 'VENT-10026', 'Venta a cliente de Honda Accord'),
(9, 6, 1, 'entrada', 12, 'FAC-COMP-103', 'Compra de stock Continental Vanco')
ON DUPLICATE KEY UPDATE `cantidad` = VALUES(`cantidad`), `tipo_movimiento` = VALUES(`tipo_movimiento`);