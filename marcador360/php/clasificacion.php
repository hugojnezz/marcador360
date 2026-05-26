<?php
include __DIR__ . '/database.php';

// Liga que nos pide el JavaScript
$liga_id  = isset($_GET['liga']) ? (int)$_GET['liga'] : 1;
$consulta = "SELECT * FROM clasificacion WHERE liga_id = $liga_id ORDER BY posicion ASC";
$resultado = mysqli_query($conexion, $consulta);

// Guardamos los datos en un array y los devolvemos en JSON
$equipos = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $equipos[] = [
        'posicion'  => $fila['posicion'],
        'equipo'    => $fila['equipo'],
        'jugados'   => $fila['jugados'],
        'ganados'   => $fila['ganados'],
        'empatados' => $fila['empatados'],
        'perdidos'  => $fila['perdidos'],
        'puntos'    => $fila['puntos']
    ];
}

header('Content-Type: application/json');
echo json_encode($equipos);
?>