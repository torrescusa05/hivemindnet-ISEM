<?php
if (!isset($_SESSION['logueado']) || strtolower($_SESSION['rol']) === 'administrador') exit('Acceso denegado');

require_once '/var/www/config/DatabaseService.php';

$error = '';
$logs = [];

try {
    $db = new DatabaseService();
    $conn = $db->getConnection();
    $id_usuario = $_SESSION['id_usuario'];

    // Obtener los logs del usuario
    $stmt = $conn->prepare("SELECT * FROM logs_honeypots WHERE id_usuario = ? ORDER BY timestamp DESC LIMIT 50");
    $stmt->execute([$id_usuario]);
    $logs = $stmt->fetchAll();

} catch (Exception $e) {
    $error = "Error al cargar los datos: " . $e->getMessage();
}
?>

<div class="panel-container fade-in-up">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-shield-lock text-success me-2"></i> Mis Honeypots</h2>
    <span class="badge bg-success fs-6">Activo</span>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card bg-dark border-secondary h-100" style="background: rgba(0,0,0,0.4) !important;">
        <div class="card-body text-center py-4">
          <h1 class="display-4 text-warning fw-bold"><?= count($logs) ?></h1>
          <p class="card-text text-secondary mb-0">Intentos de ataque registrados (Últimos 50)</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-8">
      <div class="card bg-dark border-secondary h-100" style="background: rgba(0,0,0,0.4) !important;">
        <div class="card-body">
          <h5 class="card-title text-white mb-3">Información del Nodo</h5>
          <p class="text-secondary mb-1"><strong>Tipo:</strong> Cowrie SSH/Telnet</p>
          <p class="text-secondary mb-1"><strong>Estado:</strong> Recopilando datos en tiempo real</p>
          <p class="text-secondary mb-0"><strong>Último registro:</strong> <?= !empty($logs) ? $logs[0]['timestamp'] : 'Ninguno' ?></p>
        </div>
      </div>
    </div>
  </div>

  <h4 class="fw-bold mb-3 text-white"><i class="bi bi-list-columns-reverse text-info me-2"></i> Registro de Actividad</h4>
  
  <div class="table-responsive">
    <table class="table table-dark-custom table-hover align-middle">
      <thead>
        <tr>
          <th>Fecha/Hora</th>
          <th>IP Atacante</th>
          <th>Usuario/Clave SSH</th>
          <th>Comandos Ejecutados</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td class="text-nowrap text-secondary"><?= htmlspecialchars($log['timestamp']) ?></td>
          <td class="fw-bold text-danger"><?= htmlspecialchars($log['ip_atacante']) ?></td>
          <td>
            <span class="text-info"><?= htmlspecialchars($log['usuario_usado']) ?></span> / 
            <span class="text-warning"><?= htmlspecialchars($log['password_usada']) ?></span>
          </td>
          <td>
            <?php 
              $comandos = htmlspecialchars($log['comandos_ejecutados'] ?? '');
              if (empty($comandos)) {
                  echo "<span class='text-muted fst-italic'>Sin comandos interactivos</span>";
              } else {
                  // Reemplazar los ' | ' por saltos de línea visuales
                  $cmds = explode(' | ', $comandos);
                  foreach ($cmds as $c) {
                      if (trim($c) !== '') echo "<code>" . trim($c) . "</code><br>";
                  }
              }
            ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($logs)): ?>
        <tr>
          <td colspan="4" class="text-center py-5 text-secondary">
            <i class="bi bi-shield-check fs-1 d-block mb-3 text-success"></i>
            Aún no hay ataques registrados en tu Honeypot. ¡Tu red está segura!
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
