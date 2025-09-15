
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal en caja igual que citas -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-users me-2" style="color:#176B87;"></i>
                                CLIENTES
                                    <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
                            </h2>
                            <a href="#" id="btn-nuevo-cliente" class="btn dashboard-btn-primary">
    <i class="fas fa-plus"></i>
    <span style="display:inline;" class="d-none d-md-inline"> Agregar Cliente</span>
    <span style="display:inline;" class="d-inline d-md-none"> Agregar</span>
</a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="clientes-list">
                        <input class="search form-control mb-3" placeholder="Buscar cliente, teléfono, correo..." />
                        <div class="table-responsive">
                            <table class="table dashboard-table table-hover align-middle mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th class="sort" data-sort="nombre">Nombre</th>
                                        <th class="sort" data-sort="telefono">Teléfono</th>
                                        <th class="sort" data-sort="correo">Correo</th>
                                        <th class="sort" data-sort="direccion">Dirección</th>
                                        <th class="acciones text-center"></th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <?php if (!empty($clientes)): ?>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <tr class="fila-seleccionable" data-href="../controllers/ClientesController.php?action=show&id_cliente=<?php echo $cliente['id_cliente']; ?>">
                                                <td class="nombre"><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                                                <td class="telefono"><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                                                <td class="correo"><?php echo htmlspecialchars($cliente['correo']); ?></td>
                                                <td class="direccion"><?php echo htmlspecialchars($cliente['direccion']); ?></td>
                                                <td class="acciones text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                            <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="../controllers/ClientesController.php?action=show&id_cliente=<?php echo $cliente['id_cliente']; ?>">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-editar-cliente" data-id="<?php echo $cliente['id_cliente']; ?>">
                                                                    <i class="fas fa-pen"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item btn-eliminar-cliente text-danger" href="#" data-href="../controllers/ClientesController.php?action=delete&id_cliente=<?php echo $cliente['id_cliente']; ?>">
                                                                    <i class="fas fa-trash"></i> Eliminar
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No se encontraron clientes.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <ul class="pagination mt-3"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Editar Cliente -->
<div class="modal fade" id="modalEditarCliente" tabindex="-1" aria-labelledby="modalEditarClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-user" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR CLIENTE</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Modal Crear Cliente -->
<div class="modal fade" id="modalCrearCliente" tabindex="-1" aria-labelledby="modalCrearClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title" style="color: #176B87;">
              <i class="fas fa-user-plus me-2"></i> NUEVO CLIENTE DE ATELIER
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar List.js para el buscador de clientes
    var options = {
        valueNames: [ 'id_cliente', 'nombre', 'telefono', 'correo', 'direccion' ],
        page: 10,
        pagination: true
    };
    var clientesList = new List('clientes-list', options);

    // Botón Nuevo Cliente (abre modal y carga formulario por AJAX)
    var btnNuevoCliente = document.getElementById('btn-nuevo-cliente');
    if (btnNuevoCliente) {
        btnNuevoCliente.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('/controllers/ClientesController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearCliente .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearCliente'));
                    modal.show();
                });
        });
    }

    // Abrir modal de edición por AJAX
    document.querySelectorAll('.btn-editar-cliente').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idCliente = this.getAttribute('data-id');
            fetch('/controllers/ClientesController.php?action=edit&id_cliente=' + idCliente + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarCliente .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarCliente'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de creación por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearCliente') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Cliente creado!',
                        text: 'El cliente se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearCliente'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearCliente .modal-body').innerHTML = data;
                }
            });
        }
        // Enviar el formulario de edición por AJAX y mostrar alerta
        if (e.target && e.target.id === 'formEditarCliente') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Cliente editado!',
                        text: 'El cliente se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarCliente'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarCliente .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Confirmación SweetAlert2 para eliminar cliente (con aviso tras volver)
    document.querySelectorAll('.btn-eliminar-cliente').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var href = this.getAttribute('data-href');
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
                    // Guardar un flag en localStorage para mostrar el aviso tras recargar
                    localStorage.setItem('clienteEliminado', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar un cliente
    if (localStorage.getItem('clienteEliminado') === '1') {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'El cliente se ha eliminado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        localStorage.removeItem('clienteEliminado');
    }

    // Navegación al hacer click en la fila (excepto si el click fue en la columna de acciones)
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (
                e.target.closest('td.acciones') ||
                e.target.closest('.dropdown-menu') ||
                e.target.closest('.btn-group') ||
                e.target.closest('button') ||
                e.target.closest('a')
            ) {
                return;
            }
            document.querySelectorAll('.fila-seleccionable').forEach(r => r.classList.remove('selected-row'));
            this.classList.add('selected-row');
            window.location = this.dataset.href;
        });
    });
});
</script>