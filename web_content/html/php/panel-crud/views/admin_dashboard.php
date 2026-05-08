<?php
if (!isset($_SESSION['logueado']) || strtolower($_SESSION['rol']) !== 'administrador') exit('Acceso denegado');
?>
<div class="panel-container fade-in-up">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-speedometer2 text-warning me-2"></i> Dashboard Administrador</h2>
  </div>
  
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card bg-dark border-secondary h-100" style="background: rgba(0,0,0,0.4) !important;">
        <div class="card-body text-center py-5">
          <i class="bi bi-people fs-1 text-primary mb-3"></i>
          <h4 class="card-title text-white">Gestión de Usuarios</h4>
          <p class="card-text text-secondary">Añadir, editar o eliminar usuarios y administradores.</p>
          <a href="?view=usuarios" class="btn btn-outline-primary mt-3">Ir a Usuarios</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card bg-dark border-secondary h-100" style="background: rgba(0,0,0,0.4) !important;">
        <div class="card-body text-center py-5">
          <i class="bi bi-tags fs-1 text-warning mb-3"></i>
          <h4 class="card-title text-white">Gestión de Planes</h4>
          <p class="card-text text-secondary">Crear nuevos planes de suscripción y ajustar precios.</p>
          <a href="?view=planes" class="btn btn-outline-warning mt-3">Ir a Planes</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card bg-dark border-secondary h-100" style="background: rgba(0,0,0,0.4) !important;">
        <div class="card-body text-center py-5">
          <i class="bi bi-activity fs-1 text-success mb-3"></i>
          <h4 class="card-title text-white">Estado del Sistema</h4>
          <p class="card-text text-secondary">Monitorizar ataques globales registrados en la BD.</p>
          <button class="btn btn-outline-success mt-3" disabled>Próximamente</button>
        </div>
      </div>
    </div>
  </div>
</div>
