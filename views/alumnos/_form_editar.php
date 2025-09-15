
<form id="formEditarAlumno" action="/controllers/AlumnosController.php?action=edit" method="post">
    <input type="hidden" name="id_alumno" id="edit_id_alumno" value="<?php echo htmlspecialchars($alumno['id'] ?? ''); ?>">
    <input type="hidden" name="accion" value="edit">

    <div class="mb-3">
        <div class="dashboard-label">Nombre completo</div>
        <input type="text" name="nombre_completo" class="form-control" id="edit_nombre_completo" required
               value="<?php echo htmlspecialchars($alumno['nombre_completo'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">DNI</div>
        <input type="text" name="dni" class="form-control" id="edit_dni"
               value="<?php echo htmlspecialchars($alumno['dni'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Teléfono</div>
        <input type="text" name="telefono" class="form-control" id="edit_telefono"
               value="<?php echo htmlspecialchars($alumno['telefono'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Correo</div>
        <input type="email" name="correo" class="form-control" id="edit_correo"
               value="<?php echo htmlspecialchars($alumno['correo'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Dirección</div>
        <input type="text" name="direccion" class="form-control" id="edit_direccion"
               value="<?php echo htmlspecialchars($alumno['direccion'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Notas</div>
        <textarea name="notas" class="form-control" id="edit_notas" rows="3"><?php echo htmlspecialchars($alumno['notas'] ?? ''); ?></textarea>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="edit_activo" name="activo" value="1"
            <?php echo (isset($alumno['activo']) && $alumno['activo']) ? 'checked' : ''; ?>>
        <label class="form-check-label" for="edit_activo">Activo</label>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> Guardar Cambios
        </button>
        <button type="button" class="btn dashboard-btn-outline" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>