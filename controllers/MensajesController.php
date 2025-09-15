
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

$MensajeModel = new MensajeModel($db);

// Marcar mensaje como leído
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'marcar_leido') {
    $mensaje_id = intval($_POST['mensaje_id']);
    $MensajeModel->marcarLeido($mensaje_id);
    header('Location: ../controllers/MensajesController.php');
    exit;
}

// Enviar mensaje (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'enviar') {
    $remitente_id = $_SESSION['id_usuario'];
    $destinatario_id = $_POST['destinatario_id'];
    $mensaje = trim($_POST['mensaje']);

    // Permitir destinatario_id = 0 (todas)
    if ($mensaje !== '' && $destinatario_id !== '') {
        $MensajeModel->enviar($remitente_id, $destinatario_id, $mensaje);
        header('Location: ../controllers/MensajesController.php');
        exit;
    } else {
        $error = "Debes seleccionar destinatario y escribir un mensaje.";
    }
}

// Listar mensajes recibidos
$usuario_id = $_SESSION['id_usuario'];
$mensajes = $MensajeModel->recibidos($usuario_id);


$usuario_id = $_SESSION['id_usuario'];
$mensajes = $MensajeModel->recibidos($usuario_id);
$mensajes_enviados = $MensajeModel->enviados($usuario_id);

// Para mostrar el formulario y los mensajes
require_once __DIR__ . '/../models/Empleado.php';
$empleadoModel = new EmpleadoModel($db);
$empleados = $empleadoModel->getAll();

include __DIR__ . '/../views/mensajes/index.php';