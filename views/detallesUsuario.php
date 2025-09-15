<?php
// Requiere autenticación y carga el header
require_once __DIR__ . '/../config/auth.php';
include 'layouts/header.php';

// Obtengo los datos del usuario logueado desde la sesión
$usuario_data = isset($_SESSION['usuario_data']) ? $_SESSION['usuario_data'] : [];
?>
<main class="app-main dashboard-bg">
    <?php if (isset($_GET['ok'])): ?>
        <!-- Si se ha actualizado el perfil, muestro alerta de éxito con SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        Swal.fire({
            icon: 'success',
            title: '¡Perfil actualizado!',
            text: 'Los cambios se han guardado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        </script>
    <?php endif; ?>
    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <!-- Título y subtítulo del perfil -->
                <div class="dashboard-card shadow-sm mb-4 text-center">
                    <h2 class="dashboard-hello">DETALLES DE MI PERFIL</h2>
                    <div class="dashboard-sub">Información de tu cuenta y datos personales.</div>
                </div>
                <!-- Tarjeta con los datos del usuario -->
                <div class="dashboard-card shadow-sm mb-4 p-4 text-center">
                    <div class="d-flex flex-column align-items-center gap-3 mb-3">
                        <div>
                            <!-- Foto de perfil o imagen por defecto -->
                            <?php if (!empty($usuario_data['imagen_usuario'])): ?>
                                <img src="/<?php echo htmlspecialchars($usuario_data['imagen_usuario']); ?>" class="rounded-circle" style="width:90px; height:90px; object-fit:cover; border:2px solid #825ee4;">
                            <?php else: ?>
                                <span class="user-image rounded-circle bg-secondary d-inline-block" style="width:90px; height:90px; border:2px solid #825ee4; display:inline-block;"></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <!-- Nombre, correo y rol del usuario -->
                            <div class="dashboard-card-title fs-4 mb-1">
                                <?php echo htmlspecialchars($usuario_data['nombre_usuario']); ?>
                            </div>
                            <div class="text-muted mb-1">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($usuario_data['correo_usuario']); ?>
                            </div>
                            <div class="text-muted mb-1">
                                <i class="fas fa-user-tag"></i> Rol: <?php echo htmlspecialchars($usuario_data['rol']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-card-section mt-3">
                        <!-- Botón para abrir el modal de edición de perfil -->
                        <a href="#" class="btn dashboard-btn-outline w-100 mb-2" id="btn-editar-perfil">
                            <i class="fas fa-edit"></i> Editar perfil
                        </a>
                        <!-- Botón para volver al inicio -->
                        <a href="/controllers/HomeController.php" class="btn dashboard-btn-outline w-100 mb-2">
                            <i class="fas fa-arrow-left"></i> Volver al inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal para editar el perfil del usuario -->
<div class="modal fade" id="modalEditarPerfil" tabindex="-1" aria-labelledby="modalEditarPerfilLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-user-edit me-2"></i>
              </span>
              <span class="ms-2">EDITAR PERFIL</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <?php include '_form_editar_usuario.php'; // Formulario de edición de perfil ?>
      </div>
    </div>
  </div>
</div>

<script>
// Cuando el DOM esté listo, preparo el botón para abrir el modal de edición de perfil
document.addEventListener('DOMContentLoaded', function() {
    var btnEditarPerfil = document.getElementById('btn-editar-perfil');
    if (btnEditarPerfil) {
        btnEditarPerfil.addEventListener('click', function(e) {
            e.preventDefault();
            var modal = new bootstrap.Modal(document.getElementById('modalEditarPerfil'));
            modal.show();
        });
    }
});
</script>
<?php 
// Incluyo el footer común de la web
include_once 'layouts/footer.php'; 
?>