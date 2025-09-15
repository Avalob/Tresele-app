
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Caja de título igual que alumnos -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div class="d-flex align-items-center flex-grow-1">
                                <i class="bi bi-calendar3 me-2" style="color:#176B87; font-size:1.5rem;"></i>
                                <h2 class="dashboard-hello mb-0 d-flex align-items-center" style="font-size:1.5rem; color:#176B87; font-weight:600;">
                                    Agenda
                                    <span class="dashboard-sub ms-3" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">
                                        Escuela
                                    </span>
                                </h2>
                            </div>
                            <div class="d-flex align-items-center mt-3 mt-md-0" style="gap: 0.5rem;">
                                <form method="get" class="d-flex align-items-center" id="form-fecha-calendario" style="margin-bottom:0;">
                                    <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" class="form-control" style="max-width:180px;" id="input-fecha-calendario">
                                </form>
                                <?php if (!empty($turnos)): ?>
                                <a href="/controllers/AgendaController.php?action=clase&fecha=<?= urlencode($fecha) ?>"
                                   class="btn dashboard-btn-primary d-flex align-items-center gap-2 ms-2"
                                   style="border-radius: 20px; padding: 0.4rem 1.2rem; font-weight:600;">
                                    <i class="bi bi-eye"></i>
                                    <span>Ver clases</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php foreach ($turnos as $turno): ?>
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="dashboard-card-title mb-2 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <span style="font-size:1.1rem; font-weight:500; color:#176B87;">
                                    <?= ucfirst($turno['dia']) ?> <?= htmlspecialchars($turno['franja']) ?>
                                </span>
                                <span class="badge" style="background:#eafaf1; color:#198754; font-weight:600; font-size:1em; margin-left:8px;">
                                    <?= $turno['num_asistencias'] ?>/<?= $turno['capacidad_max'] ?> ocupadas
                                </span>
                            </div>
                            <div class="d-flex gap-2 mt-2 mt-md-0">
                                <!-- Botón para agregar recuperación de alumno a este turno -->
                                <button type="button"
                                    class="btn dashboard-btn-primary btn-sm btn-agregar-recuperacion d-flex align-items-center gap-1"
                                    data-turno="<?= $turno['id'] ?>"
                                    data-dia="<?= $turno['dia'] ?>"
                                    data-franja="<?= $turno['franja'] ?>"
                                    data-fecha="<?= htmlspecialchars($fecha) ?>"
                                    style="border-radius: 20px; padding: 0.3rem 1rem;">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Recuperar alumno</span>
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table dashboard-table table-striped table-hover align-middle mb-0" style="background:#fff;">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th style="font-size:1em;">Alumno</th>
                                        <th style="font-size:1em;">DNI</th>
                                        <th style="font-size:1em;">Clases restantes</th>
                                        <th style="font-size:1em;">Asistencia</th>
                                        <th style="font-size:1em;">Recuperación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($turno['alumnos'])): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Sin alumnos matriculados en este turno.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($turno['alumnos'] as $alumno): 
                                            $restantes = (int)$alumno['clases_compradas'] - (int)$alumno['clases_usadas'];
                                            $asistenciaMarcada = false;
                                            $asistenciaId = null;
                                            foreach ($turno['asistencias'] as $asist) {
                                                if ($asist['matricula_id'] == $alumno['matricula_id']) {
                                                    $asistenciaMarcada = true;
                                                    $asistenciaId = $asist['id'] ?? null;
                                                    break;
                                                }
                                            }
                                            $esRecuperacion = isset($alumno['es_recuperacion']) ? $alumno['es_recuperacion'] : false;
                                        ?>
                                            <tr<?= $esRecuperacion ? ' class="recuperacion-row fila-seleccionable"' : ' class="fila-seleccionable"' ?>
                                                <?php if (!empty($alumno['alumno_id'])): ?>
                                                    data-href="/controllers/AlumnosController.php?action=ficha&id=<?= $alumno['alumno_id'] ?>"
                                                <?php endif; ?>
                                            >
                                                <td><?= htmlspecialchars($alumno['nombre_completo']) ?></td>
                                                <td><?= htmlspecialchars($alumno['dni']) ?></td>
                                                <td>
                                                    <?php if ($restantes > 0): ?>
                                                        <span style="color:#198754; font-weight:600;"><?= $restantes ?></span>
                                                    <?php else: ?>
                                                        <span style="color:#dc3545; font-weight:600;">0</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($restantes > 0 || $asistenciaMarcada): ?>
                                                        <input type="checkbox" class="marcar-asistencia"
                                                            data-matricula="<?= $alumno['matricula_id'] ?>"
                                                            data-turno="<?= $turno['id'] ?>"
                                                            data-fecha="<?= htmlspecialchars($fecha) ?>"
                                                            <?= $asistenciaMarcada ? 'checked' : '' ?>>
                                                    <?php else: ?>
                                                        <span class="text-danger" style="font-size:13px;">Debe comprar clases</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($esRecuperacion): ?>
                                                        <!-- Botón para eliminar recuperación, ahora solo icono -->
                                                        <button type="button"
                                                            class="btn btn-link btn-eliminar-recuperacion p-0 ms-1"
                                                            data-matricula="<?= $alumno['matricula_id'] ?>"
                                                            data-turno="<?= $turno['id'] ?>"
                                                            data-fecha="<?= htmlspecialchars($fecha) ?>"
                                                            title="Quitar recuperación"
                                                            style="color: #dc3545; border: none; background: none; font-size: 1.2em;">
                                                            <i class="bi bi-x-circle-fill"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<!-- Modal recuperación general (para cualquier alumno) -->
