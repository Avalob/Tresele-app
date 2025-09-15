
<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="bi bi-info-circle me-2" style="font-size:1.4rem; color:#176B87;"></i>
                                DATOS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Llop</span>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-section">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="dashboard-label">Nombre empresa</div>
                                <div class="dashboard-value"><?php echo htmlspecialchars($llop['nombre_empresa'] ?? '-'); ?></div>
                                <div class="dashboard-label mt-3">Dirección tiendas</div>
                                <div class="dashboard-value">
                                    <?php if (!empty($llop['direccion_tiendas'])): ?>
                                        <i class="fas fa-map-marker-alt me-1" style="color:#176B87;"></i>
                                        <a href="https://www.google.com/maps/search/<?php echo urlencode($llop['direccion_tiendas']); ?>" target="_blank" rel="noopener">
                                            <?php echo nl2br(htmlspecialchars($llop['direccion_tiendas'])); ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Correo empresa</div>
                                <div class="dashboard-value">
                                    <?php if (!empty($llop['correo_empresa'])): ?>
                                        <i class="fas fa-envelope me-1" style="color:#176B87;"></i>
                                        <a href="mailto:<?php echo htmlspecialchars($llop['correo_empresa']); ?>">
                                            <?php echo htmlspecialchars($llop['correo_empresa']); ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Página web</div>
                                <div class="dashboard-value">
                                    <?php if (!empty($llop['pagina_web'])): ?>
                                        <i class="fas fa-globe me-1" style="color:#176B87;"></i>
                                        <a href="<?php echo (strpos($llop['pagina_web'], 'http') === 0 ? '' : 'https://') . htmlspecialchars($llop['pagina_web']); ?>" target="_blank" rel="noopener">
                                            <?php echo htmlspecialchars($llop['pagina_web']); ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Redes sociales</div>
                                <div class="dashboard-value">
                                    <?php
                                    if (!empty($llop['redes_sociales'])) {
                                        $texto = htmlspecialchars($llop['redes_sociales']);
                                        // Facebook (icono y texto)
                                        $texto = preg_replace(
                                            '~(https?://(www\.)?facebook\.com/[^\s]+)~',
                                            '<i class="fab fa-facebook-square me-1" style="color:#176B87;"></i><a href="$1" target="_blank" rel="noopener">Facebook</a>',
                                            $texto
                                        );
                                        // Instagram @usuario (icono y usuario)
                                        $texto = preg_replace(
                                            '/@([A-Za-z0-9_\.]+)/',
                                            '<i class="fab fa-instagram me-1" style="color:#176B87;"></i><a href="https://instagram.com/$1" target="_blank" rel="noopener">@$1</a>',
                                            $texto
                                        );
                                        // Otros enlaces (icono de link), que NO sean Facebook
                                        $texto = preg_replace_callback(
                                            '~(https?://[^\s]+)~',
                                            function ($matches) {
                                                if (strpos($matches[1], 'facebook.com') !== false) return $matches[0];
                                                return '<i class="fas fa-link me-1" style="color:#176B87;"></i><a href="' . $matches[1] . '" target="_blank" rel="noopener">' . $matches[1] . '</a>';
                                            },
                                            $texto
                                        );
                                        echo nl2br($texto);
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="dashboard-label">Nombre diseñador</div>
                                <div class="dashboard-value"><?php echo htmlspecialchars($llop['nombre_disenador'] ?? '-'); ?></div>
                                <div class="dashboard-label mt-3">Teléfono diseñador</div>
                                <div class="dashboard-value">
                                    <?php if (!empty($llop['telefono_disenador'])): ?>
                                        <i class="fas fa-phone me-1" style="color:#176B87;"></i>
                                        <a href="tel:<?php echo htmlspecialchars($llop['telefono_disenador']); ?>">
                                            <?php echo htmlspecialchars($llop['telefono_disenador']); ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Email diseñador</div>
                                <div class="dashboard-value">
                                    <?php if (!empty($llop['email_disenador'])): ?>
                                        <i class="fas fa-envelope me-1" style="color:#176B87;"></i>
                                        <a href="mailto:<?php echo htmlspecialchars($llop['email_disenador']); ?>">
                                            <?php echo htmlspecialchars($llop['email_disenador']); ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Fecha de inicio</div>
                                <div class="dashboard-value">
                                    <?php
                                        echo !empty($llop['fecha_inicio']) ? date('d/m/Y', strtotime($llop['fecha_inicio'])) : '-';
                                    ?>
                                </div>
                                <div class="dashboard-label mt-3">Notas</div>
                                <div class="dashboard-value"><?php echo nl2br(htmlspecialchars($llop['notas'] ?? '-')); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-card-section mt-4 d-flex justify-content-end">
                        <a href="#" class="btn dashboard-btn-primary me-2 btn-editar-llop"
                           data-id="<?php echo $llop['id']; ?>">
                            <i class="fas fa-edit"></i> Editar datos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Modal Editar Llop -->
<div class="modal fade" id="modalEditarLlop" tabindex="-1" aria-labelledby="modalEditarLlopLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #23263b;">
              <span class="icono-caja">
                  <i class="fas fa-building" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR DATOS DE LLOP</span>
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
    document.querySelectorAll('.btn-editar-llop').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idLlop = this.getAttribute('data-id');
            fetch('/controllers/LlopDatosController.php?action=edit&id=' + idLlop + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarLlop .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarLlop'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarLlop') {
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
                        title: '¡Datos editados!',
                        text: 'Los datos se han editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarLlop'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarLlop .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>