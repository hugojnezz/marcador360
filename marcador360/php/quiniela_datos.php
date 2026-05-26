<?php
// php/quiniela_datos.php
session_start();
include __DIR__ . '/database.php';

header('Content-Type: application/json');

$usuario_id = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;

// Traemos todos los partidos activos
$sql = "SELECT p.id, p.jornada, p.equipo_local, p.equipo_visit,
               p.goles_local AS res_local, p.goles_visit AS res_visit,
               p.es_especial, p.fecha,
               pr.goles_local AS pro_local, pr.goles_visit AS pro_visit,
               pr.puntos_obtenidos
        FROM quiniela_partido p
        LEFT JOIN quiniela_pronostico pr
               ON pr.partido_id = p.id AND pr.usuario_id = $usuario_id
        WHERE p.activo = 1
        ORDER BY p.es_especial ASC, p.jornada ASC, p.id ASC";

$resultado = mysqli_query($conexion, $sql);
$partidos  = [];
while ($f = mysqli_fetch_assoc($resultado)) {
    $partidos[] = [
        'id'          => (int)$f['id'],
        'jornada'     => $f['jornada'],
        'local'       => $f['equipo_local'],
        'visit'       => $f['equipo_visit'],
        'res_local'   => $f['res_local'] !== null ? (int)$f['res_local'] : null,
        'res_visit'   => $f['res_visit'] !== null ? (int)$f['res_visit'] : null,
        'es_especial' => (bool)$f['es_especial'],
        'pro_local'   => $f['pro_local'] !== null ? (int)$f['pro_local'] : null,
        'pro_visit'   => $f['pro_visit'] !== null ? (int)$f['pro_visit'] : null,
        'fecha'       => $f['fecha'],
        'puntos'      => $f['puntos_obtenidos'] !== null ? (int)$f['puntos_obtenidos'] : null,
    ];
}

// Puntos totales del usuario en la quiniela
$puntos_total = 0;
if ($usuario_id > 0) {
    $r = mysqli_query($conexion, "SELECT puntos FROM usuario WHERE id = $usuario_id");
    $u = mysqli_fetch_assoc($r);
    $puntos_total = (int)($u['puntos'] ?? 0);
}

echo json_encode([
    'partidos'     => $partidos,
    'puntos_total' => $puntos_total,
    'logueado'     => $usuario_id > 0
]);