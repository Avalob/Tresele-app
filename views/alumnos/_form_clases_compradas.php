
<form id="formEditarClasesCompradas" action="/controllers/AlumnosController.php" method="post" autocomplete="off">
    <input type="hidden" name="accion" value="editar_clases_compradas">
    <input type="hidden"name="id_clase" id="edit_id_clase" value="<?= htmlspecialchars($matricula['id'] ?? '') ?>">
    <div class="mb-3">
        <label for="clases_compradas" class="form-label">Clases compradas</label>
        <input type="number" class="form-control" name="clases_compradas" id="clases_compradas" value="<?= htmlspecialchars($matricula['clases_compradas'] ?? '') ?>" min="1" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Clases usadas</label>
        <input type="number" class="form-control" value="<?= htmlspecialchars($matricula['clases_usadas'] ?? '0') ?>" disabled readonly>
        <div class="form-text">Este valor se actualiza automáticamente con las asistencias.</div>
    </div>
    <div class="mb-3">
        <label for="pagado" class="form-label">Pagado</label>
        <select class="form-select" name="pagado" id="pagado">
            <option value="1" <?= (isset($matricula['pagado']) && $matricula['pagado']) ? 'selected' : '' ?>>Sí</option>
            <option value="0" <?= (isset($matricula['pagado']) && !$matricula['pagado']) ? 'selected' : '' ?>>No</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Turno</label>
        <input type="text" class="form-control"
            value="<?= isset($turno) && $turno ? htmlspecialchars($turno['dia'] . ' ' . $turno['franja']) : 'No asignado' ?>"
            disabled readonly>
    </div>
    <div class="mb-3">
        <label class="form-label">Mes</label>
        <input type="text" class="form-control"
            value="<?= isset($matricula['mes']) ? strftime('%B de %Y', strtotime($matricula['mes'])) : '' ?>"
            disabled readonly>
    </div>
    <div class="text-end">
        <button type="submit" class="btn dashboard-btn-primary">Guardar</button>
    </div>
</form>