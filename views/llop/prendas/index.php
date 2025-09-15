<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal igual que productos -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <div class="icono-caja">
                                    <i class="fas fa-tshirt me-2" style="color:#176B87;"></i>
                                </div>
                                PRENDAS
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Llop</span>
                            </h2>
                            <a href="#" id="btn-nueva-prenda" class="btn dashboard-btn-primary">
                                <i class="fas fa-plus"></i>
                                <span class="d-none d-md-inline"> Agregar Prenda</span>
                                <span class="d-inline d-md-none"> Agregar</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Controles de búsqueda y filtrado -->
                <div class="row mb-4">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <input class="search form-control rounded-pill" placeholder="Buscar prenda por nombre o nota..." />
                    </div>
                    <div class="col-md-7 mb-2 mb-md-0 d-flex justify-content-end gap-2">
                        <select class="filter-temporada form-select rounded-pill" style="min-width: 190px; max-width: 240px;">
                            <option value="">Todas las temporadas</option>
                            <option value="invierno">Invierno</option>
                            <option value="verano">Verano</option>
                        </select>
                        <select class="filter-anio form-select rounded-pill" style="min-width: 170px; max-width: 210px;">
                            <option value="">Todos los años</option>
                            <?php
                            $anios = [];
                            if (!empty($prendas)) {
                                foreach ($prendas as $prenda) {
                                    if (!empty($prenda['anio_temporada'])) {
                                        $anios[] = $prenda['anio_temporada'];
                                    }
                                }
                                $anios = array_unique($anios);
                                rsort($anios);
                                foreach ($anios as $anio) {
                                    echo '<option value="' . htmlspecialchars($anio) . '">' . htmlspecialchars($anio) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Grid de prendas en tarjetas -->
                <div id="prendas-list">
                    <div class="list row g-4">
                        <?php if (!empty($prendas)): ?>
                            <?php foreach ($prendas as $prenda): ?>
                                <div class="prenda-item col-12 col-sm-6 col-md-4 col-lg-3"
                                     data-temporada="<?php echo $prenda['temporada']; ?>"
                                     data-anio="<?php echo $prenda['anio_temporada']; ?>">
                                    <div class="card h-100 shadow-sm border-0 rounded-4 position-relative">
                                        <!-- Menú de puntitos arriba a la derecha, encima de la foto -->
                                        <div class="position-absolute top-0 end-0 mt-2 me-2 z-2">
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                                    <i class="bi bi-three-dots text-dark" style="font-size: 1.2rem;"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a href="#" class="dropdown-item btn-editar-prenda" data-id="<?php echo $prenda['id_prenda']; ?>">
                                                            <i class="fas fa-pen"></i> Editar
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item btn-eliminar-prenda" data-href="/controllers/LlopPrendasController.php?action=delete&id_prenda=<?php echo $prenda['id_prenda']; ?>">
                                                            <i class="fas fa-trash"></i> Eliminar
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <a href="/controllers/LlopPrendasController.php?action=details&id_prenda=<?php echo $prenda['id_prenda']; ?>" class="text-decoration-none text-dark">
                                            <div class="prenda-img-wrapper">
                                                <?php
                                                // Obtener la primera imagen de la galería para la prenda
                                                $stmt_img = $db->prepare("SELECT url FROM imagenes_prendas_llop WHERE id_prenda = ? ORDER BY id_imagen ASC LIMIT 1");
                                                $stmt_img->execute([$prenda['id_prenda']]);
                                                $img = $stmt_img->fetch(PDO::FETCH_ASSOC);
                                                $img_url = $img ? $img['url'] : 'assets/img/no-image.png';
                                                ?>
                                                <img src="/<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($prenda['nombre_prenda']); ?>" class="prenda-img">
                                            </div>
                                            <div class="card-body d-flex flex-column">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <div>
                                                        <span class="badge bg-<?php echo $prenda['temporada'] === 'invierno' ? 'primary' : 'warning'; ?>">
                                                            <?php echo ucfirst($prenda['temporada']); ?>
                                                        </span>
                                                        <?php if (!empty($prenda['anio_temporada'])): ?>
                                                            <span class="badge bg-secondary ms-1">
                                                                <?php echo $prenda['anio_temporada']; ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <span class="fw-bold text-success precio d-inline-flex align-items-center" style="font-size:14px; white-space:nowrap;">
                                                        <?php echo number_format($prenda['precio'], 2); ?>
                                                        <span style="font-size:13px; margin-left:2px;">€</span>
                                                    </span>
                                                </div>
                                                <h5 class="mb-1 fw-semibold"><span class="nombre_prenda"><?php echo htmlspecialchars($prenda['nombre_prenda']); ?></span></h5>
                                                <div class="text-muted mb-2 small">
                                                    <span class="notas">
                                                        <?php
                                                            $notas = $prenda['notas'] ?? '';
                                                            echo htmlspecialchars(mb_strimwidth($notas, 0, 30, '...'));
                                                        ?>
                                                        <span class="notas-completas" style="display:none;"><?php echo htmlspecialchars($notas); ?></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="card-footer bg-white border-0 d-flex justify-content-between gap-2 rounded-bottom-4"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info text-center mb-0">No se encontraron prendas.</div>
                            </div>
                        <?php endif; ?>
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
              <span class="ms-2">EDITAR PRENDA LLOP</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Modal Crear Prenda -->
<div class="modal fade" id="modalCrearPrenda" tabindex="-1" aria-labelledby="modalCrearPrendaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: #f7fafd; border-bottom: 1px solid #e3e7ef; border-radius: 14px 14px 0 0;">
          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
              <span class="icono-caja">
                  <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
              </span>
              <span class="ms-2">NUEVA PRENDA LLOP</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<style>
.notas-completas { display: none; }

/* Imagen cuadrada y bien centrada en móvil */
.prenda-img-wrapper {
    width: 100%;
    aspect-ratio: 1/1;
    background: #f6f6f6;
    overflow: hidden;
    border-radius: 1rem 1rem 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.prenda-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
@media (min-width: 768px) {
    .prenda-img-wrapper {
        aspect-ratio: unset;
        height: 170px;
    }
}
/* Ajuste para que el precio y el símbolo de euro nunca se separen ni salten de línea */
.precio {
    white-space: nowrap;
    min-width: 0;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    display: inline-flex;
    align-items: center;
    gap: 2px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var options = {
        valueNames: ['nombre_prenda', 'precio', 'notas-completas'],
        listClass: 'list'
    };
    var prendasList = new List('prendas-list', options);

    // Filtros combinados: búsqueda + temporada + año
    function aplicarFiltros() {
        var temporada = document.querySelector('.filter-temporada').value;
        var anio = document.querySelector('.filter-anio').value;
        var search = document.querySelector('.search').value.toLowerCase();

        prendasList.filter(function(item) {
            var coincideTemporada = !temporada || item.elm.getAttribute('data-temporada') === temporada;
            var coincideAnio = !anio || item.elm.getAttribute('data-anio') === anio;
            var nombre = item.values().nombre_prenda ? item.values().nombre_prenda.toLowerCase() : '';
            var notas = item.values()['notas-completas'] ? item.values()['notas-completas'].toLowerCase() : '';
            var coincideBusqueda = !search || nombre.includes(search) || notas.includes(search);
            return coincideTemporada && coincideAnio && coincideBusqueda;
        });
    }

    document.querySelector('.filter-temporada').addEventListener('change', aplicarFiltros);
    document.querySelector('.filter-anio').addEventListener('change', aplicarFiltros);
    document.querySelector('.search').addEventListener('input', aplicarFiltros);

    // Modal Crear Prenda (abre modal y carga formulario por AJAX)
    var btnNuevaPrenda = document.getElementById('btn-nueva-prenda');
    if (btnNuevaPrenda) {
        btnNuevaPrenda.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('/controllers/LlopPrendasController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearPrenda .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearPrenda'));
                    modal.show();
                });
        });
    }

    // Modal Editar Prenda (abre modal y carga formulario por AJAX)
    document.querySelectorAll('.btn-editar-prenda').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idPrenda = this.getAttribute('data-id');
            fetch('/controllers/LlopPrendasController.php?action=edit&id_prenda=' + idPrenda + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarPrenda .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarPrenda'));
                    modal.show();
                });
        });
    });

    // Enviar el formulario de creación de prenda por AJAX
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formCrearPrendaLlop') {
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
                        title: '¡Prenda creada!',
                        text: 'La prenda se ha creado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearPrenda'));
                        if (modal) modal.hide();
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalCrearPrenda .modal-body').innerHTML = data;
                }
            });
        }
    });

    // Enviar el formulario de edición de prenda por AJAX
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

    // Modal de confirmación para eliminar (SweetAlert2) con AJAX
    document.querySelectorAll('.btn-eliminar-prenda').forEach(function(btn) {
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
                                location.reload();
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
});
</script>
