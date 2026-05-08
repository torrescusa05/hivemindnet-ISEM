<?php
if (!isset($_SESSION['logueado']) || strtolower($_SESSION['rol']) !== 'administrador')
  exit('Acceso denegado');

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
      $email = $_POST['email'] ?? '';
      $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
      $empresa = $_POST['empresa'] ?? '';
      $nom_contacto = $_POST['nom_contacto'] ?? '';
      $tfno = $_POST['tfno'] ?? '';
      $id_rol = $_POST['id_rol'] ?? 2;

      $stmt = $conn->prepare("INSERT INTO usuarios (email, password, empresa, nom_contacto, tfno) VALUES (?, ?, ?, ?, ?)");
      if ($stmt->execute([$email, $password, $empresa, $nom_contacto, $tfno])) {
        $nuevo_id = $conn->lastInsertId();
        $stmtRol = $conn->prepare("INSERT INTO rol_usu (id_usuario, id_rol) VALUES (?, ?)");
        $stmtRol->execute([$nuevo_id, $id_rol]);
        $mensaje = "Usuario creado exitosamente.";
      }

    } elseif ($accion === 'editar') {
      $id = $_POST['id_usuario'];
      $email = $_POST['email'] ?? '';
      $empresa = $_POST['empresa'] ?? '';
      $nom_contacto = $_POST['nom_contacto'] ?? '';
      $tfno = $_POST['tfno'] ?? '';
      $id_rol = $_POST['id_rol'] ?? 2;

      // Actualizar usuario
      $stmt = $conn->prepare("UPDATE usuarios SET email = ?, empresa = ?, nom_contacto = ?, tfno = ? WHERE id_usuario = ?");
      $stmt->execute([$email, $empresa, $nom_contacto, $tfno, $id]);

      // Actualizar rol
      $stmtRol = $conn->prepare("UPDATE rol_usu SET id_rol = ? WHERE id_usuario = ?");
      $stmtRol->execute([$id_rol, $id]);

      $mensaje = "Usuario actualizado exitosamente.";

    } elseif ($accion === 'eliminar') {
      $id = $_POST['id_usuario'];
      $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
      if ($stmt->execute([$id])) {
        $mensaje = "Usuario eliminado exitosamente.";
      }
    }
  }

  // Obtener roles para los select
  $stmtRoles = $conn->query("SELECT * FROM roles");
  $roles = $stmtRoles->fetchAll();

  // Obtener todos los usuarios con su rol
  $stmtUsers = $conn->query("SELECT u.*, r.nombre as nombre_rol, r.id_rol FROM usuarios u 
                              LEFT JOIN rol_usu ru ON u.id_usuario = ru.id_usuario 
                              LEFT JOIN roles r ON ru.id_rol = r.id_rol 
                              ORDER BY u.id_usuario DESC");
  $usuarios = $stmtUsers->fetchAll();

} catch (Exception $e) {
  $error = "Error de base de datos: " . $e->getMessage();
}
?>

<div class="panel-container fade-in-up">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-people text-primary me-2"></i> Gestión de Usuarios</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario" onclick="prepararCrear()">
      <i class="bi bi-person-plus me-1"></i> Añadir Usuario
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
          <th>Email</th>
          <th>Empresa</th>
          <th>Teléfono</th>
          <th>Rol</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td>#<?= $u['id_usuario'] ?></td>
            <td><?= htmlspecialchars($u['nom_contacto']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['empresa']) ?></td>
            <td><?= htmlspecialchars($u['tfno']) ?></td>
            <td><span
                class="badge bg-<?= strtolower($u['nombre_rol']) == 'administrador' ? 'danger' : 'info' ?>"><?= htmlspecialchars($u['nombre_rol']) ?></span>
            </td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-warning me-1" onclick='prepararEditar(<?= json_encode($u) ?>)'
                data-bs-toggle="modal" data-bs-target="#modalUsuario">
                <i class="bi bi-pencil"></i>
              </button>
              <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): // No dejarse eliminar a si mismo ?>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                  <input type="hidden" name="accion" value="eliminar">
                  <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($usuarios)): ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-secondary">No hay usuarios registrados.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Añadir/Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content text-white">
      <form method="POST">
        <div class="modal-header border-secondary">
          <h5 class="modal-title" id="modalTitle">Añadir Usuario</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="accion" id="formAccion" value="crear">
          <input type="hidden" name="id_usuario" id="formIdUsuario" value="">

          <div class="mb-3">
            <label class="form-label">Nombre de Contacto</label>
            <input type="text" name="nom_contacto" id="formNomContacto" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="formEmail" class="form-control" required>
          </div>
          <div class="mb-3" id="groupPassword">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" id="formPassword" class="form-control" required>
            <small class="text-secondary">En edición no se modifica desde aquí por seguridad.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Empresa</label>
            <input type="text" name="empresa" id="formEmpresa" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="tfno" id="formTfno" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="id_rol" id="formRol" class="form-select" required>
              <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar Usuario</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function prepararCrear() {
    document.getElementById('modalTitle').textContent = 'Añadir Usuario';
    document.getElementById('formAccion').value = 'crear';
    document.getElementById('formIdUsuario').value = '';
    document.getElementById('formNomContacto').value = '';
    document.getElementById('formEmail').value = '';
    document.getElementById('formEmpresa').value = '';
    document.getElementById('formTfno').value = '';
    document.getElementById('formRol').value = '2'; // Default

    document.getElementById('groupPassword').style.display = 'block';
    document.getElementById('formPassword').required = true;
    document.getElementById('btnGuardar').textContent = 'Crear Usuario';
  }

  function prepararEditar(usuario) {
    document.getElementById('modalTitle').textContent = 'Editar Usuario #' + usuario.id_usuario;
    document.getElementById('formAccion').value = 'editar';
    document.getElementById('formIdUsuario').value = usuario.id_usuario;
    document.getElementById('formNomContacto').value = usuario.nom_contacto;
    document.getElementById('formEmail').value = usuario.email;
    document.getElementById('formEmpresa').value = usuario.empresa;
    document.getElementById('formTfno').value = usuario.tfno;
    document.getElementById('formRol').value = usuario.id_rol;

    document.getElementById('groupPassword').style.display = 'none';
    document.getElementById('formPassword').required = false;
    document.getElementById('btnGuardar').textContent = 'Guardar Cambios';
  }
</script>