<div class="modal fade" id="modalAgregarRecuperacion" tabindex="-1">
  <div class="modal-dialog">
    <form id="formAgregarRecuperacion">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" style="color:#176B87; font-weight:600;">Agregar recuperación de alumno</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="turno_id" id="agregarRecupTurnoId">
          <input type="hidden" name="fecha" id="agregarRecupFecha">
          <div class="mb-3">
            <label>Alumno</label>
            <select name="matricula_id" class="form-select" required>
              <option value="">Selecciona un alumno</option>
              <?php foreach ($todas_matriculas as $mat): ?>
                <option value="<?= $mat['id'] ?>">
                  <?= htmlspecialchars($mat['nombre_completo']) ?> (<?= $mat['dni'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn dashboard-btn-primary">Guardar recuperación</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Redirigir automáticamente al seleccionar una fecha
document.getElementById('input-fecha-calendario').addEventListener('change', function() {
    if (this.value) {
        window.location = '?fecha=' + encodeURIComponent(this.value);
    }
});

// Botón para abrir el modal de agregar recuperación general
document.querySelectorAll('.btn-agregar-recuperacion').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('agregarRecupTurnoId').value = this.dataset.turno;
        document.getElementById('agregarRecupFecha').value = this.dataset.fecha;
        var modal = new bootstrap.Modal(document.getElementById('modalAgregarRecuperacion'));
        modal.show();
    });
});

document.getElementById('formAgregarRecuperacion').addEventListener('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('accion', 'guardar_recuperacion');
    fetch('/controllers/AgendaController.php', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.text())
    .then(data => {
        if (data.trim() === 'ok') {
            location.reload();
        } else {
            alert('Error al guardar recuperación');
        }
    });
});

// Marcar o desmarcar asistencia o recuperación
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('marcar-asistencia')) {
        let matricula = e.target.getAttribute('data-matricula');
        let turno = e.target.getAttribute('data-turno');
        let fecha = e.target.getAttribute('data-fecha');
        if (e.target.checked) {
            // Marcar asistencia
            fetch('/controllers/AgendaController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                body: 'accion=marcar_asistencia&matricula_id=' + encodeURIComponent(matricula) +
                      '&turno_id=' + encodeURIComponent(turno) +
                      '&fecha=' + encodeURIComponent(fecha)
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === 'ok') {
                    location.reload();
                } else {
                    alert('Error al guardar asistencia');
                    e.target.checked = false;
                }
            });
        } else {
            // Desmarcar asistencia (borrar) con SweetAlert2 (colores igual que index alumnos)
            Swal.fire({
                title: '¿Quitar asistencia?',
                text: "¿Seguro que quieres quitar la asistencia?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, quitar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/controllers/AgendaController.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body: 'accion=borrar_asistencia&matricula_id=' + encodeURIComponent(matricula) +
                              '&turno_id=' + encodeURIComponent(turno) +
                              '&fecha=' + encodeURIComponent(fecha)
                    })
                    .then(response => response.text())
                    .then(data => {
                        if (data.trim() === 'ok') {
                            location.reload();
                        } else {
                            Swal.fire('Error', 'Error al borrar asistencia', 'error');
                            e.target.checked = true;
                        }
                    });
                } else {
                    e.target.checked = true;
                }
            });
        }
    }
});

// Eliminar recuperación de alumno con SweetAlert2 (colores igual que index alumnos)
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-eliminar-recuperacion')) {
        const btn = e.target.closest('.btn-eliminar-recuperacion');
        Swal.fire({
            title: '¿Eliminar recuperación?',
            text: "¿Seguro que quieres eliminar la recuperación de este alumno?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/controllers/AgendaController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                    body: 'accion=eliminar_recuperacion'
                        + '&matricula_id=' + encodeURIComponent(btn.dataset.matricula)
                        + '&turno_id=' + encodeURIComponent(btn.dataset.turno)
                        + '&fecha=' + encodeURIComponent(btn.dataset.fecha)
                })
                .then(r => r.text())
                .then(data => {
                    if (data.trim() === 'ok') {
                        location.reload();
                    } else {
                        Swal.fire('Error', 'No se pudo eliminar la recuperación', 'error');
                    }
                });
            }
        });
    }
});

// Hacer clicable la fila del alumno (excepto si se hace clic en un input o botón)
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (
                e.target.tagName === 'INPUT' ||
                e.target.tagName === 'BUTTON' ||
                e.target.closest('button')
            ) return;
            if (this.dataset.href) {
                window.location = this.dataset.href;
            }
        });
    });
});
</script>
<style>
/* Fila de recuperación: solo fondo diferente */
.dashboard-table tr.recuperacion-row,
.table-striped > tbody > tr.recuperacion-row,
.table-hover > tbody > tr.recuperacion-row:hover {
    background-color: #fffbe6 !important;
}
.dashboard-table tr.recuperacion-row td {
    background-color: #fffbe6 !important;
}
</style>