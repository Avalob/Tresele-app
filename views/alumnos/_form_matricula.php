<?php
// ...existing code...
?>
<input type="month" id="input-mes-matricula" name="mes" value="<?php echo htmlspecialchars($mes); ?>" required>
<input type="hidden" id="input-alumno-id" value="<?php echo htmlspecialchars($alumno_id); ?>">
<?php
// Ejemplo de cómo mostrar los turnos y clases del mes seleccionado
foreach ($turnos as $turno) {
    $matricula = null;
    foreach ($matriculas_mes as $m) {
        if ($m['turno_id'] == $turno['id']) {
            $matricula = $m;
            break;
        }
    }
    if ($matricula) {
        // Mostrar clases compradas para ese turno y mes
        echo '<div>Turno: ' . htmlspecialchars($turno['nombre']) . ' - Clases compradas: ' . $matricula['clases_compradas'] . '</div>';
    } else {
        // Mostrar opción para comprar clases para ese turno y mes
        echo '<div>Turno: ' . htmlspecialchars($turno['nombre']) . ' - No inscrito este mes</div>';
    }
}
?>
<script>
function initMatriculaMesAjax() {
    var inputMes = document.getElementById('input-mes-matricula');
    var alumnoIdInput = document.getElementById('input-alumno-id');
    if (inputMes && alumnoIdInput) {
        inputMes.onchange = function() {
            var mes = inputMes.value;
            var alumnoId = alumnoIdInput.value;
            fetch('/controllers/AlumnosController.php?action=matricula_form&alumno_id=' + alumnoId + '&mes=' + mes + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    var modalBody = document.querySelector('#modalMatriculaAlumno .modal-body');
                    if (modalBody) {
                        modalBody.innerHTML = html;
                        // Vuelve a asociar el evento tras recargar el HTML
                        initMatriculaMesAjax();
                    }
                });
        };
    }
}
document.addEventListener('DOMContentLoaded', initMatriculaMesAjax);
</script>
<?php
// ...existing code...
?>