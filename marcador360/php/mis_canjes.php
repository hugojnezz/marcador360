<?php
// php/mis_canjes.php
session_start();
include __DIR__ . '/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'no_sesion']);
    exit;
}

$uid = (int)$_SESSION['usuario_id'];

// Puntos del usuario
$r = mysqli_query($conexion, "SELECT puntos FROM usuario WHERE id = $uid");
$u = mysqli_fetch_assoc($r);

// Historial de canjes
$c = mysqli_query($conexion, "SELECT premio, puntos_cost, estado, created_at
    FROM quiniela_canje WHERE usuario_id = $uid ORDER BY created_at DESC LIMIT 20");
$canjes = [];
while ($f = mysqli_fetch_assoc($c)) {
    $canjes[] = $f;
}

echo json_encode([
    'puntos' => (int)($u['puntos'] ?? 0),
    'canjes' => $canjes
]);