

<form id="formEditarLlop" action="/controllers/LlopDatosController.php?action=edit&modal=1" method="post">
    <input type="hidden" name="id" id="edit_id_llop" value="<?php echo htmlspecialchars($llop['id'] ?? ''); ?>">
    <input type="hidden" name="accion" value="edit">

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <div class="dashboard-label">Nombre empresa</div>
                <input type="text" name="nombre_empresa" class="form-control" required
                       value="<?php echo htmlspecialchars($llop['nombre_empresa'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Dirección tiendas</div>
                <textarea name="direccion_tiendas" class="form-control" rows="2"><?php echo htmlspecialchars($llop['direccion_tiendas'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Correo empresa</div>
                <input type="email" name="correo_empresa" class="form-control"
                       value="<?php echo htmlspecialchars($llop['correo_empresa'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Página web</div>
                <input type="text" name="pagina_web" class="form-control"
                       value="<?php echo htmlspecialchars($llop['pagina_web'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Redes sociales</div>
                <textarea name="redes_sociales" class="form-control" rows="2"><?php echo htmlspecialchars($llop['redes_sociales'] ?? ''); ?></textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <div class="dashboard-label">Nombre diseñador</div>
                <input type="text" name="nombre_disenador" class="form-control"
                       value="<?php echo htmlspecialchars($llop['nombre_disenador'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Teléfono diseñador</div>
                <input type="text" name="telefono_disenador" class="form-control"
                       value="<?php echo htmlspecialchars($llop['telefono_disenador'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Email diseñador</div>
                <input type="email" name="email_disenador" class="form-control"
                       value="<?php echo htmlspecialchars($llop['email_disenador'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Fecha de inicio</div>
                <input type="date" name="fecha_inicio" class="form-control"
                       value="<?php echo htmlspecialchars($llop['fecha_inicio'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <div class="dashboard-label">Notas</div>
                <textarea name="notas" class="form-control" rows="2"><?php echo htmlspecialchars($llop['notas'] ?? ''); ?></textarea>
            </div>
        </div>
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