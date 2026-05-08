<?php
session_start();
header("Content-Type: application/json");

if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    // Si no tiene nombre por algún motivo (ej. sesión antigua), usamos su email o un genérico
    $nombre = !empty($_SESSION['nombre']) ? $_SESSION['nombre'] : (isset($_SESSION['email']) ? explode('@', $_SESSION['email'])[0] : 'Usuario');
    echo json_encode(['logged_in' => true, 'nombre' => $nombre]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>
