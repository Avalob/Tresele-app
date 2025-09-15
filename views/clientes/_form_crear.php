
<!-- Formulario Crear Cliente -->
<form id="formCrearCliente" action="/controllers/ClientesController.php" method="POST" autocomplete="off">
    <input type="hidden" name="accion" value="create">

    <div class="mb-3">
        <label for="crear_nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" id="crear_nombre" required>
    </div>

    <div class="mb-3">
        <label for="crear_telefono" class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" id="crear_telefono" required>
    </div>

    <div class="mb-3">
        <label for="crear_correo" class="form-label">Correo electrónico</label>
        <input type="email" name="correo" class="form-control" id="crear_correo" >
    </div>

    <div class="mb-3">
        <label for="crear_direccion" class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control" id="crear_direccion" >
    </div>

    <div class="mb-3">
        <label for="crear_notas" class="form-label">Notas</label>
        <textarea name="notas" class="form-control" id="crear_notas" rows="3"></textarea>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Cliente
        </button>
        <button type="reset" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>