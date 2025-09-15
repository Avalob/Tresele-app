
<form id="formCrearPrendaLlop" method="post" action="../controllers/LlopPrendasController.php">
    <input type="hidden" name="accion" value="create">

    <div class="mb-3">
        <label for="nombre_prenda" class="form-label">Nombre de la prenda</label>
        <input type="text" class="form-control" id="nombre_prenda" name="nombre_prenda" required>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio (€)</label>
        <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
    </div>

    <div class="mb-3">
        <label for="temporada" class="form-label">Temporada</label>
        <select class="form-select" id="temporada" name="temporada" required>
            <option value="invierno">Invierno</option>
            <option value="verano">Verano</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="anio_temporada" class="form-label">Año temporada</label>
        <input type="number" class="form-control" id="anio_temporada" name="anio_temporada" required>
    </div>

    <div class="mb-3">
        <label for="notas" class="form-label">Notas</label>
        <textarea class="form-control" id="notas" name="notas" rows="2"></textarea>
    </div>

    <div class="mb-3">
        <label for="ficha_tecnica" class="form-label">Ficha técnica</label>
        <textarea class="form-control" id="ficha_tecnica" name="ficha_tecnica" rows="2"></textarea>
    </div>

    <div class="text-end">
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save"></i> Crear prenda
        </button>
    </div>
</form>