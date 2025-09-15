
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Caja superior: Título, día de la semana y mes -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="bi bi-people-fill me-2" style="font-size:1.4rem; color:#176B87;"></i>
                                LISTA DE INSCRITOS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">
                                    Escuela
                                </span>
                            </h2>
                            <a href="/controllers/AgendaController.php" class="btn dashboard-btn-primary">
                                <i class="bi bi-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver al calendario</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <!-- Día de la semana y mes debajo del título -->
                        <div class="mt-2 ms-1">
                            <?php
                                // Traducción de días y meses a español
                                $dias_es = ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
                                $meses_es = [
                                    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
                                    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
                                    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
                                ];
                                $fecha_ejemplo = $clases[0]['fecha'];
                                $dia_num = date('w', strtotime($fecha_ejemplo));
                                $mes_num = date('n', strtotime($fecha_ejemplo));
                                $anio = date('Y', strtotime($fecha_ejemplo));
                                $dia = ucfirst($dias_es[$dia_num]);
                                $mes = ucfirst($meses_es[$mes_num]);
                                echo "<span class='dashboard-sub' style='font-size:1.05rem; font-weight:400; color:#176B87; white-space:nowrap;'>$dia de $mes $anio</span>";
                            ?>
                        </div>
                        <hr>
                        <!-- Listado de turnos y alumnos inscritos, todos los turnos en la misma caja -->
                        <?php
                        // Agrupar alumnos por turno (franja)
                        $turnos_alumnos = [];
                        foreach ($clases as $c) {
                            $franja = $c['clase']['franja'] ?? '';
                            if (!isset($turnos_alumnos[$franja])) {
                                $turnos_alumnos[$franja] = [];
                            }
                            foreach ($c['alumnos'] as $alumno) {
                                $turnos_alumnos[$franja][$alumno['matricula_id']] = $alumno;
                            }
                        }
                        ?>
                        <?php foreach ($turnos_alumnos as $franja => $alumnos): ?>
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-clock me-2" style="color:#176B87;"></i>
                                    <span style="font-size:1.15rem; font-weight:500; color:#176B87;">
                                        <?= htmlspecialchars($franja) ?>
                                    </span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-striped table-hover align-middle mb-0" style="background:#fff;">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
                                                <th style="font-size:1em; color:#000;">Alumno</th>
                                                <th style="font-size:1em; color:#000;">DNI</th>
                                                <th style="font-size:1em; color:#000;">Teléfono</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($alumnos)): ?>
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">Sin alumnos inscritos en este turno.</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($alumnos as $alumno): ?>
                                                    <tr class="fila-seleccionable"
                                                        <?php if (!empty($alumno['alumno_id'])): ?>
                                                            data-href="/controllers/AlumnosController.php?action=ficha&id=<?= $alumno['alumno_id'] ?>"
                                                        <?php endif; ?>
                                                    >
                                                        <td><?= htmlspecialchars($alumno['nombre_completo']) ?></td>
                                                        <td><?= htmlspecialchars($alumno['dni']) ?></td>
                                                        <td><?= htmlspecialchars($alumno['telefono'] ?? '') ?></td>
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
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (this.dataset.href) {
                window.location = this.dataset.href;
            }
        });
    });
});
</script>