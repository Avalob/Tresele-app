<form method="post" id="formCrearPedidoLlop" action="../controllers/LlopPedidosController.php">
    <input type="hidden" name="accion" value="create">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fecha_pedido" class="form-label">Fecha pedido</label>
            <input type="date" name="fecha_pedido" id="fecha_pedido" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="fecha_entrega" class="form-label">Fecha entrega</label>
            <input type="date" name="fecha_entrega" id="fecha_entrega" class="form-control" required>
        </div>
        <div class="col-md-12 mb-3">
            <label for="notas" class="form-label">Notas</label>
            <textarea name="notas" id="notas" class="form-control"></textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label for="id_prenda" class="form-label">Prenda</label>
            <select id="id_prenda" name="id_prenda" class="form-select" required>
                <option value="">Selecciona prenda</option>
                <?php foreach ($todas_prendas as $prenda): ?>
                    <option value="<?php echo $prenda['id_prenda']; ?>">
                        <?php echo htmlspecialchars($prenda['nombre_prenda']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 mb-3">
            <label for="estado" class="form-label">Estado del pedido</label>
             <select name="estado" id="estado" class="form-select" required>
                <option value="pendiente" selected>Pendiente</option>
                <option value="cortado">Cortado</option>
                <option value="terminado">Terminado</option>
                <option value="entregado">Entregado</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>
        <div class="col-md-3 mb-3">
            <label for="tipo" class="form-label">Tipo de pedido</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="coleccion" selected>Colección</option>
                <option value="reposicion">Reposición</option>
            </select>
        </div>
        <div class="col-md-3 mb-3 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="pagado" name="pagado" value="1">
            <label class="form-check-label" for="pagado">Pagado</label>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Crear pedido</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    </div>
</form>