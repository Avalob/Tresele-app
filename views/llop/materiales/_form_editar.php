
<form method="post" id="formEditarMaterial" action="../controllers/MaterialesLlopController.php">
    <input type="hidden" name="accion" value="edit">
    <input type="hidden" name="id_material" value="<?php echo $material['id_material']; ?>">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo htmlspecialchars($material['nombre']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="">Selecciona tipo</option>
                <option value="tela" <?php if (strtolower($material['tipo']) == 'tela') echo 'selected'; ?>>Tela</option>
                <option value="botón" <?php if (strtolower($material['tipo']) == 'botón') echo 'selected'; ?>>Botón</option>
                <option value="boton" <?php if (strtolower($material['tipo']) == 'boton') echo 'selected'; ?>>Boton</option>
                <option value="bies" <?php if (strtolower($material['tipo']) == 'bies') echo 'selected'; ?>>Bies</option>
                <option value="hilo" <?php if (strtolower($material['tipo']) == 'hilo') echo 'selected'; ?>>Hilo</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" name="color" id="color" class="form-control" value="<?php echo htmlspecialchars($material['color']); ?>">
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="disponible" name="disponible" value="1" <?php if ($material['disponible']) echo 'checked'; ?>>
            <label class="form-check-label" for="disponible">Disponible</label>
        </div>
        <div class="col-md-12 mb-3">
            <label for="notas" class="form-label">Notas</label>
            <textarea name="notas" id="notas" class="form-control"><?php echo htmlspecialchars($material['notas']); ?></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    </div>
</form>