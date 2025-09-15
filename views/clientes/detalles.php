
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Caja superior: Título CLIENTE Atelier y nombre debajo -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-user me-2" style="font-size:1.4rem; color:#176B87;"></i>
                                CLIENTE
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
                            </h2>
                            <a href="../controllers/ClientesController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver a la lista</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <!-- Nombre del cliente debajo del título -->
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.2rem; font-weight:500; color:#176B87; white-space:nowrap;">
                                <?php echo htmlspecialchars($cliente['nombre'] ?? 'Sin cliente'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Datos básicos del cliente y botones de acción -->
                <div class="dashboard-card shadow-sm mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-8 mb-2">
                            <span class="dashboard-label">Correo:</span>
                            <span class="dashboard-value"><?php echo htmlspecialchars($cliente['correo'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Dirección:</span>
                            <span class="dashboard-value"><?php echo htmlspecialchars($cliente['direccion'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Teléfono:</span>
                            <span class="dashboard-value"><?php echo htmlspecialchars($cliente['telefono'] ?? '-'); ?></span>
                        </div>
                        <div class="col-md-4 mb-2 d-flex gap-2 justify-content-md-end flex-wrap mt-3 mt-md-0">
                            <a href="#" class="btn dashboard-btn-primary btn-editar-cliente"
                               data-id="<?php echo $cliente['id_cliente']; ?>">
                                <i class="fas fa-pen me-1"></i>
                                Editar
                            </a>
                            <a href="#" class="btn dashboard-btn-primary btn-eliminar-cliente"
                               data-href="../controllers/ClientesController.php?action=delete&id_cliente=<?php echo $cliente['id_cliente']; ?>">
                                <i class="fas fa-trash-alt me-1"></i>
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <!-- Columna izquierda: citas, cada una en su caja, color igual a productos -->
                    <div class="col-md-6">
                        <div class="row g-3">
                            <?php
                            $hoy = date('Y-m-d H:i:s');
                            $citas_futuras = [];
                            if (!empty($citas) && is_array($citas)) {
                                foreach ($citas as $cita) {
                                    if (!empty($cita['fecha_cita']) && $cita['fecha_cita'] >= $hoy) {
                                        $citas_futuras[] = $cita;
                                    }
                                }
                            }
                            ?>
                            <?php if (!empty($citas_futuras)): ?>
                                <?php foreach ($citas_futuras as $cita): ?>
                                    <div class="col-12">
                                        <a href="../controllers/CitasController.php?action=show&id_cita=<?php echo $cita['id_cita']; ?>" class="caja-secundaria-link">
                                            <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="icono-caja">
                                                        <i class="fas fa-calendar-check" style="font-size:1.7rem; color:#176B87;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="titulo-caja">
                                                            <strong><?php echo date('d/m/Y H:i', strtotime($cita['fecha_cita'])); ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="dato-label">Tipo</div>
                                                <div class="dato-valor d-flex align-items-center mb-1">
                                                    <?php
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
                                                        if (isset($etiquetas[$tipo])) {
                                                            echo '<span class="'.$clases[$tipo].'">'.$etiquetas[$tipo].'</span>';
                                                        } else {
                                                            echo '<span class="badge-tipo badge-tipo-default">Sin tipo</span>';
                                                        }
                                                    ?>
                                                </div>
                                                <?php if (!empty($cita['nombre_producto'])): ?>
                                                    <div class="dato-label">Producto</div>
                                                    <div class="dato-valor">
                                                        <span style="color:#176B87;"><?php echo htmlspecialchars($cita['nombre_producto']); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                        <div class="dashboard-value text-muted">No hay citas próximas para este cliente.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Columna derecha: productos, cada uno en su caja -->
                    <div class="col-md-6">
                        <div class="row g-3">
                            <?php if (!empty($productos) && is_array($productos)): ?>
                                <?php foreach ($productos as $producto): ?>
                                    <div class="col-12">
                                        <a href="../controllers/ProductosController.php?action=details&id_producto=<?php echo $producto['id_producto']; ?>" class="caja-secundaria-link">
                                            <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="icono-caja">
                                                        <i class="fas fa-tshirt " style="font-size:1.7rem; color:#176B87;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="titulo-caja">
                                                            <strong><?php echo htmlspecialchars($producto['nombre_producto']); ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="dato-label">Estado</div>
                                                <div class="dato-valor d-flex align-items-center mb-1">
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
                                                            echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:8px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                                            echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                                        } else {
                                                            echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                        <div class="dashboard-value text-muted">No hay productos asociados a este cliente.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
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
              <span class="ms-2">EDITAR CLIENTE DE ATELIER</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Abrir modal de edición por AJAX
    document.querySelectorAll('.btn-editar-cliente').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idCliente = this.getAttribute('data-id');
            fetch('../controllers/ClientesController.php?action=edit&id_cliente=' + idCliente + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarCliente .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarCliente'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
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

    // Confirmar eliminación con SweetAlert2
    document.querySelectorAll('.btn-eliminar-cliente').forEach(function(btn) {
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
                    window.location.href = href;
                }
            });
        });
    });
});
</script>