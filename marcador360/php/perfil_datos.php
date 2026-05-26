<?php
session_start();
include __DIR__ . '/database.php';

// Si no hay sesion devolvemos error
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'no_sesion']);
    exit;
}

$id = $_SESSION['usuario_id'];

// Sacamos los datos del usuario de la base de datos
$consulta  = "SELECT nombre_usuario, email, fecha_registro, num_logins, tema, liga_favorita, puntos, rol
              FROM usuario WHERE id = '$id'";
$resultado = mysqli_query($conexion, $consulta);
$usuario   = mysqli_fetch_assoc($resultado);

echo json_encode([
    'nombre'         => $usuario['nombre_usuario'],
    'email'          => $usuario['email'],
    'fecha_registro' => $usuario['fecha_registro'],
    'num_logins'     => $usuario['num_logins'],
    'tema'           => $usuario['tema'],
    'liga_favorita'  => $usuario['liga_favorita'],
    'puntos'         => (int)($usuario['puntos'] ?? 0),
    'rol'            => $usuario['rol'] ?? 'usuario',
]);
?>