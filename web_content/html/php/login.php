<?php
// Mantenemos el usuario logueado.
session_start();

// Creamos una cabecera indicando el tipo de datos que vamos a enviar.
header("Content-Type: application/json");

// Conexión con el fichero DatabaseService.php
require_once '/var/www/config/DatabaseService.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recogida de datos de forma segura.
    $email = $_POST["email"] ?? '';
    $password = $_POST["password_hash"] ?? '';

    try {
        $databaseService = new DatabaseService();
        $connection = $databaseService->getConnection();

        // Consulta SQL para buscar el usuario por email. (Limitado a 1, ya que es un único resultado
        // lo que necesitamos).
        $query = "SELECT usu.id_usuario, usu.email, usu.password, usu.nom_contacto, r.nombre AS nombre_rol FROM usuarios usu
        LEFT JOIN rol_usu ru ON usu.id_usuario = ru.id_usuario
        LEFT JOIN roles r ON ru.id_rol = r.id_rol
        WHERE usu.email = :email LIMIT 1";

        // Lanzamiento de la consulta
        $stmt = $connection->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch();

            if (password_verify($password, $usuario['password'])) {

                // Verificación 2FA, usamos función sprintf y math_random
                $codigo_2fa = sprintf("%06d", mt_rand(0, 999999));

                // Almacenado de datos en una sesión "temporal"
                $_SESSION['2fa_code'] = $codigo_2fa;
                $_SESSION['id_usuario_temp'] = $usuario['id_usuario'];
                $_SESSION['email_temp'] = $usuario['email'];
                $_SESSION['nombre_temp'] = $usuario['nom_contacto'];
                $_SESSION['rol_temp'] = $usuario['nombre_rol'];

                $smtp_server = "172.16.0.4";
                $puerto = 25;
                $socket = @fsockopen($smtp_server, $puerto, $errno, $errstr, 5);

                if (!$socket) {
                    echo json_encode(['success' => false, 'message' => "El túnel falló: $errstr"]);
                    exit();
                }

                $debug_smtp = "";
                $debug_smtp .= "1. INIT: " . fread($socket, 512) . " | ";

                fputs($socket, "HELO hivemindnet.local\r\n");
                $debug_smtp .= "2. HELO: " . fread($socket, 512) . " | ";

                fputs($socket, "MAIL FROM: <seguridad@hivemindnet.local>\r\n");
                $debug_smtp .= "3. FROM: " . fread($socket, 512) . " | ";

                fputs($socket, "RCPT TO: <empresa-b@localhost>\r\n");
                $debug_smtp .= "4. TO: " . fread($socket, 512) . " | ";

                fputs($socket, "DATA\r\n");
                $debug_smtp .= "5. DATA: " . fread($socket, 512) . " | ";

                $payload = "Subject: Código de Seguridad 2FA - HiveMindNET\r\n";
                $payload .= "From: seguridad@hivemindnet.local\r\n";
                $payload .= "To: " . $usuario['email'] . "\r\n";
                $payload .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
                $payload .= "Tu código de acceso temporal es: " . $codigo_2fa . "\r\n\r\nNo compartas este código con nadie.\r\n";
                $payload .= ".\r\n";

                fputs($socket, $payload);
                $debug_smtp .= "6. SEND: " . fread($socket, 512);

                fputs($socket, "QUIT\r\n");
                fclose($socket);

                // Paramos JS y que solicite el código
                echo json_encode(['success' => true, 'require_2fa' => true, 'message' => 'Código de 6 dígitos enviado al correo.']);
                exit();
            }
        }
        // Si falla la verificación de la contraseña o el correo no existe en la base de datos
        echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas.']);
        exit();
    } catch (Exception $e) {

        error_log("Error en el login: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
        echo json_encode(['success' => false, 'message' => 'Fallo técnico: ' . $e->getMessage()]); //DEBUG
        exit();
    }
} else {

    // Intento de acceso por GET
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit();
}