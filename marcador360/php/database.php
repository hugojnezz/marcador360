<?php
// Conexion a la base de datos
$servidor  = "localhost";
$usuario   = "root";
$password  = "Jhugoo13";
$basedatos = "marcador360";

$conexion = mysqli_connect($servidor, $usuario, $password, $basedatos);
if (!$conexion) {
    die("Error al conectar: " . mysqli_connect_error());
}
mysqli_set_charset($conexion, "utf8");

// Clave de la API
$api_key = "bd2313e078msh0c2fbeb03e0607cp1b443djsn75d178671283";
?>