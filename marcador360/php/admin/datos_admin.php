<?php
// php/admin/datos_admin.php
// Devuelve todos los datos que necesita el panel de admin
session_start();
include __DIR__ . '/../database.php';

header('Content-Type: application/json');

// Verificar admin
if (!isset($_SESSION['usuario_id'])) { echo json_encode(['ok'=>false,'msg'=>'no_sesion']); exit; }
$uid = (int)$_SESSION['usuario_id'];
$r   = mysqli_query($conexion, "SELECT rol, nombre_usuario FROM usuario WHERE id=$uid");
$me  = mysqli_fetch_assoc($r);
if (!$me || $me['rol'] !== 'admin') { echo json_encode(['ok'=>false,'msg'=>'sin_permiso']); exit; }

// ── Stats globales ─────────────────────────────────────────
$stats = [];
$s = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total FROM usuario WHERE rol='usuario'"));
$stats['total_usuarios'] = (int)$s['total'];

$s = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT SUM(puntos) AS total FROM usuario"));
$stats['puntos_repartidos'] = (int)($s['total'] ?? 0);

$s = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total FROM quiniela_canje WHERE estado='pendiente'"));
$stats['canjes_pendientes'] = (int)$s['total'];

$s = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total FROM quiniela_pronostico"));
$stats['total_pronosticos'] = (int)$s['total'];

// ── Usuarios ───────────────────────────────────────────────
$usuarios = [];
$res = mysqli_query($conexion, "SELECT id, nombre_usuario, email, puntos, rol, activo, num_logins, fecha_registro
    FROM usuario ORDER BY rol DESC, puntos DESC LIMIT 100");
while ($f = mysqli_fetch_assoc($res)) {
    $usuarios[] = [
        'id'             => (int)$f['id'],
        'nombre'         => $f['nombre_usuario'],
        'email'          => $f['email'],
        'puntos'         => (int)$f['puntos'],
        'rol'            => $f['rol'],
        'activo'         => (bool)$f['activo'],
        'num_logins'     => (int)$f['num_logins'],
        'fecha_registro' => $f['fecha_registro'],
    ];
}

// ── Canjes pendientes ──────────────────────────────────────
$canjes = [];
$res = mysqli_query($conexion, "SELECT c.id, u.nombre_usuario, c.premio, c.puntos_cost, c.estado, c.created_at
    FROM quiniela_canje c
    JOIN usuario u ON u.id = c.usuario_id
    ORDER BY c.estado ASC, c.created_at DESC LIMIT 50");
while ($f = mysqli_fetch_assoc($res)) {
    $canjes[] = [
        'id'      => (int)$f['id'],
        'usuario' => $f['nombre_usuario'],
        'premio'  => $f['premio'],
        'coste'   => (int)$f['puntos_cost'],
        'estado'  => $f['estado'],
        'fecha'   => $f['created_at'],
    ];
}

// ── Partidos quiniela ──────────────────────────────────────
$partidos = [];
$res = mysqli_query($conexion, "SELECT id, jornada, equipo_local, equipo_visit, fecha,
    goles_local, goles_visit, es_especial, activo
    FROM quiniela_partido ORDER BY es_especial ASC, id ASC");
while ($f = mysqli_fetch_assoc($res)) {
    $partidos[] = [
        'id'          => (int)$f['id'],
        'jornada'     => $f['jornada'],
        'local'       => $f['equipo_local'],
        'visit'       => $f['equipo_visit'],
        'fecha'       => $f['fecha'],
        'res_local'   => $f['goles_local'] !== null ? (int)$f['goles_local'] : null,
        'res_visit'   => $f['goles_visit'] !== null ? (int)$f['goles_visit'] : null,
        'especial'    => (bool)$f['es_especial'],
        'activo'      => (bool)$f['activo'],
    ];
}

echo json_encode([
    'ok'       => true,
    'admin'    => $me['nombre_usuario'],
    'stats'    => $stats,
    'usuarios' => $usuarios,
    'canjes'   => $canjes,
    'partidos' => $partidos,
]);