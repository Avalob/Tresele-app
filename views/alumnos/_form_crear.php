
<form id="formCrearAlumno" action="/controllers/AlumnosController.php" method="post">
    <input type="hidden" name="accion" value="create">

    <div class="mb-3">
        <div class="dashboard-label">Nombre completo</div>
        <input type="text" name="nombre_completo" class="form-control" id="crear_nombre_completo" required>
    </div>

    <div class="mb-3">
        <div class="dashboard-label">DNI</div>
        <input type="text" name="dni" class="form-control" id="crear_dni">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Teléfono</div>
        <input type="text" name="telefono" class="form-control" id="crear_telefono">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Correo</div>
        <input type="email" name="correo" class="form-control" id="crear_correo">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Dirección</div>
        <input type="text" name="direccion" class="form-control" id="crear_direccion">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Notas</div>
        <textarea name="notas" class="form-control" id="crear_notas" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Activo</div>
        <select name="activo" id="crear_activo" class="form-control">
            <option value="1" selected>Sí</option>
            <option value="0">No</option>
        </select>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> Crear Alumno
        </button>
        <button type="button" class="btn dashboard-btn-outline" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>