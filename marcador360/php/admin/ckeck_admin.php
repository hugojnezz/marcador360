<?php
// php/admin/check_admin.php
// Incluir en todos los scripts de admin para protegerlos
session_start();
include __DIR__ . '/../database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'no_sesion']);
    exit;
}

$uid = (int)$_SESSION['usuario_id'];
$r   = mysqli_query($conexion, "SELECT rol FROM usuario WHERE id = $uid");
$u   = mysqli_fetch_assoc($r);

if (!$u || $u['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'msg' => 'sin_permiso']);
    exit;
}
// Si llega aquí, es admin válido. El script que lo incluye puede continuar.