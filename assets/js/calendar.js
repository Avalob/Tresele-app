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
            right: ''                // No muestro botones de semana/día
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes'
        },
        allDayText: 'Todo el día', // Texto para eventos de todo el día
        events: '../controllers/obtener_eventos.php', // Fuente de eventos (PHP)
        
        // Personalizo cómo se muestra cada evento en el calendario
        eventContent: function(arg) {
            const estado = (arg.event.extendedProps.estado || '').toLowerCase();
            const badge = document.createElement('span');
            badge.className = 'badge-tipo badge-tipo-' + estado;
            badge.style.display = 'inline-block';
            badge.style.padding = '2px 10px';
            badge.style.borderRadius = '8px';
            badge.style.fontSize = '13px';
            badge.style.fontWeight = '500';
            badge.textContent = arg.event.extendedProps.estado
                ? arg.event.extendedProps.estado.charAt(0).toUpperCase() + arg.event.extendedProps.estado.slice(1)
                : '';
            return { domNodes: [badge] };
        },
        // Mantengo las clases personalizadas de los eventos
        eventClassNames: function(arg) {
            return arg.event.classNames;
        },
        // Al hacer clic en un evento, redirijo a la vista de la cita
        eventClick: function(info) {
            var idCita = info.event.extendedProps.id_cita;
            if (idCita) {
                window.location.href = '../controllers/CitasController.php?action=show&id_cita=' + idCita;
            }
        }
    });
    // Dibujo el calendario en pantalla
    calendar.render();
});