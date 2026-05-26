<?php
session_start();
include __DIR__ . '/database.php';

// Si no hay sesion redirigimos al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.html');
    exit;
}

$id   = $_SESSION['usuario_id'];
$tema = $_POST['tema'] ?? 'claro';

// Solo permitimos los valores 'claro' u 'oscuro'
if ($tema !== 'claro' && $tema !== 'oscuro') {
    $tema = 'claro';
}

// Guardamos en la base de datos
mysqli_query($conexion, "UPDATE usuario SET tema = '$tema' WHERE id = '$id'");

// Actualizamos la sesion
$_SESSION['tema'] = $tema;

header('Location: ../perfil.html?guardado=ok');
exit;
?>