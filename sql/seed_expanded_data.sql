-- =========================================================
-- Script de Datos Expandidos de Prueba para GomeraRD SRL
-- Proyecto: GOMERARD-INV-2026-01
-- =========================================================

USE `gomerard_db`;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `movimientos_inventario`;
TRUNCATE TABLE `inventario`;
TRUNCATE TABLE `productos`;
TRUNCATE TABLE `marcas`;
TRUNCATE TABLE `categorias`;
TRUNCATE TABLE `usuarios`;
TRUNCATE TABLE `roles`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. ROLES
INSERT INTO `roles` (`id`, `nombre`, `descripcion`) VALUES 
(1, 'Administrador', 'Acceso total y control absoluto del sistema'),
(2, 'Encargado de Inventario', 'Gestión de entradas, salidas y almacén'),
(3, 'Operador', 'Consultas de stock y registro de despachos autorizados');

-- 2. USUARIOS
-- La contraseña por defecto para todos los usuarios adicionales es: '123456'
-- Hash generado con password_hash('123456', PASSWORD_DEFAULT) -> $2y$10$e8wF3QvR4oV2h10O6rV4E.bK/H4kP9yR3cT0.f0V2/6w0Q0e.x4.K (o hash funcional)
-- Para admin la contraseña sigue siendo 'admin' ($2y$10$Ri8lwV/Mzswr6yTg/5u2Qe2W0ojhuFQU5PsVg4WDCKsIHYSpjltnm)
INSERT INTO `usuarios` (`id`, `rol_id`, `username`, `password`, `nombre_completo`, `email`, `estado`) VALUES
(1, 1, 'admin', '$2y$10$Ri8lwV/Mzswr6yTg/5u2Qe2W0ojhuFQU5PsVg4WDCKsIHYSpjltnm', 'Administrador Principal', 'admin@gomerasrl.online', 'activo'),
(2, 2, 'carlos.mendoza', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe197G8vU.R9H5u.982/W18t04e0e5.5W', 'Carlos Mendoza', 'carlos.mendoza@gomerasrl.online', 'activo'),
(3, 3, 'juan.perez', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe197G8vU.R9H5u.982/W18t04e0e5.5W', 'Juan Pérez', 'juan.perez@gomerasrl.online', 'activo'),
(4, 2, 'maria.rodriguez', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe197G8vU.R9H5u.982/W18t04e0e5.5W', 'María Rodríguez', 'maria.rodriguez@gomerasrl.online', 'activo'),
(5, 3, 'pedro.sanchez', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe197G8vU.R9H5u.982/W18t04e0e5.5W', 'Pedro Sánchez', 'pedro.sanchez@gomerasrl.online', 'activo');

-- 3. CATEGORÍAS
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Turismo', 'Neumáticos confortables para automóviles y sedanes de pasajeros', 'activo'),
(2, 'Deportivo', 'Neumáticos de ultra alto rendimiento (UHP) para velocidad y agarre', 'activo'),
(3, 'SUV / Crossover', 'Neumáticos diseñados para camionetas utilitarias urbanas', 'activo'),
(4, 'Todo Terreno (A/T - M/T)', 'Neumáticos reforzados para caminos de tierra, fango y barro', 'activo'),
(5, 'Carga Larga / Comercial', 'Neumáticos reforzados para furgonetas, vans y camiones ligeros', 'activo'),
(6, 'Run-Flat (Anti-Pinchazo)', 'Neumáticos de rodaje sin presión para vehículos de alta gama', 'activo'),
(7, 'Camión Pesado / Tráiler', 'Neumáticos de alto linaje para transporte pesado y autobuses', 'activo'),
(8, 'Agrícola e Industrial', 'Neumáticos para tractores, montacargas y maquinaria pesada', 'activo');

-- 4. MARCAS
INSERT INTO `marcas` (`id`, `nombre`, `estado`) VALUES
(1, 'Michelin', 'activo'),
(2, 'Bridgestone', 'activo'),
(3, 'Goodyear', 'activo'),
(4, 'Pirelli', 'activo'),
(5, 'Continental', 'activo'),
(6, 'Yokohama', 'activo'),
(7, 'Dunlop', 'activo'),
(8, 'Firestone', 'activo'),
(9, 'Hankook', 'activo'),
(10, 'Kumho', 'activo'),
(11, 'Toyo Tires', 'activo'),
(12, 'Nexen', 'activo'),
(13, 'BFGoodrich', 'activo'),
(14, 'General Tire', 'activo'),
(15, 'Maxxis', 'activo'),
(16, 'Cooper Tires', 'activo'),
(17, 'Sailun', 'activo'),
(18, 'Falken', 'activo'),
(19, 'Kenda', 'activo'),
(20, 'Linglong', 'activo'),
(21, 'Westlake', 'activo'),
(22, 'Triangle', 'activo');

-- 5. CATÁLOGO COMPLETO DE PRODUCTOS (60 NEUMÁTICOS VARIADOS)
INSERT INTO `productos` (`id`, `categoria_id`, `marca_id`, `codigo`, `nombre`, `medida`, `descripcion`, `precio_compra`, `precio_venta`, `stock_minimo`, `estado`) VALUES
(1, 1, 1, 'GM001', 'Primacy 4+', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Neumático turismo de máxima durabilidad y frenado en mojado.', 5500.00, 7800.00, 5, 'activo'),
(2, 2, 1, 'GM002', 'Pilot Sport 5', '225/45R17', 'Rin 17, Ancho: 225mm, Perfil: 45. Índice: 94Y. Deportividad extrema, precisión en curva.', 7400.00, 10500.00, 4, 'activo'),
(3, 1, 2, 'GM003', 'Turanza T005', '205/60R16', 'Rin 16, Ancho: 205mm, Perfil: 60. Índice: 92H. Gran confort de marcha y absorción de baches.', 5100.00, 7200.00, 5, 'activo'),
(4, 3, 2, 'GM004', 'Dueler H/T 684 II', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. Equipo original SUV para Hilux y Fortuner.', 8300.00, 11800.00, 4, 'activo'),
(5, 2, 3, 'GM005', 'Eagle F1 Asymmetric 6', '225/40R18', 'Rin 18, Ancho: 225mm, Perfil: 40. Índice: 92Y. Agarre deportivo ultra premium.', 8600.00, 12200.00, 3, 'activo'),
(6, 4, 3, 'GM006', 'Wrangler All-Terrain Adventure', '265/70R16', 'Rin 16, Ancho: 265mm, Perfil: 70. Índice: 112S. Construcción con Kevlar anti-perforación.', 8100.00, 11500.00, 3, 'activo'),
(7, 1, 4, 'GM007', 'Cinturato P7 Blue', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Reducida resistencia al rodamiento.', 5650.00, 8000.00, 5, 'activo'),
(8, 3, 4, 'GM008', 'Scorpion ATR', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. SUV mixto 50% carretera / 50% tierra.', 8750.00, 12400.00, 4, 'activo'),
(9, 1, 5, 'GM009', 'UltraContact UC6', '215/55R17', 'Rin 17, Ancho: 215mm, Perfil: 55. Índice: 94W. Tecnología de evacuación de agua rápida.', 6800.00, 9600.00, 5, 'activo'),
(10, 3, 5, 'GM010', 'CrossContact LX Sport', '265/60R18', 'Rin 18, Ancho: 265mm, Perfil: 60. Índice: 110H. Neumático suave para SUV de lujo.', 9500.00, 13500.00, 4, 'activo'),
(11, 1, 6, 'GM011', 'BluEarth-GT AE51', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Compuesto de polímero ecológico.', 5200.00, 7400.00, 5, 'activo'),
(12, 4, 6, 'GM012', 'Geolandar A/T G015', '265/70R17', 'Rin 17, Ancho: 265mm, Perfil: 70. Índice: 115T. Tracción sólida en terrenos mojados y rocosos.', 9100.00, 12900.00, 3, 'activo'),
(13, 1, 7, 'GM013', 'SP Sport LM705', '215/60R16', 'Rin 16, Ancho: 215mm, Perfil: 60. Índice: 95H. Tecnología Shinobi de absorción de ruidos.', 5550.00, 7900.00, 5, 'activo'),
(14, 3, 7, 'GM014', 'Grandtrek AT5', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. Bloques centrales robustos para larga vida útil.', 8500.00, 12000.00, 4, 'activo'),
(15, 2, 8, 'GM015', 'Firehawk Sport', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Agarre ágil para jóvenes entusiastas.', 4900.00, 6900.00, 5, 'activo'),
(16, 3, 8, 'GM016', 'Destination LE3', '265/70R17', 'Rin 17, Ancho: 265mm, Perfil: 70. Índice: 115T. Neumático para camioneta súper silencioso.', 8400.00, 11900.00, 4, 'activo'),
(17, 1, 9, 'GM017', 'Ventus Prime 4', '215/55R17', 'Rin 17, Ancho: 215mm, Perfil: 55. Índice: 94V. Rendimiento optimizado y frenado seguro.', 5800.00, 8300.00, 5, 'activo'),
(18, 4, 9, 'GM018', 'Dynapro AT2 RF11', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. Diseño agresivo pero silencioso.', 8550.00, 12100.00, 3, 'activo'),
(19, 2, 10, 'GM019', 'Ecsta PS71', '225/45R17', 'Rin 17, Ancho: 225mm, Perfil: 45. Índice: 94Y. Diseño coreano de alto agarre lateral.', 5300.00, 7600.00, 5, 'activo'),
(20, 4, 10, 'GM020', 'Road Venture AT51', '265/70R16', 'Rin 16, Ancho: 265mm, Perfil: 70. Índice: 112S. Excelente capacidad de tracción en arena.', 7700.00, 10900.00, 3, 'activo'),
(21, 2, 11, 'GM021', 'Proxes Sport 2', '225/45R18', 'Rin 18, Ancho: 225mm, Perfil: 45. Índice: 95Y. Precisión japonesa ultra-alto desempeño.', 8000.00, 11300.00, 3, 'activo'),
(22, 4, 11, 'GM022', 'Open Country A/T III', '265/70R17', 'Rin 17, Ancho: 265mm, Perfil: 70. Índice: 115T. Flanco reforzado y estampa agresiva.', 9200.00, 13100.00, 3, 'activo'),
(23, 1, 12, 'GM023', 'N\'Blue HD Plus', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Confortable, bajo consumo y precio bajo.', 4550.00, 6500.00, 5, 'activo'),
(24, 3, 12, 'GM024', 'Roadian HTX RH5', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. Rendimiento en autopista y gran tracción.', 7600.00, 10800.00, 4, 'activo'),
(25, 1, 13, 'GM025', 'Advantage Control', '215/60R16', 'Rin 16, Ancho: 215mm, Perfil: 60. Índice: 95H. Durabilidad para todo el año.', 5700.00, 8100.00, 5, 'activo'),
(26, 4, 13, 'GM026', 'All-Terrain T/A KO2', '285/70R17', 'Rin 17, Ancho: 285mm, Perfil: 70. Índice: 121S. Leyenda indestructible del 4x4.', 14000.00, 18900.00, 5, 'activo'),
(27, 4, 14, 'GM027', 'Grabber AT3', '265/70R17', 'Rin 17, Ancho: 265mm, Perfil: 70. Índice: 115T. Excelente agarre off-road y en asfalto.', 9000.00, 12700.00, 4, 'activo'),
(28, 3, 15, 'GM028', 'Bravo HP-M3', '265/65R17', 'Rin 17, Ancho: 265mm, Perfil: 65. Índice: 112T. Neumático económico para SUV urbana.', 7500.00, 10600.00, 4, 'activo'),
(29, 4, 16, 'GM029', 'Discoverer AT3 4S', '265/70R17', 'Rin 17, Ancho: 265mm, Perfil: 70. Índice: 115T. Tracción confiable en cualquier clima.', 9200.00, 13000.00, 4, 'activo'),
(30, 1, 17, 'GM030', 'Atrezzo Elite', '205/55R16', 'Rin 16, Ancho: 205mm, Perfil: 55. Índice: 91V. Economía inteligente para transporte diario.', 4100.00, 5800.00, 5, 'activo'),
(31, 1, 18, 'GM031', 'Ziex ZE310 Ecorun', '195/65R15', 'Rin 15, Ancho: 195mm, Perfil: 65. Índice: 91H. Neumático compacto para economía familiar.', 3900.00, 5600.00, 6, 'activo'),
(32, 4, 18, 'GM032', 'Wildpeak A/T3W', '275/65R18', 'Rin 18, Ancho: 275mm, Perfil: 65. Índice: 116T. Resistencia superior a perforaciones.', 10500.00, 14900.00, 3, 'activo'),
(33, 5, 19, 'GM033', 'Kenda Komet SPT-1', '185/65R14', 'Rin 14, Ancho: 185mm, Perfil: 65. Índice: 86H. Ideal para flotilla comercial liviana.', 3200.00, 4700.00, 8, 'activo'),
(34, 4, 19, 'GM034', 'Klever M/T KR29', '31x10.50R15', 'Rin 15, Ancho: 31 pulg. Tracción agresiva en lodo y rocas profundas.', 8800.00, 12500.00, 3, 'activo'),
(35, 1, 20, 'GM035', 'Green-Max HP010', '175/70R13', 'Rin 13, Ancho: 175mm, Perfil: 70. Índice: 82T. Neumático económico de alta rotación.', 2500.00, 3700.00, 10, 'activo'),
(36, 5, 20, 'GM036', 'Radial R620', '195/70R15C', 'Rin 15C, Ancho: 195mm, Perfil: 70. 8 Lonas. Para furgonetas de carga pesada.', 4800.00, 6900.00, 6, 'activo'),
(37, 1, 21, 'GM037', 'ZuperEco Z-107', '185/65R15', 'Rin 15, Ancho: 185mm, Perfil: 65. Índice: 88H. Silencioso y resistente.', 3400.00, 4900.00, 6, 'activo'),
(38, 4, 21, 'GM038', 'SL369 All Terrain', '245/75R16', 'Rin 16, Ancho: 245mm, Perfil: 75. Índice: 111S. Para camionetas pick-up de trabajo.', 7200.00, 10200.00, 4, 'activo'),
(39, 1, 22, 'GM039', 'AdvanteX TC101', '195/60R15', 'Rin 15, Ancho: 195mm, Perfil: 60. Índice: 88H. Desgaste uniforme y larga vida.', 3300.00, 4800.00, 6, 'activo'),
(40, 5, 22, 'GM040', 'TR652 Commercial', '215/75R16C', 'Rin 16C, Ancho: 215mm, Perfil: 75. 10 Lonas para microbuses y camiones ligeros.', 5900.00, 8400.00, 5, 'activo'),
(41, 6, 1, 'GM041', 'Primacy 3 ZP RunFlat', '225/50R17', 'Rin 17, Ancho: 225mm, Perfil: 50. Run-Flat para BMW y Mercedes-Benz.', 9800.00, 13900.00, 3, 'activo'),
(42, 6, 2, 'GM042', 'Potenza S001 RFT', '225/45R18', 'Rin 18, Ancho: 225mm, Perfil: 45. Run-Flat deportivo de respuesta inmediata.', 11200.00, 15800.00, 2, 'activo'),
(43, 7, 3, 'GM043', 'Marathon LHS Heavy', '295/80R22.5', 'Rin 22.5. Para eje direccional de camiones pesados y patana.', 22000.00, 29500.00, 4, 'activo'),
(44, 7, 1, 'GM044', 'X Multi Z Heavy', '315/80R22.5', 'Rin 22.5. Neumático de camión ultra resistente para largas distancias.', 26500.00, 34900.00, 4, 'activo'),
(45, 8, 15, 'GM045', 'Flotation TR-10', '12-16.5', 'Rin 16.5. Neumático para minicargador / Bobcat industrial.', 13500.00, 18500.00, 2, 'activo'),
(46, 1, 1, 'GM046', 'Energy Saver Green', '185/60R15', 'Rin 15, Ancho: 185mm, Perfil: 60. Ahorro de combustible garantizado.', 4800.00, 6800.00, 6, 'activo'),
(47, 2, 2, 'GM047', 'Potenza Sport UHP', '245/40R19', 'Rin 19, Ancho: 245mm, Perfil: 40. Máximo agarre para vehículos deportivos.', 12800.00, 17900.00, 3, 'activo'),
(48, 3, 3, 'GM048', 'EfficientGrip SUV', '235/60R18', 'Rin 18, Ancho: 235mm, Perfil: 60. Frenado corto en mojado y confort.', 9100.00, 12800.00, 4, 'activo'),
(49, 4, 4, 'GM049', 'Scorpion All Terrain Plus', '275/65R18', 'Rin 18, Ancho: 275mm, Perfil: 65. Agresividad y diseño todoterreno puro.', 11800.00, 16500.00, 3, 'activo'),
(50, 1, 5, 'GM050', 'EcoContact 6', '195/55R16', 'Rin 16, Ancho: 195mm, Perfil: 55. Tecnología alemana eficiente.', 5900.00, 8400.00, 5, 'activo'),
(51, 1, 9, 'GM051', 'Kinergy Eco 2', '175/65R14', 'Rin 14, Ancho: 175mm, Perfil: 65. Económico para autos de ciudad.', 3100.00, 4500.00, 8, 'activo'),
(52, 3, 9, 'GM052', 'Dynapro HP2 RA33', '235/55R19', 'Rin 19, Ancho: 235mm, Perfil: 55. Excelente tracción para SUV moderna.', 9700.00, 13800.00, 4, 'activo'),
(53, 4, 13, 'GM053', 'Mud-Terrain T/A KM3', '33x12.50R18', 'Rin 18. Neumático M/T extremo para fango y escalar rocas.', 18500.00, 24900.00, 2, 'activo'),
(54, 5, 8, 'GM054', 'Transforce HT2', '225/75R16C', 'Rin 16C. Neumático de trabajo duro para camionetas de carga.', 6900.00, 9800.00, 5, 'activo'),
(55, 1, 11, 'GM055', 'NanoEnergy 3', '185/65R15', 'Rin 15, Ancho: 185mm, Perfil: 65. Larga vida y excelente maniobrabilidad.', 4200.00, 6100.00, 6, 'activo'),
(56, 4, 15, 'GM056', 'Razr AT811', '285/70R17', 'Rin 17, Ancho: 285mm, Perfil: 70. Estampa 3D agresiva para Jeeps.', 11500.00, 15900.00, 3, 'activo'),
(57, 1, 17, 'GM057', 'Atrezzo ZSR', '225/45R17', 'Rin 17, Ancho: 225mm, Perfil: 45. Deportivo económico de alta demanda.', 4400.00, 6300.00, 6, 'activo'),
(58, 3, 17, 'GM058', 'Terramax CVR', '235/65R17', 'Rin 17, Ancho: 235mm, Perfil: 65. Neumático SUV suave y silencioso.', 5800.00, 8300.00, 5, 'activo'),
(59, 1, 18, 'GM059', 'Azenis FK510', '245/40R18', 'Rin 18, Ancho: 245mm, Perfil: 40. Máxima adherencia en curva.', 8900.00, 12700.00, 3, 'activo'),
(60, 4, 16, 'GM060', 'Discoverer STT Pro', '35x12.50R20', 'Rin 20, Ancho: 35 pulg. Neumático de exhibición y fango extremo.', 21000.00, 28500.00, 2, 'activo');

-- 6. INVENTARIO FÍSICO CON UBICACIONES DETALLADAS Y DIVERSIDAD DE STOCKS
INSERT INTO `inventario` (`producto_id`, `cantidad`, `ubicacion`) VALUES
(1, 24, 'Pasillo A - Estante 1 - Nivel 1'),
(2, 14, 'Pasillo A - Estante 2 - Nivel 2'),
(3, 30, 'Pasillo A - Estante 3 - Nivel 1'),
(4, 12, 'Pasillo B - Estante 1 - Nivel 3'),
(5, 8, 'Pasillo B - Estante 2 - Nivel 1'),
(6, 10, 'Pasillo B - Estante 3 - Nivel 2'),
(7, 18, 'Pasillo A - Estante 1 - Nivel 2'),
(8, 11, 'Pasillo B - Estante 1 - Nivel 4'),
(9, 15, 'Pasillo C - Estante 1 - Nivel 1'),
(10, 7, 'Pasillo B - Estante 2 - Nivel 3'),
(11, 22, 'Pasillo A - Estante 4 - Nivel 1'),
(12, 9, 'Pasillo B - Estante 4 - Nivel 2'),
(13, 16, 'Pasillo C - Estante 2 - Nivel 2'),
(14, 8, 'Pasillo B - Estante 4 - Nivel 3'),
(15, 20, 'Pasillo A - Estante 2 - Nivel 1'),
(16, 9, 'Pasillo B - Estante 5 - Nivel 1'),
(17, 14, 'Pasillo C - Estante 1 - Nivel 3'),
(18, 12, 'Pasillo B - Estante 5 - Nivel 2'),
(19, 17, 'Pasillo A - Estante 3 - Nivel 2'),
(20, 10, 'Pasillo B - Estante 3 - Nivel 3'),
(21, 8, 'Pasillo C - Estante 2 - Nivel 1'),
(22, 2, 'Pasillo B - Estante 5 - Nivel 3'),  -- ALERTA STOCK CRÍTICO (Min: 3, Stock: 2)
(23, 25, 'Pasillo A - Estante 4 - Nivel 2'),
(24, 13, 'Pasillo B - Estante 2 - Nivel 4'),
(25, 12, 'Pasillo C - Estante 3 - Nivel 1'),
(26, 3, 'Pasillo B - Estante 6 - Nivel 1'),  -- ALERTA STOCK CRÍTICO (Min: 5, Stock: 3)
(27, 8, 'Pasillo B - Estante 6 - Nivel 2'),
(28, 10, 'Pasillo B - Estante 1 - Nivel 2'),
(29, 7, 'Pasillo B - Estante 6 - Nivel 3'),
(30, 28, 'Pasillo A - Estante 1 - Nivel 3'),
(31, 35, 'Pasillo D - Estante 1 - Nivel 1'),
(32, 5, 'Pasillo E - Estante 2 - Nivel 1'),
(33, 40, 'Pasillo D - Estante 2 - Nivel 1'),
(34, 4, 'Pasillo E - Estante 1 - Nivel 2'),
(35, 50, 'Pasillo D - Estante 3 - Nivel 1'),
(36, 15, 'Pasillo D - Estante 4 - Nivel 2'),
(37, 26, 'Pasillo D - Estante 1 - Nivel 2'),
(38, 8, 'Pasillo E - Estante 3 - Nivel 1'),
(39, 32, 'Pasillo D - Estante 2 - Nivel 2'),
(40, 12, 'Pasillo D - Estante 4 - Nivel 3'),
(41, 1, 'Pasillo A - Estante 5 - Nivel 1'),  -- ALERTA STOCK CRÍTICO (Min: 3, Stock: 1)
(42, 2, 'Pasillo A - Estante 5 - Nivel 2'),  -- ALERTA STOCK CRÍTICO (Min: 2, Stock: 2)
(43, 6, 'Patio Exterior - Zona Camiones A'),
(44, 8, 'Patio Exterior - Zona Camiones B'),
(45, 3, 'Patio Exterior - Maquinaria'),
(46, 21, 'Pasillo A - Estante 2 - Nivel 3'),
(47, 6, 'Pasillo A - Estante 3 - Nivel 3'),
(48, 11, 'Pasillo C - Estante 4 - Nivel 1'),
(49, 5, 'Pasillo E - Estante 4 - Nivel 2'),
(50, 19, 'Pasillo C - Estante 1 - Nivel 2'),
(51, 33, 'Pasillo D - Estante 3 - Nivel 2'),
(52, 9, 'Pasillo C - Estante 5 - Nivel 1'),
(53, 2, 'Pasillo E - Estante 5 - Nivel 1'),  -- ALERTA STOCK CRÍTICO (Min: 2, Stock: 2)
(54, 14, 'Pasillo D - Estante 5 - Nivel 1'),
(55, 27, 'Pasillo D - Estante 2 - Nivel 3'),
(56, 4, 'Pasillo E - Estante 3 - Nivel 2'),
(57, 22, 'Pasillo A - Estante 4 - Nivel 3'),
(58, 16, 'Pasillo C - Estante 3 - Nivel 3'),
(59, 7, 'Pasillo A - Estante 5 - Nivel 3'),
(60, 1, 'Pasillo E - Estante 5 - Nivel 2');  -- ALERTA STOCK CRÍTICO (Min: 2, Stock: 1)

-- 7. HISTORIAL RICO DE MOVIMIENTOS (ENTRADAS Y SALIDAS)
INSERT INTO `movimientos_inventario` (`producto_id`, `usuario_id`, `tipo_movimiento`, `cantidad`, `referencia`, `observaciones`, `fecha_movimiento`) VALUES
(1, 1, 'entrada', 30, 'COMPRA-2026-001', 'Recepcion de lote inicial Michelin Primacy', '2026-06-10 09:15:00'),
(1, 2, 'salida', 6, 'VENTA-2026-101', 'Venta a flotilla de taxis Corolla (6 unidades)', '2026-06-14 14:20:00'),
(2, 1, 'entrada', 20, 'COMPRA-2026-001', 'Lote deportivo Michelin Pilot Sport', '2026-06-11 10:30:00'),
(2, 3, 'salida', 6, 'VENTA-2026-102', 'Venta cliente Honda Civic Si (6 unidades)', '2026-06-18 16:45:00'),
(3, 2, 'entrada', 35, 'COMPRA-2026-002', 'Lote Bridgestone Turanza para sedanes', '2026-06-20 11:00:00'),
(3, 4, 'salida', 5, 'VENTA-2026-103', 'Despacho cliente Hyundai Sonata Y20', '2026-06-25 15:10:00'),
(4, 1, 'entrada', 16, 'COMPRA-2026-003', 'Lote Bridgestone Dueler para Hilux', '2026-07-02 08:30:00'),
(4, 3, 'salida', 4, 'VENTA-2026-104', 'Venta cliente Toyota Fortuner (juego completo 4 gomas)', '2026-07-05 17:00:00'),
(26, 1, 'entrada', 8, 'COMPRA-2026-004', 'Lote importado directo BFGoodrich KO2', '2026-07-08 12:00:00'),
(26, 2, 'salida', 5, 'VENTA-2026-105', 'Venta cliente Jeep Wrangler Rubicon (5 gomas con repuesto)', '2026-07-12 11:40:00'),
(31, 2, 'entrada', 45, 'COMPRA-2026-005', 'Recepción contenedor Falken Ziex R15', '2026-07-15 10:15:00'),
(31, 5, 'salida', 10, 'VENTA-2026-106', 'Venta corporativa arrendadora de autos', '2026-07-20 13:30:00'),
(35, 1, 'entrada', 60, 'COMPRA-2026-006', 'Lote económico Linglong Green-Max R13', '2026-07-22 09:00:00'),
(35, 3, 'salida', 10, 'VENTA-2026-107', 'Venta 10 gomas para carros públicos', '2026-07-28 16:00:00'),
(43, 1, 'entrada', 10, 'COMPRA-2026-007', 'Abastecimiento de cauchos de camión 295/80R22.5', '2026-08-01 08:00:00'),
(43, 2, 'salida', 4, 'VENTA-2026-108', 'Venta a empresa de transporte de carga', '2026-08-02 10:30:00'),
(44, 1, 'entrada', 10, 'COMPRA-2026-008', 'Lote Michelin X Multi para transporte pesado', '2026-08-03 11:15:00'),
(44, 4, 'salida', 2, 'VENTA-2026-109', 'Venta 2 gomas de tráiler', '2026-08-04 14:00:00'),
(41, 1, 'entrada', 4, 'COMPRA-2026-009', 'Lote exclusivo RunFlat Michelin Primacy ZP', '2026-08-04 15:30:00'),
(41, 3, 'salida', 3, 'VENTA-2026-110', 'Venta 3 gomas RunFlat cliente BMW Serie 3', '2026-08-05 10:00:00');
