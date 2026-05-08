<?php
// Evitar acceso directo
if (!isset($_SESSION['logueado'])) {
    exit('Acceso denegado');
}
$rol = $_SESSION['rol'] ?? 'Usuario';
$nombre = $_SESSION['nombre'] ?? (isset($_SESSION['email']) ? explode('@', $_SESSION['email'])[0] : 'Usuario');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HiveMindNET - Panel de Control</title>

  <!-- Logo -->
  <link rel="icon" href="../../img/logo.png">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS Principal del sitio -->
  <link rel="stylesheet" href="../../css/style.css?v=1.1">

  <!-- Iconos de Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background-color: var(--primary-bg, #0B0F19);
      color: white;
    }
    
    .panel-container {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(10px);
      margin-top: 2rem;
      margin-bottom: 2rem;
    }

    .table-dark-custom {
      background: rgba(0, 0, 0, 0.3);
      color: white;
      border-radius: 10px;
      overflow: hidden;
    }

    .table-dark-custom th {
      background: rgba(255, 255, 255, 0.05);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--secondary-color, #fbbf24);
      font-weight: 600;
    }

    .table-dark-custom td {
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      background: transparent;
      color: #E2E8F0;
      vertical-align: middle;
    }
    
    .table-dark-custom tr:hover td {
      background: rgba(255, 255, 255, 0.02);
    }

    /* Sobrescribir input y modal para tema oscuro */
    .form-control, .form-select {
      background: rgba(0, 0, 0, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: white;
    }
    .form-control:focus, .form-select:focus {
      background: rgba(0, 0, 0, 0.8);
      border-color: var(--secondary-color, #fbbf24);
      color: white;
      box-shadow: 0 0 0 0.25rem rgba(255, 217, 0, 0.25);
    }
    .modal-content {
      background-color: #1E293B;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .modal-header {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .modal-footer {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
  </style>
</head>

<body>

  <!-- Menú de navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-3" style="background: rgba(11, 15, 25, 0.95) !important; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
      <a class="navbar-brand fs-3" href="../../index.html"><img src="../../img/titulo.png" alt="HiveMindNET"></a>
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <?php if (strtolower($rol) === 'administrador'): ?>
            <li class="nav-item"><a class="nav-link <?= ($_GET['view'] ?? '') === 'dashboard' ? 'active' : '' ?>" href="?view=dashboard">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link <?= ($_GET['view'] ?? '') === 'usuarios' ? 'active' : '' ?>" href="?view=usuarios">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link <?= ($_GET['view'] ?? '') === 'planes' ? 'active' : '' ?>" href="?view=planes">Planes</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link <?= ($_GET['view'] ?? '') === 'dashboard' ? 'active' : '' ?>" href="?view=dashboard">Mis Honeypots</a></li>
            <li class="nav-item"><a class="nav-link <?= ($_GET['view'] ?? '') === 'profile' ? 'active' : '' ?>" href="?view=profile">Mi Perfil</a></li>
          <?php endif; ?>
        </ul>
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item me-3 text-secondary">
            <i class="bi bi-person-circle me-1"></i> Hola, <b><?= htmlspecialchars($nombre) ?></b> <span class="badge bg-secondary ms-1"><?= htmlspecialchars($rol) ?></span>
          </li>
          <li class="nav-item mt-3 mt-lg-0">
            <a class="btn btn-outline-danger px-4 py-2 w-100" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Efecto visual de fondo -->
  <div class="hero-glow" style="top: 20%; left: 10%; opacity: 0.5;"></div>
  
  <div class="container relative z-1" style="min-height: 80vh;">
