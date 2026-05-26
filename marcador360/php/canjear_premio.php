<?php
// php/canjear_premio.php
session_start();
include __DIR__ . '/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'no_sesion']);
    exit;
}

$datos  = json_decode(file_get_contents('php://input'), true);
$uid    = (int)$_SESSION['usuario_id'];
$premio = trim($datos['premio'] ?? '');
$coste  = (int)($datos['coste'] ?? 0);

$premios_validos = [
    'Balón de competición'   => 50,
    'Bufanda'                => 75,
    'Camiseta de fútbol'     => 100,
    'Equipación completa'    => 150,
    'Botas de fútbol'        => 200,
    'Tour de estadio'        => 500,
    'Entrada de partido'     => 1000,
];

if (!array_key_exists($premio, $premios_validos) || $premios_validos[$premio] !== $coste) {
    echo json_encode(['ok' => false, 'msg' => 'premio_invalido']);
    exit;
}

// Verificamos puntos suficientes
$r = mysqli_query($conexion, "SELECT puntos FROM usuario WHERE id = $uid");
$u = mysqli_fetch_assoc($r);
if ((int)$u['puntos'] < $coste) {
    echo json_encode(['ok' => false, 'msg' => 'puntos_insuficientes']);
    exit;
}

// Restamos puntos y registramos el canje
mysqli_query($conexion, "UPDATE usuario SET puntos = puntos - $coste WHERE id = $uid");
$premio_esc = mysqli_real_escape_string($conexion, $premio);
mysqli_query($conexion, "INSERT INTO quiniela_canje (usuario_id, premio, puntos_cost)
    VALUES ($uid, '$premio_esc', $coste)");

// Puntos actualizados
$r2     = mysqli_query($conexion, "SELECT puntos FROM usuario WHERE id = $uid");
$u2     = mysqli_fetch_assoc($r2);
$nuevos = (int)$u2['puntos'];

echo json_encode(['ok' => true, 'puntos_restantes' => $nuevos]);