<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <div class="icono-caja">
                                    <i class="fas fa-tshirt me-2" style="color:#176B87;"></i>
                                </div>
                                PRENDAS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
                            </h2>
                            <a href="#" id="btn-nuevo-producto" class="btn dashboard-btn-primary">
                                <i class="fas fa-plus"></i>
                                <span class="d-none d-md-inline"> Agregar Prenda</span>
                                <span class="d-inline d-md-none"> Agregar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="productos-list">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs mb-3" id="tabProductosAtelier" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="confeccion-tab" data-bs-toggle="tab" data-bs-target="#confeccion" type="button" role="tab" aria-controls="confeccion" aria-selected="true">
                                    Confección
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="arreglo-tab" data-bs-toggle="tab" data-bs-target="#arreglo" type="button" role="tab" aria-controls="arreglo" aria-selected="false">
                                    Arreglos
                                </button>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content">
                            <!-- Confección -->
                            <div class="tab-pane fade show active" id="confeccion" role="tabpanel" aria-labelledby="confeccion-tab">
                                <input class="search form-control mb-3" placeholder="Buscar prenda, cliente, deuda..." id="search-confeccion" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-confeccion">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
        <th class="sort" data-sort="nombre_producto" style="width:28%;">Prenda</th>
        <th class="sort" data-sort="fecha_evento" style="width:12%;">Entrega</th>
        <th class="sort" data-sort="precio" style="width:12%;">Precio</th>
        <th class="sort" data-sort="deuda" style="width:12%;">Deuda</th>
        <th class="sort" data-sort="estado" style="width:16%;">Estado</th>
        <th class="sort" data-sort="cliente" style="width:16%;">Cliente</th>
        <th class="acciones text-center" style="width:4%;"></th>
    </tr>
                                        </thead>
                                        <tbody class="tbody">
                                            <?php
                                            foreach ($productos as $producto):
                                                $servicio = strtolower(trim($producto['tipo_servicio'] ?? ''));
                                                if (strpos($servicio, 'confecci') === false) continue;
                                            ?>
                                            <tr class="fila-seleccionable" data-href="../controllers/ProductosController.php?action=details&id_producto=<?php echo $producto['id_producto']; ?>">
                                                <td class="nombre_producto"><strong><?php echo htmlspecialchars($producto['nombre_producto']); ?></strong></td>
                                                <td class="fecha_evento">
                                                    <?php
                                                        if (!empty($producto['fecha_evento'])) {
                                                            echo htmlspecialchars(date('d/m/Y', strtotime($producto['fecha_evento'])));
                                                        } else {
                                                            echo '<span class="text-muted">-</span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="precio">
                                                    <?php echo isset($producto['precio']) ? number_format($producto['precio'], 2) . ' €' : '-'; ?>
                                                </td>
                                                <td class="deuda">
                                                    <?php
                                                        $pagado = isset($producto['pagado']) ? $producto['pagado'] : 0;
                                                        $deuda = isset($producto['precio']) ? $producto['precio'] - $pagado : 0;
                                                        $deudaClass = $deuda > 0 ? 'style="color:#c00;font-weight:bold;"' : '';
                                                        echo '<span '.$deudaClass.'>' . number_format($deuda, 2) . ' €</span>';
                                                    ?>
                                                </td>
                                                <td class="estado">
                                                    <?php
                                                        $estados = [
                                                            'pendiente'      => ['Pendiente',      'background:#bfc5ce; color:#555;'],
                                                            'patronado'      => ['Patronado',      'background:#a3bffa; color:#234;'],
                                                            'cortado'        => ['Cortado',        'background:#5bc0eb; color:#234;'],
                                                            'para_probar'    => ['Para probar',    'background:#ffe066; color:#7a5a00;'],
                                                            'para_modificar' => ['Para modificar', 'background:#ff922b; color:#fff;'],
                                                            'para_entregar'  => ['Para entregar',  'background:#51cf66; color:#234;'],
                                                            'entregado'      => ['Entregado',      'background:#099268; color:#fff;'],
                                                            'cancelado'      => ['Cancelado',      'background:#fa5252; color:#fff;']
                                                        ];
                                                        $estado = strtolower(str_replace(' ', '_', $producto['estado'] ?? ''));
                                                        if (isset($estados[$estado])) {
                                                            echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:7px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                                            echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                                        } else {
                                                            echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="cliente">
                                                    <?php
                                                        echo htmlspecialchars($producto['cliente'] ?? $producto['nombre_cliente'] ?? '-');
                                                    ?>
                                                </td>
                                                <td class="acciones text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                            <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="../controllers/ProductosController.php?action=details&id_producto=<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-editar-producto" data-id="<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-pen"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item btn-eliminar-producto text-danger" href="#" data-href="../controllers/ProductosController.php?action=delete&id_producto=<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-trash"></i> Eliminar
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Arreglos -->
                            <div class="tab-pane fade" id="arreglo" role="tabpanel" aria-labelledby="arreglo-tab">
                                <input class="search form-control mb-3" placeholder="Buscar prenda, cliente, deuda..." id="search-arreglo" />
                                <div class="table-responsive">
                                    <table class="table dashboard-table table-hover align-middle mb-0" id="tabla-arreglo">
                                        <thead style="background:#f8f9fa;">
                                            <tr>
        <th class="sort" data-sort="nombre_producto" style="width:28%;">Prenda</th>
        <th class="sort" data-sort="fecha_evento" style="width:12%;">Entrega</th>
        <th class="sort" data-sort="precio" style="width:12%;">Precio</th>
        <th class="sort" data-sort="deuda" style="width:12%;">Deuda</th>
        <th class="sort" data-sort="estado" style="width:16%;">Estado</th>
        <th class="sort" data-sort="cliente" style="width:16%;">Cliente</th>
        <th class="acciones text-center" style="width:4%;"></th>
    </tr>
                                        </thead>
                                        <tbody class="tbody">
                                            <?php
                                            foreach ($productos as $producto):
                                                $servicio = strtolower(trim($producto['tipo_servicio'] ?? ''));
                                                if (strpos($servicio, 'arreglo') === false) continue;
                                            ?>
                                            <tr class="fila-seleccionable" data-href="../controllers/ProductosController.php?action=details&id_producto=<?php echo $producto['id_producto']; ?>">
                                                <td class="nombre_producto"><strong><?php echo htmlspecialchars($producto['nombre_producto']); ?></strong></td>
                                                <td class="fecha_evento">
                                                    <?php
                                                        if (!empty($producto['fecha_evento'])) {
                                                            echo htmlspecialchars(date('d/m/Y', strtotime($producto['fecha_evento'])));
                                                        } else {
                                                            echo '<span class="text-muted">-</span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="precio">
                                                    <?php echo isset($producto['precio']) ? number_format($producto['precio'], 2) . ' €' : '-'; ?>
                                                </td>
                                                <td class="deuda">
                                                    <?php
                                                        $pagado = isset($producto['pagado']) ? $producto['pagado'] : 0;
                                                        $deuda = isset($producto['precio']) ? $producto['precio'] - $pagado : 0;
                                                        $deudaClass = $deuda > 0 ? 'style="color:#c00;font-weight:bold;"' : '';
                                                        echo '<span '.$deudaClass.'>' . number_format($deuda, 2) . ' €</span>';
                                                    ?>
                                                </td>
                                                <td class="estado">
                                                    <?php
                                                        $estados = [
                                                            'pendiente'      => ['Pendiente',      'background:#bfc5ce; color:#555;'],
                                                            'patronado'      => ['Patronado',      'background:#a3bffa; color:#234;'],
                                                            'cortado'        => ['Cortado',        'background:#5bc0eb; color:#234;'],
                                                            'para_probar'    => ['Para probar',    'background:#ffe066; color:#7a5a00;'],
                                                            'para_modificar' => ['Para modificar', 'background:#ff922b; color:#fff;'],
                                                            'para_entregar'  => ['Para entregar',  'background:#51cf66; color:#234;'],
                                                            'entregado'      => ['Entregado',      'background:#099268; color:#fff;'],
                                                            'cancelado'      => ['Cancelado',      'background:#fa5252; color:#fff;']
                                                        ];
                                                        $estado = strtolower(str_replace(' ', '_', $producto['estado'] ?? ''));
                                                        if (isset($estados[$estado])) {
                                                            echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:7px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                                            echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                                        } else {
                                                            echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="cliente">
                                                    <?php
                                                        echo htmlspecialchars($producto['cliente'] ?? $producto['nombre_cliente'] ?? '-');
                                                    ?>
                                                </td>
                                                <td class="acciones text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                            <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="../controllers/ProductosController.php?action=details&id_producto=<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-editar-producto" data-id="<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-pen"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item btn-eliminar-producto text-danger" href="#" data-href="../controllers/ProductosController.php?action=delete&id_producto=<?php echo $producto['id_producto']; ?>">
                                                                    <i class="fas fa-trash"></i> Eliminar
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <ul class="pagination mt-3"></ul>
                        <!-- Botón para abrir la leyenda de estados -->
                        <div class="d-flex justify-content-end mb-3">
                            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalLeyendaEstados">
                                <i class="fas fa-info-circle"></i> Leyenda de estados
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Leyenda de Estados -->
<div class="modal fade" id="modalLeyendaEstados" tabindex="-1" aria-labelledby="modalLeyendaEstadosLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: #f7fafd; border-bottom: 1px solid #e3e7ef;">
        <h5 class="modal-title" id="modalLeyendaEstadosLabel">
          <i class="fas fa-info-circle me-2" style="color:#176B87;"></i>
          Leyenda de estados
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group">
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#bfc5ce; color:#555;"></span>
            Pendiente: El pedido está pendiente de iniciar.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#a3bffa; color:#234;"></span>
            Patronado: El pedido está patronado.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#5bc0eb; color:#234;"></span>
            Cortado: El pedido está cortado.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#ffe066; color:#7a5a00;"></span>
            Para probar: El pedido está listo para probar.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#ff922b; color:#fff;"></span>
            Para modificar: El pedido está pendiente de modificaciones.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#51cf66; color:#234;"></span>
            Para entregar: El pedido está listo para entregar.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#099268; color:#fff;"></span>
            Entregado: El pedido ha sido entregado.
          </li>
          <li class="list-group-item d-flex align-items-center">
            <span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:10px;background:#fa5252; color:#fff;"></span>
            Cancelado: El pedido ha sido cancelado.
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Producto -->
<div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-labelledby="modalEditarProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR PRENDA DE ATELIER</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Modal Crear Producto -->
<div class="modal fade" id="modalCrearProducto" tabindex="-1" aria-labelledby="modalCrearProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title" style="color: #176B87;">
              <i class="fas fa-tshirt  me-2"></i> NUEVA PRENDA DE ATELIER
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<style>
.dashboard-table th, .dashboard-table td {
    vertical-align: middle;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dashboard-table th:first-child, .dashboard-table td:first-child {
    white-space: normal;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // List.js para Confección
    var listConfeccion = new List('confeccion', {
        valueNames: [ 'nombre_producto', 'fecha_evento', 'precio', 'deuda', 'estado', 'cliente' ],
        listClass: 'tbody',
        searchClass: 'search'
    });

    // List.js para Arreglos
    var listArreglo = new List('arreglo', {
        valueNames: [ 'nombre_producto', 'fecha_evento', 'precio', 'deuda', 'estado', 'cliente' ],
        listClass: 'tbody',
        searchClass: 'search'
    });

    // Navegación al hacer click en la fila (excepto en acciones)
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (
                e.target.closest('td.acciones') ||
                e.target.closest('.dropdown-menu') ||
                e.target.closest('.btn-group') ||
                e.target.closest('button') ||
                e.target.closest('a')
            ) return;
            document.querySelectorAll('.fila-seleccionable').forEach(r => r.classList.remove('selected-row'));
            this.classList.add('selected-row');
            window.location = this.dataset.href;
        });
    });

    // Abrir modal de creación por AJAX
    var btnNuevoProducto = document.getElementById('btn-nuevo-producto');
    if (btnNuevoProducto) {
        btnNuevoProducto.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('../controllers/ProductosController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearProducto .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearProducto'));
                    modal.show();
                });
        });
    }

    // Abrir modal de edición por AJAX
    document.querySelectorAll('.btn-editar-producto').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var idProducto = this.getAttribute('data-id');
            fetch('../controllers/ProductosController.php?action=edit&id_producto=' + idProducto + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarProducto .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarProducto'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de creación por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearProducto') {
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
                        title: '¡Producto creado!',
                        text: 'El producto se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearProducto'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearProducto .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarProducto') {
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
                        title: '¡Producto editado!',
                        text: 'El producto se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarProducto'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarProducto .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Modal de confirmación para eliminar (con aviso tras volver)
    document.querySelectorAll('.btn-eliminar-producto').forEach(function(btn) {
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
                    localStorage.setItem('productoEliminado', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar un producto
    if (localStorage.getItem('productoEliminado') === '1') {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'El producto se ha eliminado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        localStorage.removeItem('productoEliminado');
    }
});
</script>