<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal y botón a la derecha -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
    <div class="icono-caja">
                                            <i class="fas fa-calendar-check me-2" ></i>
                                        </div>
    CITAS
    <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
</h2>
                            <a href="#" id="btn-nueva-cita" class="btn dashboard-btn-primary">
    <i class="fas fa-plus"></i>
    <span class="d-none d-md-inline"> Agregar Cita</span>
    <span class="d-inline d-md-none"> Agregar</span>
</a>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section" id="citas-list">
                        <input class="search form-control mb-3" placeholder="Buscar cita, cliente, servicio..." />
                        <div class="table-responsive">
                            <table class="table dashboard-table table-hover align-middle mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                      
                                        <th class="sort" data-sort="fecha_cita">Fecha de Cita</th>
                                        <th class="sort" data-sort="nombre_cliente">Cliente</th>
                                        <th class="sort" data-sort="tipo_cita">Tipo de Cita</th>
                                        <th class="sort" data-sort="nombre_producto">Prenda</th>
                                        <th class="sort" data-sort="tipo_servicio">Tipo de Servicio</th>
                                        <th class="sort" data-sort="fecha_evento">Entrega</th>
                                        <th class="text-center"></th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <?php if (!empty($citas)): ?>
                                        <?php foreach ($citas as $cita): ?>
                                            <?php
                                                $cliente = null;
                                                foreach ($clientes as $cli) {
                                                    if ($cli['id_cliente'] == $cita['id_cliente']) {
                                                        $cliente = $cli;
                                                        break;
                                                    }
                                                }
                                                $producto = null;
                                                foreach ($productos as $prod) {
                                                    if ($prod['id_producto'] == $cita['id_producto']) {
                                                        $producto = $prod;
                                                        break;
                                                    }
                                                }
                                                // Etiquetas y clases para tipo de cita
                                                $tipo = $cita['tipo_cita'] ?? '';
                                                $etiquetas = [
                                                    'primera' => 'Primera',
                                                    'prueba' => 'Prueba',
                                                    'seguimiento' => 'Seguimiento',
                                                    'entrega' => 'Entrega',
                                                    'final' => 'Final'
                                                ];
                                                $clases = [
                                                    'primera' => 'badge-tipo badge-tipo-primera',
                                                    'prueba' => 'badge-tipo badge-tipo-prueba',
                                                    'seguimiento' => 'badge-tipo badge-tipo-seguimiento',
                                                    'entrega' => 'badge-tipo badge-tipo-entrega',
                                                    'final' => 'badge-tipo badge-tipo-final'
                                                ];
                                                // Etiquetas para tipo de servicio
                                                $servicio = strtolower(trim($producto['tipo_servicio'] ?? ''));
                                            ?>
                                            <tr class="fila-seleccionable" data-href="../controllers/CitasController.php?action=show&id_cita=<?php echo $cita['id_cita']; ?>">
                                              
                                                <td class="fecha_cita" style="font-weight:bold;">
                                                    <?php
                                                        $fecha = $cita['fecha_cita'];
                                                        $fecha_formateada = date('d/m/Y H:i', strtotime($fecha));
                                                        echo htmlspecialchars($fecha_formateada);
                                                    ?>
                                                </td>
                                                <td class="nombre_cliente"><?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?></td>
                                                <td class="tipo_cita">
                                                    <?php
                                                        $tipo = strtolower($cita['tipo_cita'] ?? '');
                                                        $etiquetas = [
                                                            'primera' => 'Primera',
                                                            'prueba' => 'Prueba',
                                                            'seguimiento' => 'Seguimiento',
                                                            'entrega' => 'Entrega',
                                                            'final' => 'Final'
                                                        ];
                                                        $clases = [
                                                            'primera' => 'badge-tipo badge-tipo-primera',
                                                            'prueba' => 'badge-tipo badge-tipo-prueba',
                                                            'seguimiento' => 'badge-tipo badge-tipo-seguimiento',
                                                            'entrega' => 'badge-tipo badge-tipo-entrega',
                                                            'final' => 'badge-tipo badge-tipo-final'
                                                        ];
                                                        if (isset($etiquetas[$tipo])) {
                                                            echo '<span class="'.$clases[$tipo].'">'.$etiquetas[$tipo].'</span>';
                                                        } else {
                                                            echo '<span class="badge-tipo badge-tipo-default">Sin tipo</span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="nombre_producto"><?php echo htmlspecialchars($producto['nombre_producto'] ?? ''); ?></td>
                                                <td class="tipo_servicio">
                                                    <?php
                                                        if (strpos($servicio, 'confecci') !== false) {
                                                            echo '<span class="badge-servicio badge-servicio-confeccion">Confección</span>';
                                                        } elseif (strpos($servicio, 'arreglo') !== false) {
                                                            echo '<span class="badge-servicio badge-servicio-arreglo">Arreglo</span>';
                                                        } else {
                                                            echo '<span class="badge-servicio badge-servicio-default">Sin tipo</span>';
                                                        }
                                                    ?>
                                                </td>
                                                                                                
                                                <td class="fecha_evento">
                                                    <?php
                                                        if (!empty($producto['fecha_evento'])) {
                                                            echo '<span class="fecha-limite-entrega"><span class="fecha-num">'
                                                                . htmlspecialchars(date('d/m/Y', strtotime($producto['fecha_evento'])))
                                                                . '</span></span>';
                                                        }
                                                    ?>
                                                </td>
                                                <td class="acciones text-center">
                                                    <div class="btn-group">
                                                       <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                            <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a href="#" class="dropdown-item btn-editar-cita"
                                                                    data-id="<?php echo $cita['id_cita']; ?>"
                                                                    data-id_cliente="<?php echo $cliente['id_cliente'] ?? ''; ?>"
                                                                    data-nombre_cliente="<?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?>"
                                                                    data-correo="<?php echo htmlspecialchars($cliente['correo'] ?? ''); ?>"
                                                                    data-direccion="<?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>"
                                                                    data-id_producto="<?php echo $producto['id_producto'] ?? ''; ?>"
                                                                    data-notas="<?php echo htmlspecialchars($cita['notas']); ?>"
                                                                    data-fecha_cita="<?php echo date('Y-m-d\TH:i', strtotime($cita['fecha_cita'])); ?>"
                                                                    data-tipo_cita="<?php echo $cita['tipo_cita']; ?>"
                                                                    data-tipo_servicio="<?php echo $cita['tipo_servicio']; ?>"
                                                                >
                                                                    <i class="fas fa-pen"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                   href="../controllers/CitasController.php?action=show&id_cita=<?php echo $cita['id_cita']; ?>">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" 
   class="dropdown-item text-danger btn-eliminar-cita"
   data-href="../controllers/CitasController.php?action=delete&id_cita=<?php echo $cita['id_cita']; ?>">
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
                                            <td colspan="8" class="text-center text-muted">No hay citas registradas.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- ...resto del HTML... -->

<!-- Modal Editar Cita -->
<div class="modal fade" id="modalEditarCita" tabindex="-1" aria-labelledby="modalEditarCitaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-calendar-check" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR CITA</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<!-- Modal Crear Cita (solo modal, el formulario se carga por AJAX) -->
<div class="modal fade" id="modalCrearCita" tabindex="-1" aria-labelledby="modalCrearCitaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-calendar-check" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">NUEVA CITA DE ATELIER</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<!-- Modal Crear Cliente (si lo usas) -->
<div class="modal fade" id="modalCrearCliente" tabindex="-1" aria-labelledby="modalCrearClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-user-plus" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">NUEVO CLIENTE DE ATELIER</span>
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
    // Inicializar List.js para el buscador de citas
    var options = {
        valueNames: [
            'id_cita',
            'fecha_cita',
            'nombre_cliente',
            'tipo_cita',
            'nombre_producto',
            'tipo_servicio',
            'fecha_evento'
        ]
    };
    var citasList = new List('citas-list', options);

    // Botón Nuevo Cliente (abre modal y carga formulario por AJAX)
    var btnNuevoCliente = document.getElementById('btn-nuevo-cliente');
    if (btnNuevoCliente) {
        btnNuevoCliente.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('../controllers/ClientesController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearCliente .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearCliente'));
                    modal.show();
                });
        });
    }

    // Enviar el formulario de creación de cliente por AJAX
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
    });

    // Botón Nueva Cita (abre modal y carga formulario por AJAX)
    var btnNuevaCita = document.getElementById('btn-nueva-cita');
    if (btnNuevaCita) {
        btnNuevaCita.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('../controllers/CitasController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearCita .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearCita'));
                    modal.show();

                    // Engancha el evento al select de cliente para cargar productos
                    var selectCliente = document.getElementById('crear_id_cliente');
                    var selectProducto = document.getElementById('crear_id_producto');
                    if (selectCliente) {
                        selectCliente.addEventListener('change', function() {
                            var idCliente = selectCliente.value;
                            if (idCliente && selectProducto) {
                                fetch('../controllers/CitasController.php?action=getProductosPorCliente&id_cliente=' + idCliente)
                                    .then(response => response.json())
                                    .then(productos => {
                                        selectProducto.innerHTML = '<option value="">Sin producto</option>';
                                        productos.forEach(function(prod) {
                                            var opt = document.createElement('option');
                                            opt.value = prod.id_producto;
                                            opt.textContent = prod.nombre_producto;
                                            selectProducto.appendChild(opt);
                                        });
                                    })
                                    .catch(error => {
                                        selectProducto.innerHTML = '<option value="">Sin producto</option>';
                                    });
                            } else if (selectProducto) {
                                selectProducto.innerHTML = '<option value="">Sin producto</option>';
                            }
                        });

                        // Disparar el evento change al cargar para llenar productos del primer cliente seleccionado
                        if (selectCliente.value) {
                            selectCliente.dispatchEvent(new Event('change'));
                        }
                    }
                });
        });
    }

    // Abrir modal de edición por AJAX
    document.querySelectorAll('.btn-editar-cita').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idCita = this.getAttribute('data-id');
            fetch('../controllers/CitasController.php?action=edit&id_cita=' + idCita + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarCita .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarCita'));
                    modal.show();

                    // Engancha el evento al select de cliente en editar
                    var selectCliente = document.getElementById('editar_id_cliente');
                    var selectProducto = document.getElementById('editar_id_producto');
                    if (selectCliente) {
                        selectCliente.addEventListener('change', function() {
                            var idCliente = selectCliente.value;
                            if (idCliente && selectProducto) {
                                fetch('../controllers/CitasController.php?action=getProductosPorCliente&id_cliente=' + idCliente)
                                    .then(response => response.json())
                                    .then(productos => {
                                        selectProducto.innerHTML = '<option value="">Sin producto</option>';
                                        productos.forEach(function(prod) {
                                            var opt = document.createElement('option');
                                            opt.value = prod.id_producto;
                                            opt.textContent = prod.nombre_producto;
                                            selectProducto.appendChild(opt);
                                        });
                                    })
                                    .catch(error => {
                                        selectProducto.innerHTML = '<option value="">Sin producto</option>';
                                    });
                            } else if (selectProducto) {
                                selectProducto.innerHTML = '<option value="">Sin producto</option>';
                            }
                        });

                        // Disparar el evento change al cargar para llenar productos del primer cliente seleccionado
                        if (selectCliente.value) {
                            selectCliente.dispatchEvent(new Event('change'));
                        }
                    }
                });
        });
    });

    // Eliminar cita con SweetAlert2 (redirige y muestra aviso tras volver)
    document.querySelectorAll('.btn-eliminar-cita').forEach(function(btn) {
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
                    // Guardar un flag en localStorage para mostrar el aviso tras recargar
                    localStorage.setItem('citaEliminada', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar una cita
    if (localStorage.getItem('citaEliminada') === '1') {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'La cita se ha eliminado correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        localStorage.removeItem('citaEliminada');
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

    // Enviar el formulario de creación de cita por AJAX
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearCita') {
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
                        title: '¡Cita creada!',
                        text: 'La cita se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearCita'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearCita .modal-body').innerHTML = data;
                }
            });
        }
        // Enviar el formulario de edición de cita por AJAX
        if (e.target && e.target.id === 'formEditarCita') {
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
                        title: '¡Cita editada!',
                        text: 'La cita se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarCita'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarCita .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>