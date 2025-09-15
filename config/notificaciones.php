<?php
$notificaciones = [];

// Citas próximas
if (class_exists('Cita')) {
    $CitaModel = new Cita($db);
    $citas_proximas = $CitaModel->getCitasAviso($_SESSION['id_usuario']);
    foreach ($citas_proximas as $cita) {
        $fecha_cita = new DateTime($cita['fecha_cita']);
        $hoy = new DateTime();
        $dias_restantes = (int)$hoy->diff($fecha_cita)->format('%r%a');
        if ($dias_restantes >= 0 && $dias_restantes <= 3) {
            $notificaciones[] = [
                'tipo' => 'cita',
                'titulo' => 'Cita próxima',
                'texto' => 'Cita con ' . $cita['nombre_cliente'] . ' (' . $cita['tipo_cita'] . ')',
                'fecha' => $cita['fecha_cita'],
                'dias_restantes' => $dias_restantes,
                'url' => '/controllers/CitasController.php?action=show&id_cita=' . $cita['id_cita']
            ];
        }
    }
}

// Puedes añadir aquí la lógica para productos, pedidos, etc.