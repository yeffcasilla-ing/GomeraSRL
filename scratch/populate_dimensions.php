<?php
// Script de actualización masiva de dimensiones de neumáticos
define('APP_DIR', __DIR__ . '/../');
require_once APP_DIR . 'config/database.php';

$db = Database::getInstance();
$stmt = $db->query("SELECT id, medida FROM productos");
$productos = $stmt->fetchAll();

$updateStmt = $db->prepare("UPDATE productos SET ancho = :ancho, perfil = :perfil, aro = :aro, indice_carga_velocidad = :indice WHERE id = :id");

$count = 0;
foreach ($productos as $p) {
    $medida = trim($p['medida']);
    $ancho = null;
    $perfil = null;
    $aro = null;
    $indice = null;

    if (preg_match('/^(\d+)\/(\d+)\s*(R[\d\.]+[A-Z]*)/i', $medida, $m)) {
        $ancho = $m[1];
        $perfil = $m[2];
        $aro = strtoupper($m[3]);

        // Asignar índice de carga/velocidad estimado realista basado en aro y tipo
        $rimNum = intval(filter_var($aro, FILTER_SANITIZE_NUMBER_INT));
        if ($rimNum <= 14) {
            $indice = '82T';
        } elseif ($rimNum <= 16) {
            $indice = '91V';
        } elseif ($rimNum <= 18) {
            $indice = '98W';
        } elseif ($rimNum <= 20) {
            $indice = '109Y';
        } else {
            $indice = '152/148M'; // Pesado / Camión
        }
    } else {
        $ancho = '205';
        $perfil = '55';
        $aro = 'R16';
        $indice = '91V';
    }

    $updateStmt->execute([
        ':ancho' => $ancho,
        ':perfil' => $perfil,
        ':aro' => $aro,
        ':indice' => $indice,
        ':id' => $p['id']
    ]);
    $count++;
}

echo "Dimensiones actualizadas exitosamente en {$count} neumáticos.\n";
