<?php
session_start();
include __DIR__ . '/database.php';

// Si no hay sesion redirigimos al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.html');
    exit;
}

$id   = $_SESSION['usuario_id'];
$liga = isset($_POST['liga_favorita']) ? (int)$_POST['liga_favorita'] : 1;

// Guardamos en la base de datos
mysqli_query($conexion, "UPDATE usuario SET liga_favorita = '$liga' WHERE id = '$id'");

// Actualizamos la sesion
$_SESSION['liga_favorita'] = $liga;

header('Location: ../clasificacion.html?guardado=ok');
exit;
?>