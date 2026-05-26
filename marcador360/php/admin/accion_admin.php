<?php
// php/admin/accion_admin.php
// Endpoint único para todas las acciones del admin
session_start();
include __DIR__ . '/../database.php';

header('Content-Type: application/json');

// Verificar admin
if (!isset($_SESSION['usuario_id'])) { echo json_encode(['ok'=>false,'msg'=>'no_sesion']); exit; }
$uid = (int)$_SESSION['usuario_id'];
$r   = mysqli_query($conexion, "SELECT rol FROM usuario WHERE id=$uid");
$me  = mysqli_fetch_assoc($r);
if (!$me || $me['rol'] !== 'admin') { echo json_encode(['ok'=>false,'msg'=>'sin_permiso']); exit; }

$datos  = json_decode(file_get_contents('php://input'), true);
$accion = $datos['accion'] ?? '';

switch ($accion) {

    // ── Introducir resultado de partido ──────────────────────
    case 'resultado_partido':
        $partido_id = (int)($datos['partido_id'] ?? 0);
        $res_local  = (int)($datos['res_local']  ?? 0);
        $res_visit  = (int)($datos['res_visit']  ?? 0);
        if ($partido_id <= 0) { echo json_encode(['ok'=>false,'msg'=>'partido_invalido']); exit; }

        // Guardar resultado
        mysqli_query($conexion, "UPDATE quiniela_partido
            SET goles_local=$res_local, goles_visit=$res_visit WHERE id=$partido_id");

        // Obtener si es especial
        $rp   = mysqli_query($conexion, "SELECT es_especial FROM quiniela_partido WHERE id=$partido_id");
        $part = mysqli_fetch_assoc($rp);
        $mult = $part['es_especial'] ? 2 : 1;

        // Ganador real
        $ganador = ($res_local > $res_visit) ? 'L' : (($res_local < $res_visit) ? 'V' : 'E');

        // Calcular puntos para cada pronóstico
        $pros = mysqli_query($conexion, "SELECT * FROM quiniela_pronostico WHERE partido_id=$partido_id");
        $actualizados = 0;
        while ($p = mysqli_fetch_assoc($pros)) {
            $pu = (int)$p['usuario_id'];
            $pl = (int)$p['goles_local'];
            $pv = (int)$p['goles_visit'];

            if ($pl === $res_local && $pv === $res_visit) {
                $base = 5;
            } else {
                $gp   = ($pl > $pv) ? 'L' : (($pl < $pv) ? 'V' : 'E');
                $base = ($gp === $ganador) ? 2 : 0;
            }
            $puntos = $base * $mult;

            mysqli_query($conexion, "UPDATE quiniela_pronostico
                SET puntos_obtenidos=$puntos WHERE usuario_id=$pu AND partido_id=$partido_id");

            // Sumar al usuario solo si antes era NULL
            if ($p['puntos_obtenidos'] === null && $puntos > 0) {
                mysqli_query($conexion, "UPDATE usuario SET puntos=puntos+$puntos WHERE id=$pu");
            }
            $actualizados++;
        }
        echo json_encode(['ok'=>true, 'pronosticos_calculados'=>$actualizados]);
        break;

    // ── Editar puntos de un usuario ──────────────────────────
    case 'editar_puntos':
        $target_id = (int)($datos['usuario_id'] ?? 0);
        $puntos    = (int)($datos['puntos']     ?? 0);
        if ($target_id <= 0 || $puntos < 0) { echo json_encode(['ok'=>false,'msg'=>'datos_invalidos']); exit; }
        mysqli_query($conexion, "UPDATE usuario SET puntos=$puntos WHERE id=$target_id");
        echo json_encode(['ok'=>true]);
        break;

    // ── Activar / desactivar usuario ────────────────────────
    case 'toggle_usuario':
        $target_id = (int)($datos['usuario_id'] ?? 0);
        $activo    = (int)($datos['activo']     ?? 0);
        if ($target_id <= 0) { echo json_encode(['ok'=>false,'msg'=>'datos_invalidos']); exit; }
        // No se puede desactivar al propio admin
        $ru = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT rol FROM usuario WHERE id=$target_id"));
        if ($ru['rol'] === 'admin') { echo json_encode(['ok'=>false,'msg'=>'no_puedes_desactivar_admin']); exit; }
        mysqli_query($conexion, "UPDATE usuario SET activo=$activo WHERE id=$target_id");
        echo json_encode(['ok'=>true]);
        break;

    // ── Cambiar rol usuario / admin ──────────────────────────
    case 'cambiar_rol':
        $target_id = (int)($datos['usuario_id'] ?? 0);
        $nuevo_rol = $datos['rol'] ?? 'usuario';
        if (!in_array($nuevo_rol, ['usuario','admin'])) { echo json_encode(['ok'=>false,'msg'=>'rol_invalido']); exit; }
        if ($target_id === $uid) { echo json_encode(['ok'=>false,'msg'=>'no_puedes_cambiarte_rol']); exit; }
        mysqli_query($conexion, "UPDATE usuario SET rol='$nuevo_rol' WHERE id=$target_id");
        echo json_encode(['ok'=>true]);
        break;

    // ── Marcar canje como enviado ────────────────────────────
    case 'enviar_canje':
        $canje_id = (int)($datos['canje_id'] ?? 0);
        if ($canje_id <= 0) { echo json_encode(['ok'=>false,'msg'=>'canje_invalido']); exit; }
        mysqli_query($conexion, "UPDATE quiniela_canje SET estado='enviado' WHERE id=$canje_id");
        echo json_encode(['ok'=>true]);
        break;

    // ── Activar / desactivar partido ────────────────────────
    case 'toggle_partido':
        $partido_id = (int)($datos['partido_id'] ?? 0);
        $activo     = (int)($datos['activo']     ?? 1);
        mysqli_query($conexion, "UPDATE quiniela_partido SET activo=$activo WHERE id=$partido_id");
        echo json_encode(['ok'=>true]);
        break;

    default:
        echo json_encode(['ok'=>false,'msg'=>'accion_desconocida']);
}