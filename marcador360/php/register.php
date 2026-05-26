<?php
session_start();
include __DIR__ . '/database.php';

$nombre    = $_POST['nombre_usuario'];
$email     = $_POST['email'];
$password  = $_POST['password'];
$password2 = $_POST['password2'];

// Comprobamos que no esten vacios
if (empty($nombre) || empty($email) || empty($password) || empty($password2)) {
    header('Location: ../register.html?error=campos');
    exit;
}

// Comprobamos que las contraseñas coinciden
if ($password !== $password2) {
    header('Location: ../register.html?error=passwords');
    exit;
}

// Minimo 8 caracteres
if (strlen($password) < 8) {
    header('Location: ../register.html?error=corta');
    exit;
}

// Comprobamos si el email ya existe
$consulta  = "SELECT id FROM usuario WHERE email = '$email'";
$resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    header('Location: ../register.html?error=email');
    exit;
}

// Comprobamos si el nombre de usuario ya existe
$consulta  = "SELECT id FROM usuario WHERE nombre_usuario = '$nombre'";
$resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    header('Location: ../register.html?error=nombre');
    exit;
}

// Guardamos el usuario con la contraseña cifrada
$hash     = password_hash($password, PASSWORD_BCRYPT);
$consulta = "INSERT INTO usuario (nombre_usuario, email, password_hash) VALUES ('$nombre', '$email', '$hash')";
mysqli_query($conexion, $consulta);

header('Location: ../login.html?exito=registro');
exit;
?>