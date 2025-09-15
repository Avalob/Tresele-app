<form id="formEditarPedido" method="post" action="LlopPedidosController.php">
    <input type="hidden" name="accion" value="edit">
    <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">

    <div class="mb-3">
        <label for="id_prenda" class="form-label">Prenda</label>
        <select class="form-select" id="id_prenda" name="id_prenda" required>
            <?php foreach ($todas_prendas as $prenda): ?>
                <option value="<?php echo $prenda['id_prenda']; ?>" <?php if ($prenda['id_prenda'] == $pedido['id_prenda']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($prenda['nombre_prenda']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio (€)</label>
        <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($pedido['precio']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
            <option value="pendiente" <?php if ($pedido['estado'] == 'pendiente') echo 'selected'; ?>>Pendiente</option>
            <option value="cortado" <?php if ($pedido['estado'] == 'cortado') echo 'selected'; ?>>Cortado</option>
            <option value="terminado" <?php if ($pedido['estado'] == 'terminado') echo 'selected'; ?>>Terminado</option>
            <option value="entregado" <?php if ($pedido['estado'] == 'entregado') echo 'selected'; ?>>Entregado</option>
            <option value="cancelado" <?php if ($pedido['estado'] == 'cancelado') echo 'selected'; ?>>Cancelado</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="tipo" class="form-label">Tipo de pedido</label>
        <select name="tipo" id="tipo" class="form-select" required>
            <option value="coleccion" <?php if ($pedido['tipo'] == 'coleccion') echo 'selected'; ?>>Colección</option>
            <option value="reposicion" <?php if ($pedido['tipo'] == 'reposicion') echo 'selected'; ?>>Reposición</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="pagado" class="form-label">Pagado</label>
        <select class="form-select" id="pagado" name="pagado">
            <option value="1" <?php if ($pedido['pagado']) echo 'selected'; ?>>Pagado</option>
            <option value="0" <?php if (!$pedido['pagado']) echo 'selected'; ?>>No pagado</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="fecha_pedido" class="form-label">Fecha pedido</label>
        <input type="date" class="form-control" id="fecha_pedido" name="fecha_pedido" value="<?php echo htmlspecialchars($pedido['fecha_pedido']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="fecha_entrega" class="form-label">Fecha entrega</label>
        <input type="date" class="form-control" id="fecha_entrega" name="fecha_entrega" value="<?php echo htmlspecialchars($pedido['fecha_entrega']); ?>">
    </div>

    <div class="mb-3">
        <label for="notas" class="form-label">Notas</label>
        <textarea class="form-control" id="notas" name="notas" rows="2"><?php echo htmlspecialchars($pedido['notas']); ?></textarea>
    </div>

    <div class="text-end">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> Guardar cambios
        </button>
    </div>
</form>