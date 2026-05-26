<?php
// php/calcular_puntos.php
// Llamar cuando se introducen resultados reales en la BD.
// Puede usarse desde un cron o desde un panel de admin sencillo.
// Uso: POST con { partido_id: X, goles_local: Y, goles_visit: Z }

session_start();
include __DIR__ . '/database.php';

header('Content-Type: application/json');

// Solo admin (usuario con id=1 o añade tu propia lógica)
if (!isset($_SESSION['usuario_id']) || (int)$_SESSION['usuario_id'] !== 1) {
    echo json_encode(['ok' => false, 'msg' => 'sin_permiso']);
    exit;
}

$datos      = json_decode(file_get_contents('php://input'), true);
$partido_id = (int)($datos['partido_id'] ?? 0);
$res_local  = (int)($datos['goles_local'] ?? 0);
$res_visit  = (int)($datos['goles_visit'] ?? 0);

if ($partido_id <= 0) {
    echo json_encode(['ok' => false, 'msg' => 'partido_invalido']);
    exit;
}

// Guardamos el resultado real
mysqli_query($conexion, "UPDATE quiniela_partido
    SET goles_local = $res_local, goles_visit = $res_visit
    WHERE id = $partido_id");

// Obtenemos si es especial
$r    = mysqli_query($conexion, "SELECT es_especial FROM quiniela_partido WHERE id = $partido_id");
$part = mysqli_fetch_assoc($r);
$mult = $part['es_especial'] ? 2 : 1;

// Calculamos ganador real
$ganador_real = ($res_local > $res_visit) ? 'L' : (($res_local < $res_visit) ? 'V' : 'E');

// Recorremos todos los pronósticos de ese partido
$pros = mysqli_query($conexion, "SELECT * FROM quiniela_pronostico WHERE partido_id = $partido_id");
while ($p = mysqli_fetch_assoc($pros)) {
    $uid       = (int)$p['usuario_id'];
    $pro_local = (int)$p['goles_local'];
    $pro_visit = (int)$p['goles_visit'];

    // Puntos base
    if ($pro_local === $res_local && $pro_visit === $res_visit) {
        $puntos_base = 5; // Resultado exacto
    } else {
        $ganador_pro = ($pro_local > $pro_visit) ? 'L' : (($pro_local < $pro_visit) ? 'V' : 'E');
        $puntos_base = ($ganador_pro === $ganador_real) ? 2 : 0; // Solo ganador
    }

    $puntos = $puntos_base * $mult;

    // Actualizamos el pronóstico
    mysqli_query($conexion, "UPDATE quiniela_pronostico
        SET puntos_obtenidos = $puntos
        WHERE usuario_id = $uid AND partido_id = $partido_id");

    // Sumamos puntos al usuario (solo si aún no se habían contado)
    if ($p['puntos_obtenidos'] === null && $puntos > 0) {
        mysqli_query($conexion, "UPDATE usuario SET puntos = puntos + $puntos WHERE id = $uid");
    }
}

echo json_encode(['ok' => true, 'partido_id' => $partido_id]);