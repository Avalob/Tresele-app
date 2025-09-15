<?php
// Ordenar los turnos por día de la semana (lunes, martes, ..., domingo)
$dias_orden = [
    'lunes' => 1,
    'martes' => 2,
    'miércoles' => 3,
    'miercoles' => 3, // por si acaso
    'jueves' => 4,
    'viernes' => 5,
    'sábado' => 6,
    'sabado' => 6, // por si acaso
    'domingo' => 7
];
usort($turnos, function($a, $b) use ($dias_orden) {
    $diaA = strtolower($a['dia']);
    $diaB = strtolower($b['dia']);
    $ordenA = $dias_orden[$diaA] ?? 99;
    $ordenB = $dias_orden[$diaB] ?? 99;
    if ($ordenA === $ordenB) {
        return strcmp($a['franja'], $b['franja']);
    }
    return $ordenA - $ordenB;
});
?>
<form id="formInscribirAlumno" action="/controllers/AlumnosController.php" method="post" autocomplete="off" data-alumno-id="<?= $alumno['id'] ?>">
    <input type="hidden" name="accion" value="guardar_matricula">
    <?php if (isset($matricula)): ?>
        <input type="hidden" name="id" value="<?= $matricula['id'] ?>">
    <?php endif; ?>
    <input type="hidden" name="alumno_id" value="<?= $alumno['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Alumno</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($alumno['nombre_completo']) ?>" disabled>
    </div>

    <div class="mb-3">
        <label class="form-label">Turnos <span class="text-muted">(puedes seleccionar varios)</span></label>
        <div class="row">
            <?php foreach ($turnos as $t): ?>
                <?php
                    $ya_comprado = isset($turnos_comprados) && in_array($t['id'], $turnos_comprados);
                ?>
                <div class="col-12 col-md-6 mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="turno_id[]" value="<?= $t['id'] ?>"
                            id="turno<?= $t['id'] ?>"
                            <?php
                                if (isset($matricula) && (
                                    (is_array($matricula['turno_id']) && in_array($t['id'], $matricula['turno_id'])) ||
                                    (!is_array($matricula['turno_id']) && $matricula['turno_id'] == $t['id'])
                                )) echo ' checked';
                            ?>>
                        <label class="form-check-label <?= $ya_comprado ? 'text-muted' : '' ?>" for="turno<?= $t['id'] ?>">
                            <?= ucfirst($t['dia']) . ' ' . ucfirst(str_replace('_', ' ', $t['franja'])) ?>
                            <?php if ($ya_comprado): ?>
                                <span class="badge bg-secondary ms-1">Ya inscrito este mes</span>
                            <?php endif; ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="form-text">Marca los turnos que quieras con el dedo (en móvil) o ratón (en PC).</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Mes</label>
        <input type="month" name="mes" class="form-control" id="inputMesMatricula" value="<?= isset($mes) ? $mes : (isset($matricula) ? substr($matricula['mes'], 0, 7) : date('Y-m')) ?>" required>
        <div id="mes-nombre-matricula" style="margin-top:6px; font-weight:500; color:#176B87;"></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Número de clases</label>
        <input type="number" name="clases_compradas" class="form-control" min="1" value="<?= isset($matricula) ? $matricula['clases_compradas'] : 4 ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Pagado</label>
        <select name="pagado" class="form-control">
            <option value="1" <?= (isset($matricula) && $matricula['pagado']) ? 'selected' : '' ?>>Sí</option>
            <option value="0" <?= (isset($matricula) && !$matricula['pagado']) ? 'selected' : '' ?>>No</option>
        </select>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> <?= isset($matricula) ? 'Guardar cambios' : 'Crear matrícula' ?>
        </button>
        <button type="button" class="btn dashboard-btn-outline" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>