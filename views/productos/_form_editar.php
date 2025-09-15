
<!-- Formulario Editar Producto -->
<form id="formEditarProducto" action="../controllers/ProductosController.php" method="POST" autocomplete="off">
    <input type="hidden" name="accion" value="edit">
    <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

    <div class="mb-3">
        <label for="editar_nombre_producto" class="form-label">Nombre</label>
        <input type="text" name="nombre_producto" class="form-control" id="editar_nombre_producto" value="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="editar_precio" class="form-label">Precio (€)</label>
        <input type="number" step="0.01" min="0" name="precio" class="form-control" id="editar_precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="editar_tipo_servicio" class="form-label">Tipo de servicio</label>
        <select name="tipo_servicio" class="form-control" id="editar_tipo_servicio" required>
            <option value="">Selecciona tipo de servicio</option>
            <option value="confeccion" <?php if (stripos($producto['tipo_servicio'], 'confecci') !== false) echo 'selected'; ?>>Confección</option>
            <option value="arreglo" <?php if (stripos($producto['tipo_servicio'], 'arreglo') !== false) echo 'selected'; ?>>Arreglo</option>
            <option value="otro" <?php if (!empty($producto['tipo_servicio']) && stripos($producto['tipo_servicio'], 'confecci') === false && stripos($producto['tipo_servicio'], 'arreglo') === false) echo 'selected'; ?>>Otro</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="editar_estado" class="form-label">Estado</label>
        <select name="estado" class="form-control" id="editar_estado" required>
            <?php
            $estados = [
                'pendiente' => 'Pendiente',
                'patronado' => 'Patronado',
                'cortado' => 'Cortado',
                'para_probar' => 'Para probar',
                'para_modificar' => 'Para modificar',
                'para_entregar' => 'Para entregar',
                'entregado' => 'Entregado',
                'cancelado' => 'Cancelado'
            ];
            foreach ($estados as $valor => $texto):
            ?>
                <option value="<?php echo $valor; ?>" <?php if ($producto['estado'] == $valor) echo 'selected'; ?>>
                    <?php echo $texto; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="editar_descripcion" class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" id="editar_descripcion" rows="2"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
    </div>

    <div class="mb-3">
        <label for="editar_fecha_evento" class="form-label">Fecha evento</label>
        <input type="date" name="fecha_evento" class="form-control" id="editar_fecha_evento" value="<?php echo htmlspecialchars($producto['fecha_evento']); ?>">
    </div>

    <div class="mb-3">
        <label for="editar_cliente_id" class="form-label">Cliente</label>
        <select name="cliente_id" class="form-control" id="editar_cliente_id" required>
            <option value="">Selecciona un cliente</option>
            <?php foreach ($ClienteModel->selectAll() as $cliente): ?>
                <option value="<?php echo $cliente['id_cliente']; ?>" <?php if ($producto['cliente_id'] == $cliente['id_cliente']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cliente['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Cambios
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>