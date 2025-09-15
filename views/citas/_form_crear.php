
<!-- Formulario Crear Cita -->
<form id="formCrearCita" action="/controllers/CitasController.php" method="POST" autocomplete="off">
    <input type="hidden" name="accion" value="create">

    <div class="mb-3">
        <label for="crear_id_cliente" class="form-label">Cliente</label>
        <select name="id_cliente" class="form-control" id="crear_id_cliente" required>
            <option value="">Selecciona un cliente</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?php echo $cliente['id_cliente']; ?>"
                    data-nombre="<?php echo htmlspecialchars($cliente['nombre']); ?>"
                    data-correo="<?php echo htmlspecialchars($cliente['correo']); ?>"
                    data-direccion="<?php echo htmlspecialchars($cliente['direccion']); ?>">
                    <?php echo htmlspecialchars($cliente['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    
<div class="mb-3">
    <label for="crear_id_producto" class="form-label">Producto asociado</label>
    <select name="id_producto" class="form-control" id="crear_id_producto" >
        <option value="">Sin producto</option>
        <!-- Opciones se llenan por JS -->
    </select>
</div>

    <div class="mb-3">
        <label for="crear_fecha_cita" class="form-label">Fecha y hora de la cita</label>
        <input type="datetime-local" name="fecha_cita" class="form-control" id="crear_fecha_cita" required>
    </div>

    <div class="mb-3">
        <label for="crear_tipo_cita" class="form-label">Tipo de cita</label>
        <select name="tipo_cita" class="form-control" id="crear_tipo_cita" >
            <option value="">Selecciona tipo</option>
            <option value="primera">Primera</option>
            <option value="prueba">Prueba</option>
            <option value="seguimiento">Seguimiento</option>
            <option value="entrega">Entrega</option>
            <option value="final">Final</option>
        </select>
    </div>



    <div class="mb-3">
        <label for="crear_notas" class="form-label">Notas</label>
        <textarea name="notas" class="form-control" id="crear_notas" rows="2"></textarea>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Cita
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Cancelar
        </button>
    </div>
</form>
