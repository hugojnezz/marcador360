<?php
// php/admin/clasificacion_admin.php
session_start();
include __DIR__ . '/../database.php';

header('Content-Type: application/json');

// Verificar admin
if (!isset($_SESSION['usuario_id'])) { echo json_encode(['ok'=>false,'msg'=>'no_sesion']); exit; }
$uid = (int)$_SESSION['usuario_id'];
$r   = mysqli_query($conexion, "SELECT rol FROM usuario WHERE id=$uid");
$me  = mysqli_fetch_assoc($r);
if (!$me || $me['rol'] !== 'admin') { echo json_encode(['ok'=>false,'msg'=>'sin_permiso']); exit; }

$metodo = $_SERVER['REQUEST_METHOD'];

// ── GET: devolver toda la clasificación agrupada por liga ──
if ($metodo === 'GET') {
    $ligas = [
        1 => 'La Liga',       2 => 'Premier League',
        3 => 'Serie A',       4 => 'Bundesliga',
        5 => 'Ligue 1',       7 => 'NBA Este',
        8 => 'Euroliga',      9 => 'NBA Oeste'
    ];

    $resultado = [];
    foreach ($ligas as $liga_id => $nombre) {
        $res = mysqli_query($conexion,
            "SELECT * FROM clasificacion WHERE liga_id=$liga_id ORDER BY posicion ASC");
        $equipos = [];
        while ($f = mysqli_fetch_assoc($res)) {
            $equipos[] = [
                'id'        => (int)$f['id'],
                'posicion'  => (int)$f['posicion'],
                'equipo'    => $f['equipo'],
                'jugados'   => (int)$f['jugados'],
                'ganados'   => (int)$f['ganados'],
                'empatados' => (int)$f['empatados'],
                'perdidos'  => (int)$f['perdidos'],
                'puntos'    => (int)$f['puntos'],
            ];
        }
        $resultado[] = [
            'liga_id' => $liga_id,
            'nombre'  => $nombre,
            'equipos' => $equipos,
        ];
    }
    echo json_encode(['ok' => true, 'ligas' => $resultado]);
    exit;
}

// ── POST: guardar cambios ──────────────────────────────────
$datos  = json_decode(file_get_contents('php://input'), true);
$accion = $datos['accion'] ?? '';

switch ($accion) {

    // Actualizar una fila existente
    case 'actualizar_equipo':
        $id        = (int)$datos['id'];
        $equipo    = mysqli_real_escape_string($conexion, $datos['equipo']    ?? '');
        $jugados   = (int)($datos['jugados']   ?? 0);
        $ganados   = (int)($datos['ganados']   ?? 0);
        $empatados = (int)($datos['empatados'] ?? 0);
        $perdidos  = (int)($datos['perdidos']  ?? 0);
        $puntos    = (int)($datos['puntos']    ?? 0);
        $posicion  = (int)($datos['posicion']  ?? 0);

        mysqli_query($conexion,
            "UPDATE clasificacion SET
                equipo='$equipo', jugados=$jugados, ganados=$ganados,
                empatados=$empatados, perdidos=$perdidos, puntos=$puntos,
                posicion=$posicion
             WHERE id=$id");
        echo json_encode(['ok' => true]);
        break;

    // Añadir equipo nuevo a una liga
    case 'añadir_equipo':
        $liga_id   = (int)($datos['liga_id']   ?? 0);
        $equipo    = mysqli_real_escape_string($conexion, $datos['equipo'] ?? 'Nuevo equipo');
        // Calcular siguiente posición
        $r = mysqli_fetch_assoc(mysqli_query($conexion,
            "SELECT MAX(posicion) AS max FROM clasificacion WHERE liga_id=$liga_id"));
        $pos = ((int)($r['max'] ?? 0)) + 1;
        mysqli_query($conexion,
            "INSERT INTO clasificacion (liga_id, posicion, equipo, jugados, ganados, empatados, perdidos, puntos)
             VALUES ($liga_id, $pos, '$equipo', 0, 0, 0, 0, 0)");
        echo json_encode(['ok' => true, 'id' => (int)mysqli_insert_id($conexion)]);
        break;

    // Eliminar equipo
    case 'eliminar_equipo':
        $id = (int)($datos['id'] ?? 0);
        mysqli_query($conexion, "DELETE FROM clasificacion WHERE id=$id");
        echo json_encode(['ok' => true]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'accion_desconocida']);
}
?>