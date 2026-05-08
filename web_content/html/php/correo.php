<?php
session_start();

// Esta ruta debe coincidir con donde termina tu volumen en el servidor WEB
$carpeta_new = "/var/www/html/correos_cliente/new";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiveMindNET - Interceptor 2FA</title>

    <!-- Logo -->
    <link rel="icon" href="../img/logo.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css?v=1.1">

    <style>
        .auth-container {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
        }

        .pin-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 217, 0, 0.3);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }

        .pin-number {
            font-size: 3rem;
            color: white;
            letter-spacing: 15px;
            font-weight: 800;
            text-shadow: 0 0 10px rgba(255, 217, 0, 0.5);
        }
    </style>
</head>

<body>

    <!-- Sección principal -->
    <section class="d-flex align-items-center justify-content-center" style="min-height: 100vh; position: relative;">
        <div class="hero-glow" style="top: 50%;"></div>

        <div class="container relative z-1">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="auth-container fade-in-up text-center">

                        <div class="mb-4">
                            <img src="../img/logo.png" alt="Logo" width="60" class="mb-3">
                            <h3 class="fw-bold text-white">Interceptor 2FA</h3>
                            <p class="text-secondary">Buzón de la empresa simulado</p>
                        </div>

                        <?php
                        if (!is_dir($carpeta_new)) {
                            echo "<div class='alert alert-danger'>Error: No encuentro la carpeta 'new'. Revisa el volumen de Docker.<br><small>Buscando en: <b>$carpeta_new</b></small></div>";
                        } else {
                            $archivos = array_diff(scandir($carpeta_new, SCANDIR_SORT_DESCENDING), array('..', '.'));

                            if (empty($archivos)) {
                                echo "<div class='alert alert-warning text-center' style='background: rgba(255,193,7,0.1); color: #ffc107; border: 1px solid rgba(255,193,7,0.3);'>El buzón está vacío.<br>Intenta loguearte en la web principal para generar un correo de seguridad.</div>";
                            } else {
                                // Leemos el archivo que acabas de encontrar
                                $ultimo_mail = $carpeta_new . '/' . reset($archivos);
                                $contenido = file_get_contents($ultimo_mail);

                                if (preg_match('/temporal es: (\d{6})/', $contenido, $matches)) {
                                    $pin = $matches[1];
                                    echo "<div class='pin-box mb-4'>";
                                    echo "<h5 class='text-warning fw-bold mb-3'>PIN DE SEGURIDAD RECIBIDO</h5>";
                                    echo "<div class='pin-number'>$pin</div>";
                                    echo "</div>";
                                } else {
                                    echo "<div class='alert alert-info'>Correo detectado pero no se ha encontrado el PIN.</div>";
                                    echo "<pre class='text-start text-success' style='background: #000; padding: 15px; border-radius: 8px; font-size: 0.8rem; overflow-x: auto;'>" . htmlspecialchars($contenido) . "</pre>";
                                }
                            }
                        }
                        ?>

                        <button onclick="window.location.reload()"
                            class="btn btn-custom w-100 mt-2 d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-clockwise me-2" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z" />
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z" />
                            </svg>
                            Actualizar Buzón
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Animación básica -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('.fade-in-up').forEach(element => {
                // En login.html usa IntersectionObserver, aquí podemos simplemente forzarlo si no hay scroll
                setTimeout(() => element.classList.add('visible'), 100);
            });
        });
    </script>
</body>

</html>