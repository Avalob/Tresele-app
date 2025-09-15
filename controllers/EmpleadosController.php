
<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);


// Selecciona todos los usuarios que no sean alumnos (ajusta si tienes más roles)
$stmt = $db->query("SELECT * FROM usuarios WHERE rol IN ('admin', 'usuario')");
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../views/empleados_datos.php';