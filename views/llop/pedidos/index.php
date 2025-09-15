
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <div class="icono-caja">
                                    <i class="fas fa-clipboard-list me-2"></i>
                                </div>
                                PEDIDOS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Llop</span>
                            </h2>
                            <a href="#" id="btn-nuevo-pedido-llop" class="btn dashboard-btn-primary">
                                <i class="fas fa-plus"></i>
                                <span class="d-none d-md-inline"> Agregar Pedido</span>
                                <span class="d-inline d-md-none"> Agregar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="pedidos-list">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs mb-3" id="tabPedidosLlop" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="coleccion-tab" data-bs-toggle="tab" data-bs-target="#coleccion" type="button" role="tab" aria-controls="coleccion" aria-selected="true">
                                    Colección
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reposicion-tab" data-bs-toggle="tab" data-bs-target="#reposicion" type="button" role="tab" aria-controls="reposicion" aria-selected="false">
                                    Reposición
                                </button>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content">
                            <!-- Colección -->
                            <div class="tab-pane fade show active" id="coleccion" role="tabpanel" aria-labelledby="coleccion-tab">
                                <input class="search form-control mb-3" placeholder="Buscar pedido, prenda, estado, notas..." id="search-coleccion" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-coleccion">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
        <th class="sort" data-sort="nombre_prenda">Prenda</th>
        <th class="sort" data-sort="fecha_entrega">Entrega</th>
        <th class="sort" data-sort="estado">Estado</th>
        <th class="sort" data-sort="precio">Precio (€)</th>
        <th class="sort" data-sort="pagado">Pagado</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
    </tr>
                                        </thead>
                                        <tbody class="tbody">
                                            <?php if (!empty($pedidos_coleccion)): ?>
                                                <?php foreach ($pedidos_coleccion as $pedido): ?>
                                                    <tr class="fila-seleccionable" data-href="/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $pedido['id_pedido']; ?>">
                                                        <td class="nombre_prenda"><?php echo htmlspecialchars($pedido['nombre_prenda']); ?></td>
                                                        <td style="font-weight:bold;" class="fecha_entrega"><?php echo date('d/m/Y', strtotime($pedido['fecha_entrega'])); ?></td>
                                                        <td class="estado">
                                                            <?php
                                                                $estados = [
                                                                    'pendiente'  => ['Pendiente',  'background:#bfc5ce; color:#555;'],
                                                                    'cortado'    => ['Cortado',    'background:#5bc0eb; color:#234;'],
                                                                    'terminado'  => ['Terminado',  'background:#51cf66; color:#234;'],
                                                                    'entregado'  => ['Entregado',  'background:#099268; color:#fff;'],
                                                                    'cancelado'  => ['Cancelado',  'background:#fa5252; color:#fff;']
                                                                ];
                                                                $estado = strtolower($pedido['estado'] ?? 'pendiente');
                                                                if (isset($estados[$estado])) {
                                                                    echo '<span style="display:inline-block;padding:2px 10px;border-radius:8px;font-size:13px;font-weight:500;'.$estados[$estado][1].'">'.$estados[$estado][0].'</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td class="precio"><?php echo number_format($pedido['precio'], 2); ?></td>
                                                        <td class="pagado">
                                                            <?php
                                                                if ($pedido['pagado']) {
                                                                    echo '<span class="badge bg-success">Sí</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-secondary">No</span>';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td class="notas">
                                                            <?php
                                                                $notas = $pedido['notas'] ?? '';
                                                                echo htmlspecialchars(mb_strimwidth($notas, 0, 30, '...'));
                                                            ?>
                                                            <span class="notas-completas" style="display:none;"><?php echo htmlspecialchars($notas); ?></span>
                                                        </td>
                                                        <td class="acciones text-center">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                    <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                                </button>
                                                                <ul class="dropdown-menu">
                                                                    <li>
                                                                        <a class="dropdown-item" href="/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $pedido['id_pedido']; ?>">
                                                                            <i class="fas fa-eye"></i> Ver
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item btn-eliminar-pedido" href="#" data-href="/controllers/LlopPedidosController.php?action=delete&id_pedido=<?php echo $pedido['id_pedido']; ?>">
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
                                                    <td colspan="7" class="text-center text-muted">No se encontraron pedidos de colección.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Reposición -->
                            <div class="tab-pane fade" id="reposicion" role="tabpanel" aria-labelledby="reposicion-tab">
                                <input class="search form-control mb-3" placeholder="Buscar pedido, prenda, estado, notas..." id="search-reposicion" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-reposicion">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
        <th class="sort" data-sort="nombre_prenda">Prenda</th>
        <th class="sort" data-sort="fecha_entrega">Entrega</th>
        <th class="sort" data-sort="estado">Estado</th>
        <th class="sort" data-sort="precio">Precio (€)</th>
        <th class="sort" data-sort="pagado">Pagado</th>
        <th class="sort" data-sort="notas">Notas</th>
        <th class="text-center"></th>
    </tr>
                                        </thead>
                                        <tbody class="tbody">
                                            <?php if (!empty($pedidos_reposicion)): ?>
                                                <?php foreach ($pedidos_reposicion as $pedido): ?>
                                                    <tr class="fila-seleccionable" data-href="/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $pedido['id_pedido']; ?>">
                                                        <td class="nombre_prenda"><?php echo htmlspecialchars($pedido['nombre_prenda']); ?></td>
                                                        <td style="font-weight:bold;" class="fecha_entrega"><?php echo date('d/m/Y', strtotime($pedido['fecha_entrega'])); ?></td>
                                                        <td class="estado">
                                                            <?php
                                                                $estados = [
                                                                    'pendiente'  => ['Pendiente',  'background:#bfc5ce; color:#555;'],
                                                                    'cortado'    => ['Cortado',    'background:#5bc0eb; color:#234;'],
                                                                    'terminado'  => ['Terminado',  'background:#51cf66; color:#234;'],
                                                                    'entregado'  => ['Entregado',  'background:#099268; color:#fff;'],
                                                                    'cancelado'  => ['Cancelado',  'background:#fa5252; color:#fff;']
                                                                ];
                                                                $estado = strtolower($pedido['estado'] ?? 'pendiente');
                                                                if (isset($estados[$estado])) {
                                                                    echo '<span style="display:inline-block;padding:2px 10px;border-radius:8px;font-size:13px;font-weight:500;'.$estados[$estado][1].'">'.$estados[$estado][0].'</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td class="precio"><?php echo number_format($pedido['precio'], 2); ?></td>
                                                        <td class="pagado">
                                                            <?php
                                                                if ($pedido['pagado']) {
                                                                    echo '<span class="badge bg-success">Sí</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-secondary">No</span>';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td class="notas">
                                                            <?php
                                                                $notas = $pedido['notas'] ?? '';
                                                                echo htmlspecialchars(mb_strimwidth($notas, 0, 30, '...'));
                                                            ?>
                                                            <span class="notas-completas" style="display:none;"><?php echo htmlspecialchars($notas); ?></span>
                                                        </td>
                                                        <td class="acciones text-center">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                                    <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                                </button>
                                                                <ul class="dropdown-menu">
                                                                    <li>
                                                                        <a class="dropdown-item" href="/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $pedido['id_pedido']; ?>">
                                                                            <i class="fas fa-eye"></i> Ver
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item btn-eliminar-pedido" href="#" data-href="/controllers/LlopPedidosController.php?action=delete&id_pedido=<?php echo $pedido['id_pedido']; ?>">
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
                                                    <td colspan="7" class="text-center text-muted">No se encontraron pedidos de reposición.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <ul class="pagination mt-3"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Crear Pedido Llop -->
<div class="modal fade" id="modalCrearPedidoLlop" tabindex="-1" aria-labelledby="modalCrearPedidoLlopLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-clipboard-list" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">NUEVO PEDIDO</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<style>
.notas-completas { display: none; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // List.js para Colección
    var listColeccion = new List('coleccion', {
        valueNames: [ 'nombre_prenda', 'fecha_entrega', 'estado', 'precio', 'pagado', 'notas' ],
        listClass: 'tbody',
        searchClass: 'search'
    });

    // List.js para Reposición
    var listReposicion = new List('reposicion', {
        valueNames: [ 'nombre_prenda', 'fecha_entrega', 'estado', 'precio', 'pagado', 'notas' ],
        listClass: 'tbody',
        searchClass: 'search'
    });

    // Eliminar pedido with SweetAlert2
    document.querySelectorAll('.btn-eliminar-pedido').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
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
                    localStorage.setItem('pedidoEliminado', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar un pedido
    if (localStorage.getItem('pedidoEliminado') === '1') {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'El pedido se ha eliminado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        localStorage.removeItem('pedidoEliminado');
    }

    // Navegación al hacer click en la fila (excepto en acciones)
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (e.target.closest('.acciones, .dropdown-menu, .btn-group, button')) return;
            var href = this.getAttribute('data-href');
            if (href) {
                window.location.href = href;
            }
        });
    });

    // Botón Nuevo Pedido (abre modal y carga formulario por AJAX)
    var btnNuevoPedido = document.getElementById('btn-nuevo-pedido-llop');
    if (btnNuevoPedido) {
        btnNuevoPedido.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('/controllers/LlopPedidosController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearPedidoLlop .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearPedidoLlop'));
                    modal.show();
                });
        });
    }

    // Enviar el formulario de creación de pedido por AJAX
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearPedidoLlop') {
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
                        title: '¡Pedido creado!',
                        text: 'El pedido se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearPedidoLlop'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearPedidoLlop .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>