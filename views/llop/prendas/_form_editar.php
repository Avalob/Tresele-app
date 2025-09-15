
<form id="formEditarPrendaLlop" method="post" action="../controllers/LlopPrendasController.php" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="edit">
    <input type="hidden" name="id_prenda" value="<?php echo $prenda['id_prenda']; ?>">

    <div class="mb-3">
        <label for="nombre_prenda" class="form-label">Nombre de la prenda</label>
        <input type="text" class="form-control" id="nombre_prenda" name="nombre_prenda" value="<?php echo htmlspecialchars($prenda['nombre_prenda']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio (€)</label>
        <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($prenda['precio']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="temporada" class="form-label">Temporada</label>
        <select class="form-select" id="temporada" name="temporada" required>
            <option value="invierno" <?php if ($prenda['temporada'] == 'invierno') echo 'selected'; ?>>Invierno</option>
            <option value="verano" <?php if ($prenda['temporada'] == 'verano') echo 'selected'; ?>>Verano</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="anio_temporada" class="form-label">Año temporada</label>
        <input type="number" class="form-control" id="anio_temporada" name="anio_temporada" value="<?php echo htmlspecialchars($prenda['anio_temporada']); ?>" required>
    </div>

    <div class="mb-3">
        <label for="notas" class="form-label">Notas</label>
        <textarea class="form-control" id="notas" name="notas" rows="2"><?php echo htmlspecialchars($prenda['notas']); ?></textarea>
    </div>



    <div class="text-end">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> Guardar cambios
        </button>
    </div>
</form>