<?php
// php/guardar_pronostico.php
session_start();
include __DIR__ . '/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'no_sesion']);
    exit;
}

$usuario_id = (int)$_SESSION['usuario_id'];
$datos      = json_decode(file_get_contents('php://input'), true);

if (!isset($datos['pronosticos']) || !is_array($datos['pronosticos'])) {
    echo json_encode(['ok' => false, 'msg' => 'datos_invalidos']);
    exit;
}

$insertados = 0;
foreach ($datos['pronosticos'] as $p) {
    $partido_id  = (int)$p['partido_id'];
    $goles_local = (int)$p['goles_local'];
    $goles_visit = (int)$p['goles_visit'];

    if ($partido_id <= 0) continue;

    // Comprobamos que el partido existe y está activo
    $check = mysqli_query($conexion, "SELECT id FROM quiniela_partido WHERE id = $partido_id AND activo = 1");
    if (mysqli_num_rows($check) === 0) continue;

    // INSERT OR UPDATE (UPSERT)
    $sql = "INSERT INTO quiniela_pronostico (usuario_id, partido_id, goles_local, goles_visit)
            VALUES ($usuario_id, $partido_id, $goles_local, $goles_visit)
            ON DUPLICATE KEY UPDATE goles_local = $goles_local, goles_visit = $goles_visit, puntos_obtenidos = NULL";
    if (mysqli_query($conexion, $sql)) $insertados++;
}

echo json_encode(['ok' => true, 'guardados' => $insertados]);