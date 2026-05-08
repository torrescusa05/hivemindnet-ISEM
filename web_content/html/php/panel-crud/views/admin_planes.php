<?php
if (!isset($_SESSION['logueado']) || strtolower($_SESSION['rol']) !== 'administrador') exit('Acceso denegado');

require_once '/var/www/config/DatabaseService.php';

$mensaje = '';
$error = '';

try {
    $db = new DatabaseService();
    $conn = $db->getConnection();

    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';

        if ($accion === 'crear') {
            $nombre = $_POST['nombre'] ?? '';
            $precio_men = $_POST['precio_men'] ?? 0.0;
            $max_honeypots = $_POST['max_honeypots'] ?? 1;
            $retencion_logs = $_POST['retencion_logs'] ?? 30;
            $tipo_soporte = $_POST['tipo_soporte'] ?? 'Básico';
            $caracteristicas = $_POST['caracteristicas'] ?? '';

            $stmt = $conn->prepare("INSERT INTO planes (nombre, precio_men, max_honeypots, retencion_logs, tipo_soporte, caracteristicas) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$nombre, $precio_men, $max_honeypots, $retencion_logs, $tipo_soporte, $caracteristicas])) {
                $mensaje = "Plan creado exitosamente.";
            }

        } elseif ($accion === 'editar') {
            $id = $_POST['id_plan'];
            $nombre = $_POST['nombre'] ?? '';
            $precio_men = $_POST['precio_men'] ?? 0.0;
            $max_honeypots = $_POST['max_honeypots'] ?? 1;
            $retencion_logs = $_POST['retencion_logs'] ?? 30;
            $tipo_soporte = $_POST['tipo_soporte'] ?? 'Básico';
            $caracteristicas = $_POST['caracteristicas'] ?? '';

            $stmt = $conn->prepare("UPDATE planes SET nombre = ?, precio_men = ?, max_honeypots = ?, retencion_logs = ?, tipo_soporte = ?, caracteristicas = ? WHERE id_plan = ?");
            if ($stmt->execute([$nombre, $precio_men, $max_honeypots, $retencion_logs, $tipo_soporte, $caracteristicas, $id])) {
                $mensaje = "Plan actualizado exitosamente.";
            }

        } elseif ($accion === 'eliminar') {
            $id = $_POST['id_plan'];
            $stmt = $conn->prepare("DELETE FROM planes WHERE id_plan = ?");
            if ($stmt->execute([$id])) {
                $mensaje = "Plan eliminado exitosamente.";
            }
        }
    }

    $stmtPlanes = $conn->query("SELECT * FROM planes ORDER BY precio_men ASC");
    $planes = $stmtPlanes->fetchAll();

} catch (Exception $e) {
    $error = "Error de base de datos: " . $e->getMessage();
}
?>

<div class="panel-container fade-in-up">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-tags text-warning me-2"></i> Gestión de Planes</h2>
    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalPlan" onclick="prepararCrear()">
      <i class="bi bi-plus-lg me-1"></i> Añadir Plan
    </button>
  </div>

  <?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($mensaje) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-dark-custom table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Precio/mes</th>
          <th>Honeypots Máx</th>
          <th>Retención (días)</th>
          <th>Soporte</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($planes as $p): ?>
        <tr>
          <td>#<?= $p['id_plan'] ?></td>
          <td class="fw-bold text-white"><?= htmlspecialchars($p['nombre']) ?></td>
          <td><?= number_format($p['precio_men'], 2) ?> €</td>
          <td><?= $p['max_honeypots'] ?></td>
          <td><?= $p['retencion_logs'] ?></td>
          <td><span class="badge bg-secondary"><?= htmlspecialchars($p['tipo_soporte']) ?></span></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-info me-1" onclick='prepararEditar(<?= json_encode($p) ?>)' data-bs-toggle="modal" data-bs-target="#modalPlan">
              <i class="bi bi-pencil"></i>
            </button>
            <form method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este plan? Afectará a las suscripciones activas.');">
              <input type="hidden" name="accion" value="eliminar">
              <input type="hidden" name="id_plan" value="<?= $p['id_plan'] ?>">
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($planes)): ?>
        <tr><td colspan="7" class="text-center py-4 text-secondary">No hay planes registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Añadir/Editar Plan -->
<div class="modal fade" id="modalPlan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content text-white">
      <form method="POST">
        <div class="modal-header border-secondary">
          <h5 class="modal-title" id="modalTitle">Añadir Plan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="accion" id="formAccion" value="crear">
          <input type="hidden" name="id_plan" id="formIdPlan" value="">

          <div class="mb-3">
            <label class="form-label">Nombre del Plan</label>
            <input type="text" name="nombre" id="formNombre" class="form-control" required>
          </div>
          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Precio/mes (€)</label>
              <input type="number" step="0.01" name="precio_men" id="formPrecio" class="form-control" required>
            </div>
            <div class="col">
              <label class="form-label">Máx. Honeypots</label>
              <input type="number" name="max_honeypots" id="formMaxH" class="form-control" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Retención Logs (días)</label>
              <input type="number" name="retencion_logs" id="formRetencion" class="form-control" required>
            </div>
            <div class="col">
              <label class="form-label">Tipo de Soporte</label>
              <input type="text" name="tipo_soporte" id="formSoporte" class="form-control" placeholder="Ej: Básico, 24/7" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Características (separadas por saltos de línea)</label>
            <textarea name="caracteristicas" id="formCaracteristicas" class="form-control" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning" id="btnGuardar">Guardar Plan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function prepararCrear() {
    document.getElementById('modalTitle').textContent = 'Añadir Plan';
    document.getElementById('formAccion').value = 'crear';
    document.getElementById('formIdPlan').value = '';
    document.getElementById('formNombre').value = '';
    document.getElementById('formPrecio').value = '0.00';
    document.getElementById('formMaxH').value = '1';
    document.getElementById('formRetencion').value = '30';
    document.getElementById('formSoporte').value = 'Básico';
    document.getElementById('formCaracteristicas').value = '';
    document.getElementById('btnGuardar').textContent = 'Crear Plan';
}

function prepararEditar(plan) {
    document.getElementById('modalTitle').textContent = 'Editar Plan #' + plan.id_plan;
    document.getElementById('formAccion').value = 'editar';
    document.getElementById('formIdPlan').value = plan.id_plan;
    document.getElementById('formNombre').value = plan.nombre;
    document.getElementById('formPrecio').value = plan.precio_men;
    document.getElementById('formMaxH').value = plan.max_honeypots;
    document.getElementById('formRetencion').value = plan.retencion_logs;
    document.getElementById('formSoporte').value = plan.tipo_soporte;
    document.getElementById('formCaracteristicas').value = plan.caracteristicas;
    document.getElementById('btnGuardar').textContent = 'Guardar Cambios';
}
</script>
