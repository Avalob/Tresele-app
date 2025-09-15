

<form id="formEditarCita" action="/controllers/CitasController.php?action=update&id_cita=<?php echo htmlspecialchars($cita['id_cita']); ?>" method="post">
    <input type="hidden" name="accion" value="edit">
    <input type="hidden" name="id_cita" id="edit_id_cita" value="<?php echo htmlspecialchars($cita['id_cita'] ?? ''); ?>">
    <input type="hidden" name="id_cliente" id="edit_id_cliente" value="<?php echo htmlspecialchars($cita['id_cliente'] ?? ''); ?>">

    <!-- Caja visual para datos del cliente -->
    <div class="mb-3 p-3 rounded" style="background:#f8f9fa; border:1px solid #e5e7eb;">
        <div class="mb-1" style="font-size:13px; color:#888;">Datos del cliente</div>
        <div class="dashboard-label mb-0" style="font-size:14px;">Cliente</div>
        <div class="dashboard-value fw-bold" id="edit_nombre_cliente" style="font-size:16px;">
            <?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?>
        </div>
        <div class="dashboard-label mb-0" style="font-size:14px;">Correo</div>
        <div class="dashboard-value" id="edit_correo" style="font-size:13px; color:#555;">
            <?php echo htmlspecialchars($cliente['correo'] ?? ''); ?>
        </div>
        <div class="dashboard-label mb-0" style="font-size:14px;">Dirección</div>
        <div class="dashboard-value" id="edit_direccion" style="font-size:13px; color:#555;">
            <?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>
        </div>
    </div>

    <hr class="my-3" style="border-color:#f0f1f6;">

    <div class="mb-3">
        <div class="dashboard-label">Producto Asociado</div>
        <select name="id_producto" class="form-control mb-2" id="edit_id_producto">
            <option value="">Sin producto</option>
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $prod): ?>
                    <option value="<?php echo $prod['id_producto']; ?>"
                        <?php if (($cita['id_producto'] ?? '') == $prod['id_producto']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($prod['nombre_producto']); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="edit_notas" class="dashboard-label mb-1"><strong>Notas:</strong></label>
        <textarea name="notas" class="form-control form-control-sm" rows="2" id="edit_notas"><?php echo htmlspecialchars($cita['notas'] ?? ''); ?></textarea>
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Fecha y Hora</div>
        <input type="datetime-local" name="fecha_cita" class="form-control form-control-sm mb-2" id="edit_fecha_cita"
            value="<?php echo isset($cita['fecha_cita']) ? date('Y-m-d\TH:i', strtotime($cita['fecha_cita'])) : ''; ?>" required>
    </div>

    <div class="mb-3">
        <div class="dashboard-label">Tipo de Cita</div>
        <select name="tipo_cita" class="form-control form-control-sm mb-2" id="edit_tipo_cita" required>
            <option value="primera" <?php if (($cita['tipo_cita'] ?? '') == 'primera') echo 'selected'; ?>>Primera</option>
            <option value="prueba" <?php if (($cita['tipo_cita'] ?? '') == 'prueba') echo 'selected'; ?>>Prueba</option>
            <option value="seguimiento" <?php if (($cita['tipo_cita'] ?? '') == 'seguimiento') echo 'selected'; ?>>Seguimiento</option>
            <option value="entrega" <?php if (($cita['tipo_cita'] ?? '') == 'entrega') echo 'selected'; ?>>Entrega</option>
            <option value="final" <?php if (($cita['tipo_cita'] ?? '') == 'final') echo 'selected'; ?>>Final</option>
        </select>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    var selectCliente = document.getElementById('crear_id_cliente');
    var selectProducto = document.getElementById('crear_id_producto');

    // Mostrar datos del cliente seleccionado
    if (selectCliente) {
        selectCliente.addEventListener('change', function() {
            var option = selectCliente.options[selectCliente.selectedIndex];
            document.getElementById('crear_nombre_cliente').textContent = option.getAttribute('data-nombre') || '';
            document.getElementById('crear_correo').textContent = option.getAttribute('data-correo') || '';
            document.getElementById('crear_direccion').textContent = option.getAttribute('data-direccion') || '';

            // AJAX para cargar productos del cliente seleccionado
            var idCliente = selectCliente.value;
            if (idCliente && selectProducto) {
                fetch('../controllers/CitasController.php?action=getProductosPorCliente&id_cliente=' + idCliente)
                    .then(response => response.json())
                    .then(productos => {
                        // Limpiar opciones actuales
                        selectProducto.innerHTML = '<option value="">Sin producto</option>';
                        // Agregar nuevas opciones
                        productos.forEach(function(prod) {
                            var opt = document.createElement('option');
                            opt.value = prod.id_producto;
                            opt.textContent = prod.nombre_producto;
                            selectProducto.appendChild(opt);
                        });
                    });
            } else if (selectProducto) {
                // Si no hay cliente seleccionado, solo deja la opción por defecto
                selectProducto.innerHTML = '<option value="">Sin producto</option>';
            }
        });
    }
});
</script>