<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-tshirt" style="font-size:1.4rem; color:#176B87;"></i>
                                PRENDA
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Llop</span>
                            </h2>
                            <a href="/controllers/LlopPrendasController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver al listado</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.2rem; font-weight:500; color:#176B87; white-space:nowrap;">
                                <?php echo htmlspecialchars($prenda['nombre_prenda'] ?? 'Sin prenda'); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="dashboard-card shadow-sm mb-4">
                            <div class="prenda-img-wrapper mb-3" style="height:260px; overflow:hidden; border-radius:12px; background:#f6f6f6;">
                                <?php
                                $stmt_img = $db->prepare("SELECT url FROM imagenes_prendas_llop WHERE id_prenda = ? ORDER BY id_imagen ASC LIMIT 1");
                                $stmt_img->execute([$prenda['id_prenda']]);
                                $img = $stmt_img->fetch(PDO::FETCH_ASSOC);
                                $img_url = $img ? $img['url'] : 'assets/img/no-image.png';
                                ?>
                                <img src="/<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($prenda['nombre_prenda']); ?>" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div class="dashboard-card-title mb-2" style="font-size:1.2rem;">
                                <?php echo htmlspecialchars($prenda['nombre_prenda']); ?>
                            </div>
                            <div class="dashboard-card-section">
                                <div class="dashboard-label">Temporada</div>
                                <div class="dashboard-value">
                                    <span class="badge bg-<?php echo $prenda['temporada'] === 'invierno' ? 'primary' : 'warning'; ?>">
                                        <?php echo ucfirst($prenda['temporada']); ?>
                                    </span>
                                    <?php if (!empty($prenda['anio_temporada'])): ?>
                                        <span class="badge bg-secondary ms-1">
                                            <?php echo htmlspecialchars($prenda['anio_temporada']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="dashboard-label mt-3">Precio</div>
                                <div class="dashboard-value fw-bold" style="color:#176B87;">
                                    <?php echo number_format($prenda['precio'], 2); ?> €
                                </div>
                                <div class="dashboard-label mt-3">Notas</div>
                                <div class="dashboard-value"><?php echo nl2br(htmlspecialchars($prenda['notas'] ?? '-')); ?></div>
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <a href="#" 
                                       class="btn dashboard-btn-primary btn-editar-prenda-detalle" 
                                       data-id="<?php echo $prenda['id_prenda']; ?>">
                                        <i class="fas fa-edit"></i> Editar prenda
                                    </a>
                                    <a href="#"
       class="btn dashboard-btn-primary btn-eliminar-prenda-detalle"
       data-href="/controllers/LlopPrendasController.php?action=delete&id_prenda=<?php echo $prenda['id_prenda']; ?>">
        <i class="fas fa-trash"></i> Eliminar
    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                   <div class="col-md-7">
                        <div class="dashboard-card shadow-sm mb-4">
                            <div class="dashboard-card-title mb-2 d-flex align-items-center">
                                <button class="btn btn-link p-0 fw-semibold text-decoration-none d-flex align-items-center"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseFichaTecnica"
                                    aria-expanded="false"
                                    aria-controls="collapseFichaTecnica"
                                    id="btnFichaTecnica">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span style="color:#176B87;" class="ms-2">Ver/ocultar detalles técnicos</span>
                                    <i class="bi bi-chevron-down ms-2 transition-chevron"
                                       style="transition: transform 0.3s;"></i>
                                </button>
                                <button class="btn btn-outline-primary btn-sm ms-3" id="btnEditarFichaTecnica">
                                    <i class="fas fa-pen"></i> Editar 
                                </button>
                            </div>
                            <div class="collapse" id="collapseFichaTecnica">
                                <div class="dashboard-card-section">
                                    <div class="dashboard-value"><?php echo nl2br(htmlspecialchars($prenda['ficha_tecnica'] ?? '-')); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Galería de imágenes de la prenda (ahora al final) -->
                <div class="dashboard-card shadow-sm mb-4 mt-4">
                    <div class="dashboard-card-title mb-2 d-flex align-items-center justify-content-between">
                        <span>
                            <i class="fas fa-images me-2" style="color:#176B87;"></i>
                            Imágenes de la prenda
                        </span>
                        <button class="btn btn-sm dashboard-btn-primary" data-bs-toggle="modal" data-bs-target="#modalSubirImagen">
                            <i class="fas fa-upload"></i>
                            <span class="d-none d-md-inline">Subir imagen</span>
                            <span class="d-inline d-md-none">Subir</span>
                        </button>
                    </div>
                    <div class="dashboard-card-section">
                        <div class="row g-3" id="galeria-prenda">
                            <?php if (!empty($imagenes) && is_array($imagenes)): ?>
                                <?php foreach ($imagenes as $img): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card h-100 shadow-sm">
                                            <a href="/<?php echo htmlspecialchars($img['url']); ?>" target="_blank">
                                                <img src="/<?php echo htmlspecialchars($img['url']); ?>" class="card-img-top" style="object-fit:cover; height:180px;">
                                            </a>
                                            <div class="card-body p-2 text-center">
                                                <form method="post" action="/controllers/LlopPrendasController.php" style="display:inline;">
                                                    <input type="hidden" name="accion" value="delete_image">
                                                    <input type="hidden" name="id_imagen" value="<?php echo $img['id_imagen']; ?>">
                                                    <input type="hidden" name="id_prenda" value="<?php echo $prenda['id_prenda']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar imagen" >
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-muted text-center">No hay imágenes para esta prenda.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
<!-- Modal Editar Ficha Técnica -->
<div class="modal fade" id="modalEditarFichaTecnica" tabindex="-1" aria-labelledby="modalEditarFichaTecnicaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form id="formEditarFichaTecnica" class="modal-content" method="post" action="../controllers/LlopPrendasController.php">
      <input type="hidden" name="accion" value="editar_ficha_tecnica">
      <input type="hidden" name="id_prenda" value="<?php echo $prenda['id_prenda']; ?>">
      <div class="modal-header" style="background: #f7fafd; border-bottom: 1px solid #e3e7ef; border-radius: 14px 14px 0 0;">
        <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
          <span class="icono-caja">
            <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
          </span>
          <span class="ms-2">EDITAR DETALLES TÉCNICOS</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <?php include '_form_ficha_tecnica.php'; ?>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn dashboard-btn-primary">
          <i class="fas fa-save"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>
                <!-- Modal para subir imagen -->
                <div class="modal fade" id="modalSubirImagen" tabindex="-1" aria-labelledby="modalSubirImagenLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form id="form-subir-imagen" class="modal-content" method="post" action="/controllers/LlopPrendasController.php" enctype="multipart/form-data">
                      <input type="hidden" name="accion" value="upload_image">
                      <input type="hidden" name="id_prenda" value="<?php echo $prenda['id_prenda']; ?>">
                      <div class="modal-header">
                        <h5 class="modal-title" id="modalSubirImagenLabel">
                            <i class="fas fa-upload me-2"></i>Subir imagen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputImagen" class="form-label">Selecciona una imagen</label>
                            <input class="form-control" type="file" id="inputImagen" name="imagen" accept="image/*" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn dashboard-btn-primary">
                            <i class="fas fa-upload"></i> Subir
                        </button>
                      </div>
                    </form>
                  </div>
                </div>

                <!-- Modal Editar Prenda -->
                <div class="modal fade" id="modalEditarPrenda" tabindex="-1" aria-labelledby="modalEditarPrendaLabel" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header" style="background: #f7fafd; border-bottom: 1px solid #e3e7ef; border-radius: 14px 14px 0 0;">
                          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
                              <span class="icono-caja">
                                  <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
                              </span>
                              <span class="ms-2">EDITAR PRENDA</span>
                          </h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body"></div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</main>


<!-- Modal Editar Prenda -->
<div class="modal fade" id="modalEditarPrenda" tabindex="-1" aria-labelledby="modalEditarPrendaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: #f7fafd; border-bottom: 1px solid #e3e7ef; border-radius: 14px 14px 0 0;">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">EDITAR PRENDA</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal de edición AJAX desde detalles
    document.querySelectorAll('.btn-editar-prenda-detalle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idPrenda = this.getAttribute('data-id');
            fetch('../controllers/LlopPrendasController.php?action=edit&id_prenda=' + idPrenda + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarPrenda .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarPrenda'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarPrendaLlop') {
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
                        title: '¡Prenda editada!',
                        text: 'La prenda se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarPrenda'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarPrenda .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Botón eliminar prenda en detalles (SweetAlert2)
    document.querySelectorAll('.btn-eliminar-prenda-detalle').forEach(function(btn) {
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
                    fetch(href, {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.text())
                    .then(data => {
                        if (data.trim().toLowerCase() === 'ok') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: 'La prenda ha sido eliminada.',
                                timer: 1200,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                window.location.href = "controllers/LlopPrendasController.php?action=list";
                            }, 1200);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No se pudo eliminar la prenda.'
                            });
                        }
                    });
                }
            });
        });
    });

    // Subida de imagen por AJAX y mensaje de confirmación
    var formSubirImagen = document.getElementById('form-subir-imagen');
    if (formSubirImagen) {
        formSubirImagen.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Imagen subida',
                    text: 'La imagen se ha subido correctamente.',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(function() {
                    location.reload();
                }, 1500);
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo subir la imagen.'
                });
            });
        });
    }
