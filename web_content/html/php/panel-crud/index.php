<?php
session_start();

// Si no está logueado, redirigir
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header("Location: ../../login.html");
    exit();
}

// Cargar la cabecera común
require_once 'includes/header.php';

// Definir qué vista cargar basada en la query string (por defecto el dashboard del rol)
$view = $_GET['view'] ?? 'dashboard';
$rol = strtolower($_SESSION['rol'] ?? 'usuario');

if ($rol === 'administrador') {
    // Rutas para el administrador
    $allowed_views = ['dashboard', 'usuarios', 'planes'];
    if (in_array($view, $allowed_views)) {
        require_once "views/admin_{$view}.php";
    } else {
        require_once 'views/admin_dashboard.php';
    }
} else {
    // Rutas para el usuario normal
    $allowed_views = ['dashboard', 'profile'];
    if (in_array($view, $allowed_views)) {
        require_once "views/user_{$view}.php";
    } else {
        require_once 'views/user_dashboard.php';
    }
}

// Cargar el footer común
require_once 'includes/footer.php';
?>
