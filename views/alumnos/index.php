
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal en caja igual que clientes -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-user-graduate me-2" style="color:#176B87;"></i>
                                ALUMNOS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Escuela</span>
                            </h2>
                            <a href="#" id="btn-nuevo-alumno" class="btn dashboard-btn-primary">
                                <i class="fas fa-plus"></i>
                                <span style="display:inline;" class="d-none d-md-inline"> Agregar Alumno</span>
                                <span style="display:inline;" class="d-inline d-md-none"> Agregar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="alumnos-list">
                        <input class="search form-control mb-3" placeholder="Buscar alumno, teléfono, DNI..." />
                        <div class="table-responsive">
                            <table class="table dashboard-table table-hover align-middle mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th class="sort" data-sort="nombre" style="cursor:pointer; color:#222;">Nombre</th>
                                        <th class="sort" data-sort="dni" style="cursor:pointer; color:#222;">DNI</th>
                                        <th class="sort" data-sort="telefono" style="cursor:pointer; color:#222;">Teléfono</th>
                                        <th class="sort" data-sort="clases_restantes" style="cursor:pointer; color:#222;">Clases</th>
                                        <th class="sort" data-sort="clase_inscrita" style="cursor:pointer; color:#222;">Clase inscrita</th>
                                        <th class="sort" data-sort="activo" style="cursor:pointer; color:#222;">Activo</th>
                                        <th class="acciones text-center" style="color:#222;"></th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <?php if (!empty($alumnos)): ?>
                                        <?php foreach ($alumnos as $alumno): ?>
                                            <?php
                                                $matriculas = $AlumnoModel->getMatriculas($alumno['id']);
                                                $clases_compradas = 0;
                                                $clases_usadas = 0;
                                                $clase_inscrita = '';
                                                if (!empty($matriculas)) {
                                                    // Tomar la última matrícula (la más reciente)
                                                    $ultima = $matriculas[0];
                                                    $clase_inscrita = $ultima['dia'] . ' ' . $ultima['franja'];
                                                }
                                                foreach ($matriculas as $mat) {
                                                    $clases_compradas += $mat['clases_compradas'] ?? 0;
                                                    $clases_usadas += $mat['clases_usadas'] ?? 0;
                                                }
                                                $clases_restantes = $clases_compradas - $clases_usadas;
                                            ?>
                                            <tr class="fila-seleccionable" data-href="/controllers/AlumnosController.php?action=ficha&id=<?= $alumno['id'] ?>">
                                                <td class="nombre"><?= htmlspecialchars($alumno['nombre_completo']) ?></td>
                                                <td class="dni"><?= htmlspecialchars($alumno['dni']) ?></td>
                                                <td class="telefono"><?= htmlspecialchars($alumno['telefono']) ?></td>
                                                <td class="clases_restantes">
                                                    <?php if ($clases_restantes > 0): ?>
                                                        <span style="color:#198754; font-weight:600;"><?= $clases_restantes ?></span>
                                                    <?php else: ?>
                                                        <span style="color:#dc3545; font-weight:600;">0</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="clase_inscrita">
                                                    <?= $clase_inscrita ? htmlspecialchars($clase_inscrita) : '<span class="text-muted">-</span>' ?>
                                                </td>
                                                <td class="activo">
                                                    <?php if (!isset($alumno['activo']) || $alumno['activo']): ?>
                                                        <span style="color:#198754; font-weight:600;">Sí</span>
                                                    <?php else: ?>
                                                        <span style="color:#dc3545; font-weight:600;">No</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="acciones text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                            <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="/controllers/AlumnosController.php?action=ficha&id=<?= $alumno['id'] ?>">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-editar-alumno" data-id="<?= $alumno['id'] ?>">
                                                                    <i class="fas fa-pen"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item btn-eliminar-alumno text-danger" href="#" data-href="/controllers/AlumnosController.php?action=delete&id=<?= $alumno['id'] ?>">
                                                                    <i class="fas fa-trash"></i> Eliminar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-comprar-clases" data-id="<?= $alumno['id'] ?>">
                                                                    <i class="fas fa-user-plus"></i> Comprar clases
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">No se encontraron alumnos.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <ul class="pagination mt-3"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Crear Alumno -->
<div class="modal fade" id="modalCrearAlumno" tabindex="-1" aria-labelledby="modalCrearAlumnoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-user-plus me-2"></i>
              </span>
              <span class="ms-2">NUEVO ALUMNO</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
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
<script src="/assets/js/alumnos_matricula.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar List.js para el buscador y orden de alumnos
    var options = {
        valueNames: [ 'id', 'nombre', 'dni', 'telefono', 'clases_restantes', 'clase_inscrita', 'activo' ],
        page: 15,
        pagination: true
    };
    var alumnosList = new List('alumnos-list', options);

    // Botón Nuevo Alumno (abre modal y carga formulario por AJAX)
    var btnNuevoAlumno = document.getElementById('btn-nuevo-alumno');
    if (btnNuevoAlumno) {
        btnNuevoAlumno.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('/controllers/AlumnosController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearAlumno .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearAlumno'));
                    modal.show();
                });
        });
    }

    // Abrir modal de edición por AJAX (igual que cliente pero usando delegación para soportar elementos dinámicos)
    document.querySelectorAll('.btn-editar-alumno').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idAlumno = this.getAttribute('data-id');
            fetch('/controllers/AlumnosController.php?action=edit&id=' + idAlumno + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarAlumno .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarAlumno'));
                    modal.show();
                });
        });
    });

    // Botón Comprar Clases (abre modal y carga formulario por AJAX)
    document.body.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-comprar-clases');
        if (btn) {
            e.preventDefault();
            var idAlumno = btn.getAttribute('data-id');
            fetch('/controllers/AlumnosController.php?action=nueva_matricula&id=' + idAlumno + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalInscribirAlumno .modal-body').innerHTML = html;
                    // Inicializa el script de los checkboxes dinámicos
                    if (window.initMatriculaForm) {
                        window.initMatriculaForm(document.getElementById('formInscribirAlumno'));
                    }
                    var modal = new bootstrap.Modal(document.getElementById('modalInscribirAlumno'));
                    modal.show();
                });
        }
    });

    // Enviar el formulario de creación, edición y matrícula por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        // Crear alumno
        if (e.target && e.target.id === 'formCrearAlumno') {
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
                        title: '¡Alumno creado!',
                        text: 'El alumno se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearAlumno'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearAlumno .modal-body').innerHTML = data;
                }
            });
        }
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
                        text: 'El alumno se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarAlumno'));
                        if (modal) modal.hide();
                        location.reload();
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
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalInscribirAlumno .modal-body').innerHTML = data;
                    // Re-inicializa el script por si el formulario se recarga con errores
                    if (window.initMatriculaForm) {
                        window.initMatriculaForm(document.getElementById('formInscribirAlumno'));
                    }
                }
            });
        }
    });

    // Confirmación SweetAlert2 para eliminar alumno
    document.body.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-eliminar-alumno');
        if (btn) {
            e.preventDefault();
            e.stopPropagation();
            var href = btn.getAttribute('data-href');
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
        }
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

    // Navegación al hacer click en la fila (excepto si el click fue en la columna de acciones)
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (
                e.target.closest('td.acciones') ||
                e.target.closest('.dropdown-menu') ||
                e.target.closest('.btn-group') ||
                e.target.closest('button') ||
                e.target.closest('a')
            ) {
                return;
            }
            document.querySelectorAll('.fila-seleccionable').forEach(r => r.classList.remove('selected-row'));
            this.classList.add('selected-row');
            window.location = this.dataset.href;
        });
    });
});
</script>