<?php
session_start();
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $codigo_usuario = $_POST["codigo_2fa"] ?? '';

    // Comprobamos si el código coincide con el de la sesión
    if (isset($_SESSION['2fa_code']) && $_SESSION['2fa_code'] === $codigo_usuario) {

        // ¡Login completado con éxito!
        $_SESSION['logueado'] = true;
        $_SESSION['id_usuario'] = $_SESSION['id_usuario_temp'];
        $_SESSION['email'] = $_SESSION['email_temp'];
        $_SESSION['nombre'] = $_SESSION['nombre_temp'];
        $_SESSION['rol'] = $_SESSION['rol_temp'];

        // Limpiamos la basura por seguridad
        unset($_SESSION['2fa_code'], $_SESSION['id_usuario_temp'], $_SESSION['email_temp'], $_SESSION['nombre_temp'], $_SESSION['rol_temp']);

        echo json_encode(['success' => true, 'message' => '¡Código correcto! Entrando al panel...']);
        exit();

    } else {
        echo json_encode(['success' => false, 'message' => 'Código 2FA incorrecto o expirado.']);
        exit();
    }
}
?>