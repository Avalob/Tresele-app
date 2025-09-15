<?php
function mes_espanol($fecha) {
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    $mes = (int)date('n', strtotime($fecha));
    $anio = date('Y', strtotime($fecha));
    return $meses[$mes] . ' ' . $anio;
}
?>
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Cabecera y nombre -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-user-graduate me-2" style="font-size:1.4rem; color:#176B87;"></i>
                                ALUMNO
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Escuela</span>
                            </h2>
                            <a href="/controllers/AlumnosController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver a la lista</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.2rem; font-weight:500; color:#176B87; white-space:nowrap;">
                                <?= htmlspecialchars($alumno['nombre_completo'] ?? 'Sin alumno'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Datos básicos y botones -->
                <div class="dashboard-card shadow-sm mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-8 mb-2">
                            <span class="dashboard-label">DNI:</span>
                            <span class="dashboard-value"><?= htmlspecialchars($alumno['dni'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Correo:</span>
                            <span class="dashboard-value"><?= htmlspecialchars($alumno['correo'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Dirección:</span>
                            <span class="dashboard-value"><?= htmlspecialchars($alumno['direccion'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Teléfono:</span>
                            <span class="dashboard-value"><?= htmlspecialchars($alumno['telefono'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-value">
                                <?php if (!isset($alumno['activo']) || $alumno['activo']): ?>
                                    <span style="color:#198754; font-weight:600;">Activo</span>
                                <?php else: ?>
                                    <span style="color:#dc3545; font-weight:600;">No activo</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="col-md-4 mb-2 d-flex gap-2 justify-content-md-end flex-wrap mt-3 mt-md-0">
                            <a href="#" class="btn dashboard-btn-primary btn-editar-alumno"
                               data-id="<?= $alumno['id']; ?>">
                                <i class="fas fa-pen me-1"></i>
                                Editar
                            </a>
                            <a href="#" class="btn dashboard-btn-primary btn-comprar-clases"
                               data-id="<?= $alumno['id']; ?>">
                                <i class="bi bi-plus-circle"></i>
                                Comprar clases
                            </a>
                            <a href="#" class="btn dashboard-btn-primary btn-eliminar-alumno"
                               data-href="/controllers/AlumnosController.php?action=delete&id=<?= $alumno['id']; ?>">
                                <i class="fas fa-trash-alt me-1"></i>
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <!-- Matrículas -->
                    <div class="col-lg-7 col-md-7">
                        <div class="caja-secundaria">
                            <div class="d-flex align-items-center mb-2">
                                <div class="icono-caja">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>
                                <button class="btn btn-link p-0 fw-semibold text-decoration-none d-flex align-items-center"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseClasesCompradas"
                                    aria-expanded="false"
                                    aria-controls="collapseClasesCompradas"
                                    id="btnClasesCompradas">
                                    <span class="titulo-caja">Clases compradas</span>
                                    <i class="bi bi-chevron-down ms-2 transition-chevron" style="transition: transform 0.3s;"></i>
                                </button>
                            </div>
                            <div class="collapse" id="collapseClasesCompradas">
                                <?php if (!empty($matriculas)): ?>
                                    <?php foreach ($matriculas as $m): ?>
                                        <div class="producto-mini-caja d-flex justify-content-between align-items-center mb-3 p-3" style="border: 1px solid #e3e6f0; border-radius: 10px; background: #f8fafc;">
                                            <div class="info">
                                                <div style="font-weight:500; font-size:14px;">
                                                    <?= mes_espanol($m['mes']) ?> - <?= htmlspecialchars($m['dia']) ?> <?= htmlspecialchars($m['franja']) ?>
                                                </div>
                                                <div style="font-size:12px; color:#888;">
                                                    Clases compradas: <b><?= $m['clases_compradas'] ?></b> | Usadas: <b><?= $m['clases_usadas'] ?></b>
                                                    | 
                                                    <?php if ($m['pagado']): ?>
                                                        <span style="color:#198754; font-weight:600;">Pagado</span>
                                                    <?php else: ?>
                                                        <span style="color:#dc3545; font-weight:600;">No pagado</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="#" 
                                                   class="btn btn-link btn-sm p-0 m-0 text-primary btn-editar-clases-compradas"
                                                   data-id="<?= $m['id'] ?>"
                                                   title="Editar clases compradas">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <button type="button"
                                                    class="btn btn-link btn-sm p-0 m-0 text-danger btn-eliminar-matricula"
                                                    data-id="<?= $m['id'] ?>"
                                                    title="Eliminar matrícula"
                                                    style="margin-left: 8px;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="dashboard-value text-muted">Sin matrículas registradas.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- Asistencias -->
                    <div class="col-lg-5 col-md-5">
                        <div class="caja-secundaria">
                            <div class="d-flex align-items-center mb-2">
                                <div class="icono-caja">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <button class="btn btn-link p-0 fw-semibold text-decoration-none d-flex align-items-center"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseAsistencias"
                                    aria-expanded="false"
                                    aria-controls="collapseAsistencias"
                                    id="btnAsistencias">
                                    <span class="titulo-caja">Asistencias</span>
                                    <i class="bi bi-chevron-down ms-2 transition-chevron" style="transition: transform 0.3s;"></i>
                                </button>
                            </div>
                            <div class="collapse" id="collapseAsistencias">
                                <?php if (!empty($asistencias)): ?>
                                    <?php foreach ($asistencias as $a): ?>
                                        <div class="cita-mini" style="background: #ffff; border: 1px solid #e3e6f0; border-radius: 10px; margin-bottom: 12px; padding: 12px;">
                                            <div class="info">
                                                <div style="font-weight:500; font-size:14px;">
                                                    <?= htmlspecialchars($a['fecha']) ?> - <?= htmlspecialchars($a['dia']) ?> <?= htmlspecialchars($a['franja']) ?>
                                                </div>
                                                <div style="font-size:12px;">
                                                    <?php if ($a['recuperacion']): ?>
                                                        <span style="color:#fff; background:#f0ad4e; font-weight:600; border-radius:6px; padding:2px 8px;">Recuperación</span>
                                                    <?php else: ?>
                                                        <span style="color:#198754; background:#eafaf1; font-weight:600; border-radius:6px; padding:2px 8px;">Clase normal</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="dashboard-value text-muted">Sin asistencias registradas.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal para inscribir (matricular) alumno -->
<div class="modal fade" id="modalInscribirAlumno" tabindex="-1" aria-labelledby="modalInscribirAlumnoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-user-plus me-2"></i>
              </span>
              <span class="ms-2">INSCRIBIR / MATRICULAR ALUMNO</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Modal Editar Alumno -->
<div class="modal fade" id="modalEditarAlumno" tabindex="-1" aria-labelledby="modalEditarAlumnoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-user-edit me-2"></i>
              </span>
              <span class="ms-2">EDITAR ALUMNO</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Modal Editar Clases Compradas -->
<div class="modal fade" id="modalEditarClasesCompradas" tabindex="-1" aria-labelledby="modalEditarClasesCompradasLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="bi bi-journal-bookmark me-2"></i>
              </span>
              <span class="ms-2">EDITAR CLASES COMPRADAS</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Botón Editar Alumno (abre modal y carga formulario por AJAX)
    document.querySelectorAll('.btn-editar-alumno').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var alumnoId = this.getAttribute('data-id');
            fetch('/controllers/AlumnosController.php?action=edit&id=' + alumnoId + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarAlumno .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarAlumno'));
                    modal.show();
                });
        });
    });

    // Botón Comprar Clases (abre modal y carga formulario por AJAX)
    document.querySelectorAll('.btn-comprar-clases').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var alumnoId = this.getAttribute('data-id');
            fetch('/controllers/AlumnosController.php?action=nueva_matricula&id=' + alumnoId + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    var modalBody = document.querySelector('#modalInscribirAlumno .modal-body');
                    modalBody.innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalInscribirAlumno'));
                    modal.show();

                    // --- INICIALIZA EL AJAX DEL INPUT MES Y NOMBRE MES ---
                    function actualizarMesNombre() {
                        var selectMes = modalBody.querySelector('#inputMesMatricula');
                        var mesNombreDiv = modalBody.querySelector('#mes-nombre-matricula');
                        if (!selectMes || !mesNombreDiv) return;
                        var val = selectMes.value;
                        if (!val) return;
                        var meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
                        var partes = val.split('-');
                        var mesNum = parseInt(partes[1], 10);
                        var anio = partes[0];
                        mesNombreDiv.textContent = meses[mesNum-1] + ' ' + anio;
                    }
                    function initMatriculaMesAjax() {
                        var inputMes = modalBody.querySelector('#inputMesMatricula');
                        if (inputMes) {
                            inputMes.addEventListener('change', function() {
                                var mes = inputMes.value;
                                // Siempre pasa el mes seleccionado en la URL
                                fetch('/controllers/AlumnosController.php?action=nueva_matricula&id=' + alumnoId + '&mes=' + mes + '&modal=1')
                                    .then(response => response.text())
                                    .then(html => {
                                        modalBody.innerHTML = html;
                                        initMatriculaMesAjax();
                                        actualizarMesNombre();
                                    });
                            });
                            // Actualiza el nombre del mes al cargar
                            actualizarMesNombre();
                        }
                    }
                    initMatriculaMesAjax();
                    // --- FIN AJAX MES Y NOMBRE MES ---
                });
        });
    });

    // Botón Editar Clases Compradas (abre modal y carga formulario por AJAX)
    document.querySelectorAll('.btn-editar-clases-compradas').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var matriculaId = this.getAttribute('data-id');
            fetch('/controllers/AlumnosController.php?action=editar_clases_compradas&id=' + matriculaId + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarClasesCompradas .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarClasesCompradas'));
                    modal.show();
                });
        });
    });

    // Chevron animado para Clases compradas
    var collapseClases = document.getElementById('collapseClasesCompradas');
    if (collapseClases) {
        collapseClases.addEventListener('show.bs.collapse', function () {
            document.querySelector('#btnClasesCompradas .bi-chevron-down').style.transform = 'rotate(180deg)';
        });
        collapseClases.addEventListener('hide.bs.collapse', function () {
            document.querySelector('#btnClasesCompradas .bi-chevron-down').style.transform = '';
        });
    }

    // Chevron animado para Asistencias
    var collapseAsist = document.getElementById('collapseAsistencias');
    if (collapseAsist) {
        collapseAsist.addEventListener('show.bs.collapse', function () {
            document.querySelector('#btnAsistencias .bi-chevron-down').style.transform = 'rotate(180deg)';
        });
        collapseAsist.addEventListener('hide.bs.collapse', function () {
            document.querySelector('#btnAsistencias .bi-chevron-down').style.transform = '';
        });
    }

    // Eliminar matrícula (clases compradas)
    document.querySelectorAll('.btn-eliminar-matricula').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var matriculaId = this.getAttribute('data-id');
            Swal.fire({
                title: '¿Eliminar matrícula?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/controllers/AlumnosController.php?action=eliminar_matricula&id=' + matriculaId, {
                        method: 'GET'
                    })
                    .then(response => response.text())
                    .then(data => {
                        if (data.trim().toLowerCase() === 'ok') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: 'La matrícula ha sido eliminada.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                window.location = window.location.href;
                            }, 1500);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No se pudo eliminar la matrícula.'
                            });
                        }
                    });
                }
            });
        });
    });

    // Enviar el formulario de edición y matrícula por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        // Editar alumno
        if (e.target && e.target.id === 'formEditarAlumno') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Alumno editado!',
                        text: 'Los datos se han guardado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarAlumno'));
                        if (modal) modal.hide();
                        window.location = window.location.href; // Recarga la ficha de detalles
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarAlumno .modal-body').innerHTML = data;
                }
            });
        }
        // Matricular alumno
        if (e.target && e.target.closest('#modalInscribirAlumno form')) {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            var mesSeleccionado = form.querySelector('[name="mes"]').value; // <-- obtiene el mes seleccionado
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Inscripción realizada!',
                        text: 'La matrícula se ha guardado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalInscribirAlumno'));
                        if (modal) modal.hide();
                        // Redirige al calendario del mes seleccionado
                        window.location = '/controllers/AgendaController.php?fecha=' + mesSeleccionado + '-01';
                    }, 1500);
                } else {
                    document.querySelector('#modalInscribirAlumno .modal-body').innerHTML = data;
                }
            });
        }
        // Editar clases compradas
        if (e.target && e.target.id === 'formEditarClasesCompradas') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Clases actualizadas!',
                        text: 'Los datos se han guardado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarClasesCompradas'));
                        if (modal) modal.hide();
                        window.location = window.location.href; // Recarga la ficha de detalles
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarClasesCompradas .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Confirmación SweetAlert2 para eliminar alumno
    document.querySelectorAll('.btn-eliminar-alumno').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var href = this.getAttribute('data-href');
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.setItem('alumnoEliminado', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar un alumno
    if (localStorage.getItem('alumnoEliminado') === '1') {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'El alumno se ha eliminado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        localStorage.removeItem('alumnoEliminado');
    }
});
</script>
<style>
/* Quitar hover de asistencias */
.cita-mini-caja {
    transition: none !important;
    cursor: default !important;
}
.cita-mini-caja:hover {
    background: #f8fafc !important;
}
</style>