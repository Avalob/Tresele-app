<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal igual que productos -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-receipt" style="font-size:1.4rem; color:#176B87;"></i>
                                PEDIDO
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#176B87; white-space:nowrap;">Llop</span>
                            </h2>
                            <a href="/controllers/LlopPedidosController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver a la lista</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <!-- Resumen debajo del título -->
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.2rem; font-weight:500; color:#176B87; white-space:nowrap;">
                                <?php echo 'Pedido #' . htmlspecialchars($pedido['id_pedido'] ?? ''); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Módulo de prenda igual que en index de prendas pero usando los datos del pedido -->
                <div class="dashboard-card shadow-sm mb-3">
                    <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="background:#f6f6f6;">
                            <a href="/controllers/LlopPrendasController.php?action=details&id_prenda=<?php echo $pedido['id_prenda'] ?? ''; ?>" class="text-decoration-none text-dark w-100">
                                <!-- Caja de imagen más alta que ancha -->
                                <div class="rounded-top-4 overflow-hidden" style="height:240px; background:#f6f6f6;">
                                    <?php
                                    // Mostrar la primera imagen subida de la prenda asociada al pedido
                                    $img_url = 'assets/img/no-image.png';
                                    if (!empty($pedido['id_prenda'])) {
                                        $stmt_img = $db->prepare("SELECT url FROM imagenes_prendas_llop WHERE id_prenda = ? ORDER BY id_imagen ASC LIMIT 1");
                                        $stmt_img->execute([$pedido['id_prenda']]);
                                        $img = $stmt_img->fetch(PDO::FETCH_ASSOC);
                                        if ($img && !empty($img['url'])) {
                                            $img_url = $img['url'];
                                        }
                                    }
                                    ?>
                                    <img src="/<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($pedido['nombre_prenda'] ?? ''); ?>" style="width:100%; height:100%; object-fit:cover;">
                                </div>
                            </a>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body py-3 px-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>
                                        <?php if (!empty($pedido['temporada'])): ?>
                                            <span class="badge bg-<?php echo ($pedido['temporada'] ?? '') === 'invierno' ? 'primary' : 'warning'; ?>">
                                                <?php echo ucfirst($pedido['temporada'] ?? '-'); ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($pedido['anio_temporada'])): ?>
                                            <span class="badge bg-secondary ms-1">
                                                <?php echo htmlspecialchars($pedido['anio_temporada']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="fw-bold text-success precio" style="font-size:14px;">
                                        <?php echo isset($pedido['precio']) ? number_format($pedido['precio'], 2) . ' €' : '-'; ?>
                                    </span>
                                </div>
                                <h5 class="mb-1 fw-semibold">
                                    <?php echo htmlspecialchars($pedido['nombre_prenda'] ?? '-'); ?>
                                </h5>
                                <div class="text-muted mb-2 small">
                                    <?php echo htmlspecialchars($pedido['notas'] ?? '-'); ?>
                                </div>
                                <div>
                                    <span class="dashboard-label">Tipo de pedido:</span>
                                    <span class="dashboard-value">
                                        <?php
                                            if (isset($pedido['tipo'])) {
                                                echo $pedido['tipo'] === 'coleccion' ? 'Colección' : 'Reposición';
                                            } else {
                                                echo '-';
                                            }
                                        ?>
                                    </span>
                                    <br>
                                    <span class="dashboard-label">Estado:</span>
                                    <span class="dashboard-value">
                                        <?php
                                            $estados = [
                                                'pendiente'  => ['Pendiente',  'background:#bfc5ce; color:#555;'],
                                                'cortado'    => ['Cortado',    'background:#5bc0eb; color:#234;'],
                                                'terminado'  => ['Terminado',  'background:#51cf66; color:#234;'],
                                                'entregado'  => ['Entregado',  'background:#099268; color:#fff;'],
                                                'cancelado'  => ['Cancelado',  'background:#fa5252; color:#fff;']
                                            ];
                                            $estado = strtolower(str_replace(' ', '_', $pedido['estado'] ?? ''));
                                            if (isset($estados[$estado])) {
                                                echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:8px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                                echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                            } else {
                                                echo '<span class="badge bg-light text-dark">No especificado</span>';
                                            }
                                        ?>
                                    </span>
                                    <br>
                                    <span class="dashboard-label">Pagado:</span>
                                    <span class="dashboard-value <?php echo ($pedido['pagado'] ?? 0) ? 'text-success' : 'text-danger'; ?>">
                                        <?php
                                            if (isset($pedido['pagado']) && $pedido['pagado']) {
                                                echo 'Pagado';
                                            } else {
                                                echo 'No pagado';
                                            }
                                        ?>
                                    </span>
                                    <br>
                                    <span class="dashboard-label">Fecha pedido:</span>
                                    <span class="dashboard-value">
                                        <?php echo !empty($pedido['fecha_pedido']) ? date('d/m/Y', strtotime($pedido['fecha_pedido'])) : '-'; ?>
                                    </span>
                                    <br>
                                    <span class="dashboard-label">Fecha entrega:</span>
                                    <span class="dashboard-value">
                                        <?php echo !empty($pedido['fecha_entrega']) ? date('d/m/Y', strtotime($pedido['fecha_entrega'])) : '-'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Botones de acción: Editar y Eliminar -->
                    <div class="d-flex gap-2 justify-content-end mt-3 px-3">
                        <a href="#" class="btn dashboard-btn-primary btn-editar-pedido"
                           data-id="<?php echo $pedido['id_pedido'] ?? ''; ?>">
                            <i class="fas fa-pen me-1"></i>
                            Editar
                        </a>
                        <a href="#" class="btn dashboard-btn-primary btn-eliminar-pedido"
                           data-href="/controllers/LlopPedidosController.php?action=delete&id_pedido=<?php echo $pedido['id_pedido'] ?? ''; ?>">
                            <i class="fas fa-trash-alt me-1"></i>
                            Eliminar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Pedido -->
    <div class="modal fade" id="modalEditarPedido" tabindex="-1" aria-labelledby="modalEditarPedidoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
                  <span class="icono-caja">
                      <i class="fas fa-receipt me-2" style="font-size:1.7rem; color:#176B87;"></i>
                  </span>
                  <span class="ms-2">EDITAR PEDIDO</span>
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body"></div>
        </div>
      </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal editar pedido AJAX
    document.querySelectorAll('.btn-editar-pedido').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idPedido = this.getAttribute('data-id');
            fetch('/controllers/LlopPedidosController.php?action=edit&id_pedido=' + idPedido + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarPedido .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarPedido'));
                    modal.show();
                });
        });
    });

    // Botón eliminar pedido (SweetAlert2)
    document.querySelectorAll('.btn-eliminar-pedido').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var href = this.getAttribute('data-href');
            Swal.fire({
                title: '¿Eliminar pedido?',
                text: 'Esta acción no se puede deshacer. ¿Seguro que quieres eliminar este pedido?',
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

    // Enviar el formulario de edición por AJAX y mostrar alerta igual que en productos
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarPedido') {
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
                        title: '¡Pedido editado!',
                        text: 'El pedido se ha editado correctamente.',
                        timer: 1200,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarPedido'));
                        if (modal) modal.hide();
                        // Redirige a los detalles del pedido tras editar
                        window.location.href = '/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $pedido['id_pedido']; ?>';
                    }, 1200);
                } else {
                    document.querySelector('#modalEditarPedido .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>