
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <div class="icono-caja">
                                    <i class="fas fa-boxes-stacked me-2" style="color:#176B87;"></i>
                                </div>
                                MATERIALES
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Llop</span>
                            </h2>
                            <a href="#" id="btn-nuevo-material" class="btn dashboard-btn-primary">
                                <i class="fas fa-plus"></i>
                                <span class="d-none d-md-inline">Agregar material</span>
                                <span class="d-inline d-md-none">Agregar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="materiales-list">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs mb-3" id="tabMateriales" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="telas-tab" data-bs-toggle="tab" data-bs-target="#telas" type="button" role="tab" aria-controls="telas" aria-selected="true">
                                    Telas
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="botones-tab" data-bs-toggle="tab" data-bs-target="#botones" type="button" role="tab" aria-controls="botones" aria-selected="false">
                                    Botones
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="bieses-tab" data-bs-toggle="tab" data-bs-target="#bieses" type="button" role="tab" aria-controls="bieses" aria-selected="false">
                                    Bieses
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="hilos-tab" data-bs-toggle="tab" data-bs-target="#hilos" type="button" role="tab" aria-controls="hilos" aria-selected="false">
                                    Hilos
                                </button>
                            </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <!-- Telas -->
                            <div class="tab-pane fade show active" id="telas" role="tabpanel" aria-labelledby="telas-tab">
                                <input class="search form-control mb-3" placeholder="Buscar tela..." id="search-telas" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-telas">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
                                                <th class="sort" data-sort="nombre">Nombre</th>
        <th class="sort" data-sort="color">Color</th>
        <th class="sort" data-sort="disponible">Disponible</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="list">
                                            <?php foreach ($materiales as $material): ?>
                                                <?php if (strtolower($material['tipo']) === 'tela'): ?>
                                                <tr>
                                                    <td class="nombre"><?php echo htmlspecialchars($material['nombre']); ?></td>
                                                    <td class="color"><?php echo htmlspecialchars($material['color']); ?></td>
                                                    <td class="disponible">
                                                        <?php if ($material['disponible']): ?>
                                                            <span class="badge bg-success">Sí</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="notas"><?php echo htmlspecialchars($material['notas']); ?></td>
                                                    <td class="acciones text-center">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a class="dropdown-item btn-editar-material" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-pen"></i> Editar
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item btn-eliminar-material text-danger" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-trash"></i> Eliminar
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Botones -->
                            <div class="tab-pane fade" id="botones" role="tabpanel" aria-labelledby="botones-tab">
                                <input class="search form-control mb-3" placeholder="Buscar botón..." id="search-botones" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-botones">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
                                                <th class="sort" data-sort="nombre">Nombre</th>
        <th class="sort" data-sort="color">Color</th>
        <th class="sort" data-sort="disponible">Disponible</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="list">
                                            <?php foreach ($materiales as $material): ?>
                                                <?php if (strtolower($material['tipo']) === 'botón' || strtolower($material['tipo']) === 'boton'): ?>
                                                <tr>
                                                    <td class="nombre"><?php echo htmlspecialchars($material['nombre']); ?></td>
                                                    <td class="color"><?php echo htmlspecialchars($material['color']); ?></td>
                                                    <td class="disponible">
                                                        <?php if ($material['disponible']): ?>
                                                            <span class="badge bg-success">Sí</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="notas"><?php echo htmlspecialchars($material['notas']); ?></td>
                                                    <td class="acciones text-center">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a class="dropdown-item btn-editar-material" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-pen"></i> Editar
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item btn-eliminar-material text-danger" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-trash"></i> Eliminar
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Bieses -->
                            <div class="tab-pane fade" id="bieses" role="tabpanel" aria-labelledby="bieses-tab">
                                <input class="search form-control mb-3" placeholder="Buscar bies..." id="search-bieses" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-bieses">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
                                                <th class="sort" data-sort="nombre">Nombre</th>
        <th class="sort" data-sort="color">Color</th>
        <th class="sort" data-sort="disponible">Disponible</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="list">
                                            <?php foreach ($materiales as $material): ?>
                                                <?php if (strtolower($material['tipo']) === 'bies'): ?>
                                                <tr>
                                                    <td class="nombre"><?php echo htmlspecialchars($material['nombre']); ?></td>
                                                    <td class="color"><?php echo htmlspecialchars($material['color']); ?></td>
                                                    <td class="disponible">
                                                        <?php if ($material['disponible']): ?>
                                                            <span class="badge bg-success">Sí</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="notas"><?php echo htmlspecialchars($material['notas']); ?></td>
                                                    <td class="acciones text-center">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a class="dropdown-item btn-editar-material" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-pen"></i> Editar
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item btn-eliminar-material text-danger" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-trash"></i> Eliminar
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Hilos -->
                            <div class="tab-pane fade" id="hilos" role="tabpanel" aria-labelledby="hilos-tab">
                                <input class="search form-control mb-3" placeholder="Buscar hilo..." id="search-hilos" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-hilos">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
                                                <th class="sort" data-sort="nombre">Nombre</th>
        <th class="sort" data-sort="color">Color</th>
        <th class="sort" data-sort="disponible">Disponible</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="list">
                                            <?php foreach ($materiales as $material): ?>
                                                <?php if (strtolower($material['tipo']) === 'hilo' || strtolower($material['tipo']) === 'hilos'): ?>
                                                <tr>
                                                    <td class="nombre"><?php echo htmlspecialchars($material['nombre']); ?></td>
                                                    <td class="color"><?php echo htmlspecialchars($material['color']); ?></td>
                                                    <td class="disponible">
                                                        <?php if ($material['disponible']): ?>
                                                            <span class="badge bg-success">Sí</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="notas"><?php echo htmlspecialchars($material['notas']); ?></td>
                                                    <td class="acciones text-center">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a class="dropdown-item btn-editar-material" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-pen"></i> Editar
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item btn-eliminar-material text-danger" href="#" data-id="<?php echo $material['id_material']; ?>">
                                                                        <i class="fas fa-trash"></i> Eliminar
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php if (empty($materiales)): ?>
                            <div class="text-center text-muted py-4">No hay materiales registrados.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Crear Material -->
