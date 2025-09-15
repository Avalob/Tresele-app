
<form id="formEditarCliente" action="/controllers/ClientesController.php?action=edit" method="post">
    <input type="hidden" name="id_cliente" id="edit_id_cliente" value="<?php echo htmlspecialchars($cliente['id_cliente'] ?? ''); ?>">
    <input type="hidden" name="accion" value="edit">

    <div class="mb-3">
        <div class="dashboard-label">Nombre</div>
        <input type="text" name="nombre" class="form-control" id="edit_nombre" required
               value="<?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Teléfono</div>
        <input type="text" name="telefono" class="form-control" id="edit_telefono"
               value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Correo</div>
        <input type="email" name="correo" class="form-control" id="edit_correo"
               value="<?php echo htmlspecialchars($cliente['correo'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Dirección</div>
        <input type="text" name="direccion" class="form-control" id="edit_direccion"
               value="<?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>">
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Notas</div>
        <textarea name="notas" class="form-control" id="edit_notas" rows="3"><?php echo htmlspecialchars($cliente['notas'] ?? ''); ?></textarea>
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