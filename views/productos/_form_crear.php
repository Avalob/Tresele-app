
<!-- Formulario Crear Producto -->
<form id="formCrearProducto" action="../controllers/ProductosController.php" method="POST" autocomplete="off">
    <input type="hidden" name="accion" value="create">

    <div class="mb-3">
        <label for="crear_nombre_producto" class="form-label">Nombre</label>
        <input type="text" name="nombre_producto" class="form-control" id="crear_nombre_producto" required>
    </div>

    <div class="mb-3">
        <label for="crear_precio" class="form-label">Precio (€)</label>
        <input type="number" step="0.01" min="0" name="precio" class="form-control" id="crear_precio" required>
    </div>

    <div class="mb-3">
        <label for="crear_tipo_servicio" class="form-label">Tipo de servicio</label>
        <select name="tipo_servicio" class="form-control" id="crear_tipo_servicio" required>
            <option value="">Selecciona tipo de servicio</option>
            <option value="confeccion">Confección</option>
            <option value="arreglo">Arreglo</option>
            <option value="otro">Otro</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="crear_estado" class="form-label">Estado</label>
        <select name="estado" class="form-control" id="crear_estado" required>
            <option value="pendiente">Pendiente</option>
            <option value="patronado">Patronado</option>
            <option value="cortado">Cortado</option>
            <option value="para_probar">Para probar</option>
            <option value="para_modificar">Para modificar</option>
            <option value="para_entregar">Para entregar</option>
            <option value="entregado">Entregado</option>
            <option value="cancelado">Cancelado</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="crear_descripcion" class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" id="crear_descripcion" rows="2"></textarea>
    </div>

    <div class="mb-3">
        <label for="crear_fecha_evento" class="form-label">Fecha de entrega </label>
        <input type="date" name="fecha_evento" class="form-control" id="crear_fecha_evento">
    </div>

    <div class="mb-3">
        <label for="crear_cliente_id" class="form-label">Cliente</label>
        <select name="cliente_id" class="form-control" id="crear_cliente_id" required>
            <option value="">Selecciona un cliente</option>
            <?php foreach ($ClienteModel->selectAll() as $cliente): ?>
                <option value="<?php echo $cliente['id_cliente']; ?>">
                    <?php echo htmlspecialchars($cliente['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Producto
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>