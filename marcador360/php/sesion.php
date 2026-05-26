<?php
session_start();

// Devuelve si hay sesion activa en formato JSON
// Ahora tambien devuelve el tema y la liga favorita del usuario
if (isset($_SESSION['usuario_id'])) {
    echo json_encode([
        'activo'        => true,
        'nombre'        => $_SESSION['nombre_usuario'],
        'id'            => $_SESSION['usuario_id'],
        'tema'          => $_SESSION['tema'] ?? 'claro',
        'liga_favorita' => $_SESSION['liga_favorita'] ?? 1
    ]);
} else {
    echo json_encode(['activo' => false]);
}
?>