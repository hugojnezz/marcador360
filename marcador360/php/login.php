<?php
session_start();
include __DIR__ . '/database.php';

$email    = $_POST['email'];
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    header('Location: ../login.html?error=campos');
    exit;
}

$consulta  = "SELECT * FROM usuario WHERE email = '$email' AND activo = 1";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) === 0) {
    header('Location: ../login.html?error=incorrecto');
    exit;
}

$usuario = mysqli_fetch_assoc($resultado);

if (!password_verify($password, $usuario['password_hash'])) {
    header('Location: ../login.html?error=incorrecto');
    exit;
}

// Guardamos los datos en la sesion
$_SESSION['usuario_id']      = $usuario['id'];
$_SESSION['nombre_usuario']  = $usuario['nombre_usuario'];
$_SESSION['tema']            = $usuario['tema'];
$_SESSION['liga_favorita']   = $usuario['liga_favorita'];

// Sumamos 1 al contador de logins
$id = $usuario['id'];
mysqli_query($conexion, "UPDATE usuario SET num_logins = num_logins + 1 WHERE id = '$id'");

header('Location: ../index.html');
exit;
?>