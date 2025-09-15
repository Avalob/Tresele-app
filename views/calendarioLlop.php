<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Asegúrate de incluir el modelo Cita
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
                <!-- Caja principal del calendario de pedidos Llop -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <!-- Título y botón para agregar nuevo pedido -->
                        <span class="dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">
                            Llop
                        </span>
                        <a href="#" id="btn-nuevo-pedido-llop" class="btn dashboard-btn-primary">
                            <i class="fas fa-plus"></i>
                            <span class="d-none d-md-inline"> Agregar Pedido</span>
                            <span class="d-inline d-md-none"> Agregar</span>
                        </a>
                    </div>
                    <!-- Calendario de pedidos -->
                    <div id="calendar"></div>
                    <!-- Leyenda de colores para los diferentes estados de pedido -->
                    <div class="calendar-legend mt-4 mb-2 d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <span class="legend-item">
                            <span class="legend-dot" style="background:#bfc5ce;"></span> Pendiente
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot" style="background:#5bc0eb;"></span> Cortado
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot" style="background:#51cf66;"></span> Terminado
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot" style="background:#099268;"></span> Entregado
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot" style="background:#fa5252;"></span> Cancelado
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Script para el calendario de pedidos Llop -->
<script src="../assets/js/calendar_llop.js"></script>

<!-- Modal para crear un nuevo pedido Llop -->
<div class="modal fade" id="modalCrearPedidoLlop" tabindex="-1" aria-labelledby="modalCrearPedidoLlopLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="color: #176B87;">
          <i class="fas fa-calendar-plus me-2"></i> NUEVO PEDIDO LLOP
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <?php 
        // Incluyo el formulario para crear un nuevo pedido
        include __DIR__ . '/llop/pedidos/_form_crear.php'; 
        ?>
      </div>
    </div>
  </div>
</div>

<script>
// Cuando el DOM esté listo...
document.addEventListener('DOMContentLoaded', function() {
    // Botón para abrir el modal de nuevo pedido
    var btnNuevoPedido = document.getElementById('btn-nuevo-pedido-llop');
    if (btnNuevoPedido) {
        btnNuevoPedido.addEventListener('click', function(e) {
            e.preventDefault();
            var modal = new bootstrap.Modal(document.getElementById('modalCrearPedidoLlop'));
            modal.show();
        });
    }

    // Envío del formulario de creación de pedido por AJAX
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
                // Si la respuesta es 'ok', muestro alerta y recargo la página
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
                    // Si hay errores, muestro el formulario con los mensajes de error
                    document.querySelector('#modalCrearPedidoLlop .modal-body').innerHTML = data;
                }
            });
        }
    });
});
</script>