<div class="modal fade" id="modalCrearMaterial" tabindex="-1" aria-labelledby="modalCrearMaterialLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-boxes-stacked" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">NUEVO MATERIAL</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<!-- Modal Editar Material -->
<div class="modal fade" id="modalEditarMaterial" tabindex="-1" aria-labelledby="modalEditarMaterialLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-boxes-stacked" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR MATERIAL</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // List.js para cada pestaña SOLO si hay al menos una fila
    if (document.querySelector('#telas .list tr')) {
        var listTelas = new List('telas', {
            valueNames: [ 'nombre', 'color', 'disponible', 'notas' ],
            listClass: 'list',
            searchClass: 'search'
        });
    }
    if (document.querySelector('#botones .list tr')) {
        var listBotones = new List('botones', {
            valueNames: [ 'nombre', 'color', 'disponible', 'notas' ],
            listClass: 'list',
            searchClass: 'search'
        });
    }
    if (document.querySelector('#bieses .list tr')) {
        var listBieses = new List('bieses', {
            valueNames: [ 'nombre', 'color', 'disponible', 'notas' ],
            listClass: 'list',
            searchClass: 'search'
        });
    }
    if (document.querySelector('#hilos .list tr')) {
        var listHilos = new List('hilos', {
            valueNames: [ 'nombre', 'color', 'disponible', 'notas' ],
            listClass: 'list',
            searchClass: 'search'
        });
    }

    // Botón Nuevo Material (abre modal y carga formulario por AJAX)
    var btnNuevoMaterial = document.getElementById('btn-nuevo-material');
    if (btnNuevoMaterial) {
        btnNuevoMaterial.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('/controllers/MaterialesLlopController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearMaterial .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearMaterial'));
                    modal.show();
                });
        });
    }

    // Botón Editar Material (abre modal y carga formulario por AJAX)
    document.querySelectorAll('.btn-editar-material').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idMaterial = this.getAttribute('data-id');
            fetch('/controllers/MaterialesLlopController.php?action=edit&id_material=' + idMaterial + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarMaterial .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarMaterial'));
                    modal.show();
                });
        });
    });

    // Eliminar material con SweetAlert2
    document.querySelectorAll('.btn-eliminar-material').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idMaterial = this.getAttribute('data-id');
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/controllers/MaterialesLlopController.php?action=delete&id_material=' + idMaterial, {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.text())
                    .then(data => {
                        if (data.trim().toLowerCase() === 'ok') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: 'El material se ha eliminado correctamente.',
                                timer: 1200,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                location.reload();
                            }, 1200);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No se pudo eliminar el material.'
                            });
                        }
                    });
                }
            });
        });
    });

    // Enviar el formulario de creación por AJAX
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearMaterial') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch('/controllers/MaterialesLlopController.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Material creado!',
                        text: 'El material se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearMaterial'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearMaterial .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Enviar el formulario de edición por AJAX
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarMaterial') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch('/controllers/MaterialesLlopController.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Material editado!',
                        text: 'El material se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarMaterial'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarMaterial .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>