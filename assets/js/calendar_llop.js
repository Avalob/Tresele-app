document.addEventListener('DOMContentLoaded', function() {
    // Cuando el DOM esté listo, busco el elemento donde irá el calendario
    var calendarEl = document.getElementById('calendar');
    if (!calendarEl) return; // Si no existe el elemento, no hago nada

    // Inicializo el calendario usando FullCalendar
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth', // Vista inicial: mes en cuadrícula
        locale: 'es', // Calendario en español
        headerToolbar: {
            left: 'prev,next today', // Botones de navegación y hoy
            center: 'title',         // Título del mes
            right: ''                // Solo vista mes, igual que atelier
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes'
        },
        allDayText: 'Todo el día', // Texto para eventos de todo el día

        // Cargo los eventos desde el controlador PHP
        events: '../controllers/obtener_pedidos_llop.php',

        // Personalizo cómo se muestra cada evento en el calendario
        eventContent: function(arg) {
            var estado = arg.event.extendedProps.estado ? arg.event.extendedProps.estado.toLowerCase() : 'default';
            var badgeClass = 'badge-tipo badge-tipo-' + estado;
            var badge = document.createElement('span');
            badge.className = badgeClass + ' pedido-llop-badge';
            badge.style.display = 'inline-block';
            badge.style.padding = '2px 10px';
            badge.style.borderRadius = '8px';
            badge.style.fontSize = '13px';
            badge.style.fontWeight = '500';
            badge.style.color = '#fff';
            badge.textContent = arg.event.extendedProps.estado
                ? arg.event.extendedProps.estado.charAt(0).toUpperCase() + arg.event.extendedProps.estado.slice(1)
                : '';

            return { domNodes: [badge] };
        },
        // Agrego clases personalizadas a los eventos
        eventClassNames: function(arg) {
            return arg.event.classNames.concat(['pedido-llop-event']);
        },
        // Al hacer clic en un evento, redirijo a la vista de detalles del pedido
        eventClick: function(info) {
            var idPedido = info.event.extendedProps.id_pedido;
            if (idPedido) {
                window.location.href = '/controllers/LlopPedidosController.php?action=details&id_pedido=' + idPedido;
            }
        }
    });
    // Dibujo el calendario en pantalla
    calendar.render();
});