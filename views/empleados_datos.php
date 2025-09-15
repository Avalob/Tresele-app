<?php 
require_once __DIR__ . '/../config/auth.php';
// Incluyo el header común de la web
include 'layouts/header.php'; 
?>

<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Tarjeta de título y subtítulo del panel de empleados -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                            <i class="bi bi-person-badge me-2" style="font-size:1.4rem; color:#176B87;"></i>
                            EMPLEADOS
                            <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Panel de administración</span>
                        </h2>
                    </div>
                </div>
                <!-- Listado de empleados en tarjetas -->
                <div class="row g-4">
                    <?php foreach ($empleados as $empleado): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="dashboard-card shadow-sm h-100 p-4 d-flex flex-column align-items-center" style="border-radius: 16px; background: #f8fafc;">
                                <div class="mb-3">
                                    <?php
                                    // Selecciono la foto del empleado o una imagen por defecto si no tiene
                                    $foto = !empty($empleado['imagen_usuario']) && file_exists($_SERVER['DOCUMENT_ROOT'].'/'.$empleado['imagen_usuario'])
                                        ? '/'.$empleado['imagen_usuario']
                                        : '/assets/img/user-default.png';
                                    ?>
                                    <img src="<?= htmlspecialchars($foto) ?>"
                                         alt="Foto de <?= htmlspecialchars($empleado['nombre_usuario']) ?>"
                                         class="rounded-circle"
                                         style="width:90px; height:90px; object-fit:cover; border:3px solid #825ee4; background:#fff;">
                                </div>
                                <!-- Nombre del empleado -->
                                <h5 class="dashboard-hello mb-1" style="font-size:1.2rem; color:#23263b;">
                                    <?= htmlspecialchars($empleado['nombre_usuario']) ?>
                                </h5>
                                <!-- Rol del empleado -->
                                <div class="dashboard-sub mb-2" style="color:#888;">
                                    <?= htmlspecialchars($empleado['rol']) ?>
                                </div>
                                <!-- Correo del empleado -->
                                <div class="w-100 text-center">
                                    <div class="dashboard-label mb-1" style="font-size:0.95rem;">
                                        <i class="bi bi-envelope me-1"></i>
                                        <span style="color:#176B87;"><?= htmlspecialchars($empleado['correo_usuario']) ?></span>
                                    </div>
                                    <div class="dashboard-label mb-1" style="font-size:0.95rem;">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Última conexión: 
                                        <span style="color:#176B87;">
                                            <?= !empty($empleado['ultima_conexion']) ? date('d/m/Y H:i', strtotime($empleado['ultima_conexion'])) : 'Nunca' ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <!-- Si no hay empleados, muestro mensaje -->
                    <?php if (empty($empleados)): ?>
                        <div class="col-12">
                            <div class="dashboard-card shadow-sm p-4 text-center text-muted">
                                No hay empleados registrados.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php 
// Incluyo el footer común de la web
include 'layouts/footer.php'; 
?>