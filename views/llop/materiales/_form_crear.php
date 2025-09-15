
<form method="post" id="formCrearMaterial" action="../controllers/MaterialesLlopController.php">
    <input type="hidden" name="accion" value="create">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="">Selecciona tipo</option>
                <option value="tela">Tela</option>
                <option value="botón">Botón</option>
                <option value="bies">Bies</option>
                <option value="hilo">Hilo</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" name="color" id="color" class="form-control">
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="disponible" name="disponible" value="1">
            <label class="form-check-label" for="disponible">Disponible</label>
        </div>
        <div class="col-md-12 mb-3">
            <label for="notas" class="form-label">Notas</label>
            <textarea name="notas" id="notas" class="form-control"></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Crear material</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    </div>
</form>