document.querySelectorAll('form').forEach(function(form) {
    if (
        form.action.includes('/controllers/LlopPrendasController.php') &&
        form.querySelector('input[name="accion"][value="delete_image"]')
    ) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Eliminar imagen?',
                text: 'Esta acción eliminará la imagen de forma permanente. ¿Deseas continuar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    var formData = new FormData(form);
                    fetch(form.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(data => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Imagen eliminada',
                            text: 'La imagen ha sido eliminada correctamente.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    });
                }
            });
        });
    }
});

    // Modal editar ficha técnica
    document.getElementById('btnEditarFichaTecnica').addEventListener('click', function() {
        var modal = new bootstrap.Modal(document.getElementById('modalEditarFichaTecnica'));
        modal.show();
    });

    // Enviar el formulario de edición de ficha técnica por AJAX
    document.getElementById('formEditarFichaTecnica').addEventListener('submit', function(e) {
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
                    title: '¡Detalles técnicos actualizados!',
                    text: 'La ficha técnica se ha guardado correctamente.',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(function() {
                    var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarFichaTecnica'));
                    if (modal) modal.hide();
                    location.reload();
                }, 1500);
            } else {
                document.querySelector('#modalEditarFichaTecnica .modal-body').innerHTML = data;
            }
        });
    });
});
</script>