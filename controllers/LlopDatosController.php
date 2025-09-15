<?php
require_once '../config/database.php'; // Ajusta la ruta si es necesario
require_once '../models/LlopDatos.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

$LlopDatosModel = new LlopDatos($db);

// Mostrar detalles de los datos de Llop
if (isset($_GET['action']) && $_GET['action'] == 'show' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $llop = $LlopDatosModel->getById($id);

    include '../views/layouts/header.php';
    include '../views/llop/datos/detalles.php';
    include '../views/layouts/footer.php';
}


// Editar datos de Llop (mostrar formulario)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $llop = $LlopDatosModel->getById($id);

    // Si es petición AJAX para modal, solo el formulario
    if (isset($_GET['modal'])) {
        include '../views/llop/datos/_form_editar.php';
        exit;
    }

    // Si no, vista completa
    include '../views/layouts/header.php';
    include '../views/llop/datos/_form_editar.php';
    include '../views/layouts/footer.php';
}
// Actualizar datos de Llop
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id = intval($_POST['id']);
    $nombre_empresa = $_POST['nombre_empresa'];
    $direccion_tiendas = $_POST['direccion_tiendas'];
    $correo_empresa = $_POST['correo_empresa'];
    $nombre_disenador = $_POST['nombre_disenador'];
    $telefono_disenador = $_POST['telefono_disenador'];
    $email_disenador = $_POST['email_disenador'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $pagina_web = $_POST['pagina_web'];
    $redes_sociales = $_POST['redes_sociales'];
    $notas = $_POST['notas'];

    if ($LlopDatosModel->update($id, $nombre_empresa, $direccion_tiendas, $correo_empresa, $nombre_disenador, $telefono_disenador, $email_disenador, $fecha_inicio, $pagina_web, $redes_sociales, $notas)) {
        // Si la petición es AJAX, responde solo "OK"
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: LlopDatosController.php?action=show&id=' . $id);
        exit();
    } else {
        echo "⚠️ Error al actualizar la cita.";
        exit();
    }
}

// Acción por defecto: mostrar detalles del primer registro
else {
    $llop = $LlopDatosModel->getFirst();
    if ($llop) {
        header('Location: LlopDatosController.php?action=show&id=' . $llop['id']);
        exit();
    } else {
        echo "No hay datos de Llop registrados.";
    }
}
?>