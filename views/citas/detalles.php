
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Caja superior: Título, fecha, etiquetas, notas y botones -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-calendar-check me-2" style="font-size:1.4rem; color:#176B87;"></i>
                                CITA
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
                            </h2>
                            <a href="../controllers/CitasController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver a la lista</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <!-- Fecha de la cita debajo del título -->
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.05rem; font-weight:400; color:#176B87; white-space:nowrap;">
                                <?php
                                    echo !empty($cita['fecha_cita'])
                                        ? date('d/m/Y H:i', strtotime($cita['fecha_cita']))
                                        : '-';
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-3">
                    <div class="d-flex flex-wrap flex-md-row align-items-md-start justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <div class="mb-2">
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
                                        echo '<span class="'.$clases[$tipo].' me-2">'.$etiquetas[$tipo].'</span>';
                                    } else {
                                        echo '<span class="badge-tipo badge-tipo-default me-2">Sin tipo</span>';
                                    }
                                ?>
                            </div>
                            <div class="mb-2">
                                <span class="dashboard-label">Notas:</span>
                                <span class="dashboard-value"><?php echo htmlspecialchars($cita['notas'] ?? 'Sin notas'); ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-end mt-3 botones-accion-cita">
                            <a href="#" class="btn dashboard-btn-primary btn-editar-cita"
                               data-id="<?php echo $cita['id_cita']; ?>">
                                <i class="fas fa-pen me-1"></i>
                                Editar
                            </a>
                            <a href="#" class="btn dashboard-btn-primary btn-eliminar-cita"
                               data-href="../controllers/CitasController.php?action=delete&id_cita=<?php echo $cita['id_cita']; ?>">
                                <i class="fas fa-trash-alt me-1"></i>
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Cajas secundarias alineadas -->
                <div class="col-md-12">
                    <div class="row g-4">
                        <!-- Caja izquierda: Cliente -->
                        <div class="col-md-6">
                            <a href="../controllers/ClientesController.php?action=show&id_cliente=<?php echo $cliente['id_cliente']; ?>" class="caja-secundaria-link">
                                <div class="caja-secundaria mb-4" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="icono-caja">
                                            <i class="fas fa-user" style="font-size:1.7rem; color:#176B87;"></i>
                                        </div>
                                        <div>
                                            <div class="titulo-caja">
                                                <strong><?php echo htmlspecialchars($cliente['nombre'] ?? 'Sin cliente'); ?></strong>
                                            </div>
                                            <div style="font-size:13px; color:#888;">
                                                <?php echo !empty($cliente['telefono']) ? $cliente['telefono'] : ''; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="dato-label">Correo</div>
                                        <div class="dato-valor"><?php echo htmlspecialchars($cliente['correo'] ?? '-'); ?></div>
                                        <div class="dato-label">Dirección</div>
                                        <div class="dato-valor"><?php echo htmlspecialchars($cliente['direccion'] ?? '-'); ?></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- Caja derecha: Producto -->
                        <div class="col-md-6">
                            <?php
                            $prod = null;
                            if (!empty($productos_asociados) && is_array($productos_asociados)) {
                                $prod = $productos_asociados[0];
                            } elseif (!empty($producto)) {
                                $prod = $producto;
                            }
                            ?>
                            <a href="<?php if (!empty($prod)) { echo '../controllers/ProductosController.php?action=details&id_producto=' . $prod['id_producto']; } else { echo '#'; } ?>"
                               class="caja-secundaria-link" <?php if (empty($prod)) echo 'tabindex="-1" style="pointer-events:none;opacity:0.7;"'; ?>>
                                <div class="caja-secundaria mb-4" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="icono-caja">
                                            <i class="fas fa-tshirt " style="font-size:1.7rem; color:#176B87;"></i>
                                        </div>
                                        <div>
                                            <div class="titulo-caja">
                                                <strong>
                                                <?php
                                                    // Mostrar el nombre del producto arriba
                                                    if (!empty($prod)) {
                                                        echo htmlspecialchars($prod['nombre_producto']);
                                                    } else {
                                                        echo 'Producto';
                                                    }
                                                ?>
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (!empty($prod)): ?>
                                        <div class="dato-label">Estado</div>
                                        <div class="dato-valor d-flex align-items-center">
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
                                                $estado = strtolower(str_replace(' ', '_', $prod['estado'] ?? ''));
                                                if (isset($estados[$estado])) {
                                                    echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:8px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                                    echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                                } else {
                                                    echo '<span class="badge bg-light text-dark">No especificado</span>';
                                                }
                                            ?>
                                        </div>
                                        <div class="dato-label">Tipo de servicio</div>
                                        <div class="dato-valor">
                                            <?php
                                                $servicio = strtolower(trim($prod['tipo_servicio'] ?? ''));
                                                if (strpos($servicio, 'confecci') !== false) {
                                                    echo '<span class="badge-servicio badge-servicio-confeccion me-2">Confección</span>';
                                                } elseif (strpos($servicio, 'arreglo') !== false) {
                                                    echo '<span class="badge-servicio badge-servicio-arreglo me-2">Arreglo</span>';
                                                } else {
                                                    echo '<span class="badge-servicio badge-servicio-default me-2">No especificado</span>';
                                                }
                                            ?>
                                        </div>
                                        <div class="dato-label">Fecha de entrega</div>
                                        <div class="dato-valor">
                                            <span class="fecha-limite-entrega">
                                                <span class="fecha-num"><?php echo date('d/m/Y', strtotime($prod['fecha_evento'])); ?></span>
                                            </span>
                                        </div>
                                        <div class="dato-label">Precio</div>
                                        <div class="dato-valor">
                                            <?php echo isset($prod['precio']) ? number_format($prod['precio'], 2) . ' €' : '-'; ?>
                                        </div>
                                        <div class="dato-label">Pagado</div>
                                        <div class="dato-valor cifra-verde">
                                            <?php echo isset($prod['pagado']) && $prod['pagado'] ? number_format($prod['pagado'], 2) . ' €' : '0.00 €'; ?>
                                        </div>
                                        <div class="dato-label">Deuda</div>
                                        <div class="dato-valor cifra-roja">
                                            <?php
                                                $deuda = 0;
                                                if (isset($prod['precio']) && isset($prod['pagado'])) {
                                                    $deuda = $prod['precio'] - $prod['pagado'];
                                                } elseif (isset($prod['deuda'])) {
                                                    $deuda = $prod['deuda'];
                                                }
                                                echo number_format(max($deuda, 0), 2) . ' €';
                                            ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="dashboard-value text-muted">No se encontró producto asociado.</div>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- ...aquí seguiría el resto del contenido o los modales... -->
            </div>
        </div>
    </div>
</main>

<!-- Modal Editar Cita -->
<div class="modal fade" id="modalEditarCita" tabindex="-1" aria-labelledby="modalEditarCitaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-calendar-check" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR CITA DE ATELIER</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmar eliminación con SweetAlert2 y volver a la lista tras eliminar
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
                    // Guardar un flag en localStorage para mostrar el aviso tras volver a la lista
                    localStorage.setItem('citaEliminada', '1');
                    window.location.href = href;
                }
            });
        });
    });

    // Mostrar aviso si se acaba de eliminar una cita (al volver a la lista)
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
                });
        });
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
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