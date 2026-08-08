<?php
/**
 * Script para generar 300+ productos nuevos con stock inicial de 50
 * Crear tablas de Facturas y generar facturas con salidas en diferentes fechas.
 */

require_once 'config/config.php';
require_once 'config/database.php';

$db = Database::getInstance();

echo "1. Creando tablas de Facturas...\n";

$db->exec("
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$db->exec("
CREATE TABLE IF NOT EXISTS `factura_detalles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `factura_id` INT NOT NULL,
    `producto_id` INT NOT NULL,
    `cantidad` INT NOT NULL,
    `precio_unitario` DECIMAL(10,2) NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`factura_id`) REFERENCES `facturas`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`producto_id`) REFERENCES `productos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

echo "2. Generando 300 productos nuevos con stock de 50 cada uno...\n";

// Listas de datos realistas para variedad
$modelos = [
    'Turismo' => ['Energy XM2+', 'EcoControl HP', 'Duravis R660', 'Reliner Touring', 'Enasave EC300', 'Street Response', 'Kinergy GT', 'Solus TA31', 'NanoEnergy 3+', 'N\'Priz AH8'],
    'Deportivo' => ['SportContact 7', 'Pilot Super Sport', 'Potenza RE050A', 'P Zero Corsa', 'Advan Neova AD08R', 'Formoza AZ01', 'Proxes R888R', 'N\'Fera SUR4G', 'Ventus R-S4'],
    'SUV / Crossover' => ['Dynapro HP2', 'Wrangler HP All Weather', 'Discoverer HT Plus', 'Latitude Tour HP', 'Dueler H/P Sport', 'Scorpion Verde', 'CrossContact ATR', 'Geolandar CV G058'],
    'Todo Terreno (A/T - M/T)' => ['Baja Boss A/T', 'Wrangler Duratrac', 'Grabber X3', 'Geolandar M/T G003', 'Dynapro MT2', 'Road Venture MT51', 'Open Country M/T', 'Mud Claw Extreme'],
    'Carga Larga / Comercial' => ['Agilis 3', 'Duravis R630', 'Cargo G26', 'Carrier Trans', 'VanContact 200', 'Vantra LT RA18', 'Kapsen HS268', 'Transway 2'],
    'Run-Flat (Anti-Pinchazo)' => ['Cinturato P7 RFT', 'DriveGuard RunFlat', 'Primacy HP ZP', 'ContiSportContact 5 SSR', 'EAGLE F1 Asymmetric3 ROF', 'Sport Maxx RT RFT'],
    'Camión Pesado / Tráiler' => ['KMAX S Heavy', 'Armor Steel KSM', 'HSR2 Heavy Truck', 'R192 Bus & Trailer', 'M729 EVO Truck', 'X Multiway 3D', 'FH:01 Prometeon'],
    'Agrícola e Industrial' => ['FarmALL Radial', 'Super All Traction', 'Agri Star II', 'Tractor King Heavy', 'LoadMaster Industrial', 'Skid Steer Heavy Extra']
];

$medidas = [
    1 => ['175/70R13', '185/65R14', '195/65R15', '205/55R16', '215/60R16', '205/60R16', '185/60R15', '195/60R15'],
    2 => ['225/45R17', '225/40R18', '245/40R18', '245/45R19', '275/40R20', '255/35R19', '235/40R18'],
    3 => ['235/65R17', '265/65R17', '235/60R18', '265/60R18', '235/55R19', '255/50R20', '225/65R17'],
    4 => ['265/70R16', '265/70R17', '285/70R17', '275/65R18', '31x10.50R15', '33x12.50R18', '35x12.50R20'],
    5 => ['195/70R15C', '205/75R16C', '215/75R16C', '225/75R16C', '185/75R16C'],
    6 => ['225/50R17', '225/45R18', '245/45R18', '245/40R19', '275/35R19'],
    7 => ['295/80R22.5', '315/80R22.5', '11R22.5', '12R22.5', '385/65R22.5'],
    8 => ['12-16.5', '10-16.5', '18.4-30', '16.9-28', '14.9-24']
];

$descripciones = [
    'Excelente adherencia y diseño simétrico optimizado.',
    'Bajo nivel de ruido, máxima comodidad en carretera.',
    'Compuesto de sílice avanzado para economía de combustible.',
    'Estructura reforzada contra impactos y baches.',
    'Canales circunferenciales anchos para evitar aquaplaning.',
    'Construcción de alta densidad para máxima vida útil.',
    'Rendimiento superior en frenado de emergencia.',
    'Diseño agresivo de hombros para tracción multidireccional.'
];

$pasillos = ['Pasillo A', 'Pasillo B', 'Pasillo C', 'Pasillo D', 'Pasillo E', 'Pasillo F', 'Pasillo G', 'Pasillo H', 'Patio Exterior'];

$categoriaNombres = [
    1 => 'Turismo',
    2 => 'Deportivo',
    3 => 'SUV / Crossover',
    4 => 'Todo Terreno (A/T - M/T)',
    5 => 'Carga Larga / Comercial',
    6 => 'Run-Flat (Anti-Pinchazo)',
    7 => 'Camión Pesado / Tráiler',
    8 => 'Agrícola e Industrial'
];

$stmtProd = $db->prepare("INSERT INTO productos (categoria_id, marca_id, codigo, nombre, medida, descripcion, precio_compra, precio_venta, stock_minimo, estado) VALUES (:cat, :marca, :codigo, :nombre, :medida, :desc, :p_compra, :p_venta, :stock_min, 'activo')");
$stmtInv = $db->prepare("INSERT INTO inventario (producto_id, cantidad, ubicacion) VALUES (:prod_id, 50, :ubicacion)");

$totalInsertados = 0;
$startCode = 61;

for ($i = 0; $i < 305; $i++) {
    $codeNum = $startCode + $i;
    $codigo = 'GM' . str_pad($codeNum, 3, '0', STR_PAD_LEFT);
    
    $catId = rand(1, 8);
    $marcaId = rand(1, 22);
    
    $catName = $categoriaNombres[$catId];
    $modelosCat = $modelos[$catName];
    $nombreBase = $modelosCat[array_rand($modelosCat)];
    $nombre = $nombreBase . ' ' . rand(100, 999);
    
    $medidasCat = $medidas[$catId];
    $medida = $medidasCat[array_rand($medidasCat)];
    
    $desc = $descripciones[array_rand($descripciones)] . " Especificación $medida.";
    
    // Precios
    if ($catId == 7 || $catId == 8) { // Camiones / Agrícola
        $pCompra = rand(12000, 25000);
        $pVenta = round($pCompra * rand(130, 145) / 100, -2);
    } elseif ($catId == 6 || $catId == 2) { // Runflat / Deportivo
        $pCompra = rand(7000, 14000);
        $pVenta = round($pCompra * rand(132, 145) / 100, -2);
    } else { // Normales
        $pCompra = rand(3000, 8500);
        $pVenta = round($pCompra * rand(135, 148) / 100, -2);
    }
    
    $stockMin = rand(3, 8);
    
    try {
        $stmtProd->execute([
            ':cat' => $catId,
            ':marca' => $marcaId,
            ':codigo' => $codigo,
            ':nombre' => $nombre,
            ':medida' => $medida,
            ':desc' => $desc,
            ':p_compra' => $pCompra,
            ':p_venta' => $pVenta,
            ':stock_min' => $stockMin
        ]);
        
        $prodId = $db->lastInsertId();
        
        $ubicacion = $pasillos[array_rand($pasillos)] . " - Estante " . rand(1, 8) . " - Nivel " . rand(1, 4);
        $stmtInv->execute([
            ':prod_id' => $prodId,
            ':ubicacion' => $ubicacion
        ]);
        
        $totalInsertados++;
    } catch (Exception $e) {
        // En caso de duplicados pasar al siguiente
    }
}

echo "Insertados exitosamente $totalInsertados nuevos artículos con stock inicial de 50 en el inventario.\n";

echo "3. Generando Sistema de Facturas y Salidas en diferentes fechas...\n";

// Nombres de clientes dominicanos y empresas para facturación realista
$clientes = [
    ['nombre' => 'Transportes Cibao SRL', 'rnc' => '1-30-44982-1'],
    ['nombre' => 'Auto Repuestos El Maestro', 'rnc' => '1-01-88392-4'],
    ['nombre' => 'Constructora Santo Domingo SRL', 'rnc' => '1-31-90212-3'],
    ['nombre' => 'Renta Car del Este', 'rnc' => '1-24-77123-9'],
    ['nombre' => 'Juan Alberto Gomez', 'rnc' => '001-1492039-4'],
    ['nombre' => 'Carlos Eduardo Martinez', 'rnc' => '001-0948271-8'],
    ['nombre' => 'Flotilla de Taxis Capital SRL', 'rnc' => '1-32-11928-5'],
    ['nombre' => 'Ing. Rafael Fernandez', 'rnc' => '031-0029381-2'],
    ['nombre' => 'Servicios de Carga Express', 'rnc' => '1-30-99481-7'],
    ['nombre' => 'Sindicato de Choferes de Transporte', 'rnc' => '1-02-33491-0'],
    ['nombre' => 'Inversiones Rodriguez & Asoc.', 'rnc' => '1-31-22941-6'],
    ['nombre' => 'Supermercado Central SRL', 'rnc' => '1-01-55928-2']
];

$metodosPago = ['efectivo', 'tarjeta', 'transferencia', 'credito'];

// Generar 35 facturas con sus salidas en fechas distribuidas desde Enero 2025 hasta Agosto 2026
$fechaInicio = strtotime('2025-01-10');
$fechaFin = strtotime('2026-08-04');

$stmtFactura = $db->prepare("INSERT INTO facturas (numero_factura, ncf, cliente_nombre, cliente_rnc_cedula, usuario_id, movimiento_id, metodo_pago, subtotal, itbis, total, estado, observaciones, created_at) VALUES (:num, :ncf, :cliente, :rnc, :user_id, :mov_id, :pago, :subtotal, :itbis, :total, 'emitida', :obs, :fecha)");
$stmtDetalle = $db->prepare("INSERT INTO factura_detalles (factura_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (:fac_id, :prod_id, :cant, :precio, :sub)");
$stmtMov = $db->prepare("INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo_movimiento, cantidad, referencia, observaciones, fecha_movimiento) VALUES (:prod_id, :user_id, 'salida', :cant, :ref, :obs, :fecha)");
$stmtUpdateStock = $db->prepare("UPDATE inventario SET cantidad = cantidad - :cant WHERE producto_id = :prod_id");

// Obtener lista de todos los productos disponibles
$stmtAllProd = $db->query("SELECT p.id, p.nombre, p.medida, p.precio_venta, i.cantidad as stock_actual FROM productos p INNER JOIN inventario i ON p.id = i.producto_id WHERE p.estado = 'activo'");
$allProductos = $stmtAllProd->fetchAll(PDO::FETCH_ASSOC);

for ($numFac = 1; $numFac <= 45; $numFac++) {
    $numFacturaStr = 'FAC-2026-' . str_pad($numFac, 4, '0', STR_PAD_LEFT);
    $ncf = 'B02' . str_pad($numFac, 8, '0', STR_PAD_LEFT); // NCF Consumidor Final
    
    $cliente = $clientes[array_rand($clientes)];
    $userId = rand(1, 5);
    $metodoPago = $metodosPago[array_rand($metodosPago)];
    
    // Fecha aleatoria graduada
    $randTimestamp = rand($fechaInicio, $fechaFin);
    $fechaFormatted = date('Y-m-d H:i:s', $randTimestamp);
    
    // Seleccionar entre 1 y 4 productos aleatorios por factura
    $numItems = rand(1, 4);
    $itemsFactura = [];
    $subtotalFactura = 0;
    
    for ($k = 0; $k < $numItems; $k++) {
        $prodRand = $allProductos[array_rand($allProductos)];
        $cant = rand(2, 6);
        $precioUnit = floatval($prodRand['precio_venta']);
        $subtotalItem = $cant * $precioUnit;
        
        $itemsFactura[] = [
            'prod' => $prodRand,
            'cant' => $cant,
            'precio' => $precioUnit,
            'subtotal' => $subtotalItem
        ];
        $subtotalFactura += $subtotalItem;
    }
    
    $itbis = round($subtotalFactura * 0.18, 2);
    $totalFactura = $subtotalFactura + $itbis;
    
    // Registrar 1er movimiento general o por producto principal
    $firstItem = $itemsFactura[0];
    $stmtMov->execute([
        ':prod_id' => $firstItem['prod']['id'],
        ':user_id' => $userId,
        ':cant' => $firstItem['cant'],
        ':ref' => $numFacturaStr,
        ':obs' => "Venta mediante factura $numFacturaStr a " . $cliente['nombre'],
        ':fecha' => $fechaFormatted
    ]);
    $movimientoId = $db->lastInsertId();
    
    // Guardar Factura
    $stmtFactura->execute([
        ':num' => $numFacturaStr,
        ':ncf' => $ncf,
        ':cliente' => $cliente['nombre'],
        ':rnc' => $cliente['rnc'],
        ':user_id' => $userId,
        ':mov_id' => $movimientoId,
        ':pago' => $metodoPago,
        ':subtotal' => $subtotalFactura,
        ':itbis' => $itbis,
        ':total' => $totalFactura,
        ':obs' => "Factura de venta generada automáticamente.",
        ':fecha' => $fechaFormatted
    ]);
    $facturaId = $db->lastInsertId();
    
    // Guardar detalles y actualizar stock
    foreach ($itemsFactura as $item) {
        $stmtDetalle->execute([
            ':fac_id' => $facturaId,
            ':prod_id' => $item['prod']['id'],
            ':cant' => $item['cant'],
            ':precio' => $item['precio'],
            ':sub' => $item['subtotal']
        ]);
        
        // Descontar del inventario
        $stmtUpdateStock->execute([
            ':cant' => $item['cant'],
            ':prod_id' => $item['prod']['id']
        ]);
    }
}

echo "Se crearon exitosamente 45 Facturas con sus salidas asociadas en fechas variadas entre 2025 y 2026.\n";
echo "PROCESO COMPLETADO CON ÉXITO.\n";
