<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db);

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

include 'layouts/header.php';

// Obtengo el nombre del usuario logueado
$nombre_usuario = $_SESSION['usuario'];
?>

<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-10">
                <!-- Caja principal del calendario de citas Atelier -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <!-- Título y botón para agregar nueva cita -->
                        <span class="dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">
                            Atelier
                        </span>
                        <a href="#" id="btn-nueva-cita" class="btn dashboard-btn-primary">
                            <i class="fas fa-plus"></i>
                            <span class="d-none d-md-inline"> Agregar Cita</span>
                            <span class="d-inline d-md-none"> Agregar</span>
                        </a>
                    </div>
                    <!-- Calendario de citas -->
                    <div id="calendar"></div>
                    <!-- Leyenda de colores para los diferentes tipos de cita -->
                    <div class="calendar-legend mt-4 mb-2 d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <span class="legend-item"><span class="legend-dot bg-primera"></span> Primera cita</span>
                        <span class="legend-item"><span class="legend-dot bg-prueba"></span> Prueba</span>
                        <span class="legend-item"><span class="legend-dot bg-seguimiento"></span> Seguimiento</span>
                        <span class="legend-item"><span class="legend-dot bg-entrega"></span> Entrega</span>
                        <span class="legend-item"><span class="legend-dot bg-final"></span> Final</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal para crear una nueva cita -->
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

<!-- Script para el calendario de citas Atelier -->
<script src="../assets/js/calendar.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Botón Agregar Cita (abre modal y carga formulario por AJAX)
    var btnNuevaCita = document.getElementById('btn-nueva-cita');
    if (btnNuevaCita) {
        btnNuevaCita.addEventListener('click', function(e) {
            e.preventDefault();
            // Solicito el formulario de creación de cita por AJAX
            fetch('../controllers/CitasController.php?action=create&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalCrearCita .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalCrearCita'));
                    modal.show();

                    // Cuando se selecciona un cliente, cargo sus productos por AJAX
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

                        // Disparo el evento change al cargar para llenar productos del primer cliente seleccionado
                        if (selectCliente.value) {
                            selectCliente.dispatchEvent(new Event('change'));
                        }
                    }
                });
        });
    }

    // Envío del formulario de creación de cita por AJAX y muestro alerta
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
    });
});
</script>