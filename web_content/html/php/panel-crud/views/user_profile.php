<?php
if (!isset($_SESSION['logueado']) || strtolower($_SESSION['rol']) === 'administrador') exit('Acceso denegado');

require_once '/var/www/config/DatabaseService.php';

$mensaje = '';
$error = '';
$usuario = [];

try {
    $db = new DatabaseService();
    $conn = $db->getConnection();
    $id_usuario = $_SESSION['id_usuario'];

    // Actualizar perfil
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_contacto = trim($_POST['nom_contacto'] ?? '');
        $empresa = trim($_POST['empresa'] ?? '');
        $tfno = trim($_POST['tfno'] ?? '');

        if (empty($nom_contacto)) {
            $error = "El nombre de contacto es obligatorio.";
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET nom_contacto = ?, empresa = ?, tfno = ? WHERE id_usuario = ?");
            if ($stmt->execute([$nom_contacto, $empresa, $tfno, $id_usuario])) {
                $mensaje = "Perfil actualizado con éxito.";
                $_SESSION['nombre'] = $nom_contacto; // Actualizar sesión
            }
        }
    }

    // Obtener datos actuales
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();

} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}
?>

<div class="panel-container fade-in-up" style="max-width: 800px; margin: 0 auto;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-person-gear text-info me-2"></i> Mi Perfil</h2>
  </div>

  <?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i> <?= htmlspecialchars($mensaje) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i> <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="card bg-dark border-secondary" style="background: rgba(0,0,0,0.4) !important;">
    <div class="card-body p-4">
      <form method="POST">
        <div class="row mb-4">
          <div class="col-md-6 mb-3 mb-md-0">
            <label class="form-label text-secondary">Correo Electrónico (Solo Lectura)</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" disabled readonly style="background: rgba(255,255,255,0.05); cursor: not-allowed;">
            <small class="text-muted mt-1 d-block">Por seguridad, contacte al soporte para cambiar el email.</small>
          </div>
          <div class="col-md-6">
            <label class="form-label text-secondary">API Key (Solo Lectura)</label>
            <input type="text" class="form-control text-warning font-monospace" value="<?= htmlspecialchars($usuario['api_key'] ?? '') ?>" disabled readonly style="background: rgba(255,255,255,0.05); cursor: copy;" onclick="navigator.clipboard.writeText(this.value); alert('API Key copiada al portapapeles');" title="Click para copiar">
            <small class="text-muted mt-1 d-block">Utilizada por el Honeypot para reportar ataques.</small>
          </div>
        </div>

        <hr class="border-secondary mb-4">

        <h5 class="text-white mb-3">Datos Personales</h5>
        
        <div class="mb-3">
          <label class="form-label text-white">Nombre de Contacto <span class="text-danger">*</span></label>
          <input type="text" name="nom_contacto" class="form-control" value="<?= htmlspecialchars($usuario['nom_contacto'] ?? '') ?>" required>
        </div>

        <div class="row mb-4">
          <div class="col-md-6 mb-3 mb-md-0">
            <label class="form-label text-white">Empresa / Organización</label>
            <input type="text" name="empresa" class="form-control" value="<?= htmlspecialchars($usuario['empresa'] ?? '') ?>" placeholder="Ej. ACME Corp">
          </div>
          <div class="col-md-6">
            <label class="form-label text-white">Teléfono de Contacto</label>
            <input type="text" name="tfno" class="form-control" value="<?= htmlspecialchars($usuario['tfno'] ?? '') ?>" placeholder="+34 600 000 000">
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button type="submit" class="btn btn-info px-4 py-2 text-dark fw-bold">
            <i class="bi bi-save me-1"></i> Guardar Cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
