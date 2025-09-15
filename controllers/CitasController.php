
<?php
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once '../models/Cliente.php';
require_once '../models/Cita.php';
require_once '../models/Producto.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../config/notificaciones.php'; // <-- Añade esta línea


$MensajeModel = new MensajeModel($db);

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

// Instanciar modelos
$CitaModel = new Cita($db);
$ClienteModel = new Cliente($db);
$ProductoModel = new Producto($db);

// Notificaciones de citas próximas (Atelier)
$citas_proximas = $CitaModel->getCitasAviso($_SESSION['id_usuario']);
$notificaciones = [];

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

// =======================
// CREAR UNA CITA (POST)
// =======================
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $fecha_cita = htmlspecialchars($_POST['fecha_cita'] ?? '');
    $tipo_cita = htmlspecialchars($_POST['tipo_cita'] ?? '');
    $notas = htmlspecialchars($_POST['notas'] ?? '');
    $id_cliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
    $id_producto = isset($_POST['id_producto']) && $_POST['id_producto'] !== '' ? intval($_POST['id_producto']) : null;

    if ($CitaModel->create($fecha_cita, $tipo_cita, $notas, $id_cliente, $id_producto)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "OK";
            exit();
        }
        header('Location: ../controllers/CitasController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al crear la cita.";
    }
}

// =======================
// ACTUALIZAR CITA (POST)
// =======================
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_cita = filter_input(INPUT_POST, 'id_cita', FILTER_VALIDATE_INT);
    $fecha_cita = htmlspecialchars($_POST['fecha_cita'] ?? '');
    $tipo_cita = htmlspecialchars($_POST['tipo_cita'] ?? '');
    $notas = htmlspecialchars($_POST['notas'] ?? '');
    $id_cliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
    $id_producto = isset($_POST['id_producto']) && $_POST['id_producto'] !== '' ? intval($_POST['id_producto']) : null;

    if ($CitaModel->update($id_cita, $fecha_cita, $tipo_cita, $notas, $id_cliente, $id_producto)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: ../controllers/CitasController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al actualizar la cita.";
        exit();
    }
}

// =======================
// ELIMINAR CITA (GET)
// =======================
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_cita'])) {
    $id_cita = filter_input(INPUT_GET, 'id_cita', FILTER_VALIDATE_INT);

    if ($CitaModel->delete($id_cita)) {
        header('Location: ../controllers/CitasController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al eliminar la cita.";
    }
}

// =======================
// MOSTRAR DETALLES DE UNA CITA (GET)
// =======================
elseif (isset($_GET['action']) && $_GET['action'] == 'show' && isset($_GET['id_cita'])) {
    $id_cita = filter_input(INPUT_GET, 'id_cita', FILTER_VALIDATE_INT);
    $cita = $CitaModel->getById($id_cita);

    if ($cita) {
        $cliente = $CitaModel->getClientePorCita($id_cita);
        $producto = $CitaModel->getProductoPorCita($id_cita);

        include '../views/layouts/header.php';
        include '../views/citas/detalles.php';
        include '../views/layouts/footer.php';
    } else {
        echo "⚠️ Cita no encontrada.";
    }
}

// =======================
// LISTAR TODAS LAS CITAS (GET)
// =======================
elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    $citas = $CitaModel->selectAll();
    $clientes = $ClienteModel->selectAll();
    $productos = $ProductoModel->selectAll();

    include '../views/layouts/header.php';
    include '../views/citas/index.php';
    include '../views/layouts/footer.php';
}

// =======================
// MOSTRAR FORMULARIO DE CREACIÓN DE CITA (GET)
// =======================
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    $clientes = $ClienteModel->selectAll();
    $productos = $ProductoModel->selectAll();

    if (isset($_GET['modal']) && $_GET['modal'] == 1) {
        include '../views/citas/_form_crear.php';
    } else {
        include '../views/layouts/header.php';
        include '../views/citas/index.php';
        include '../views/layouts/footer.php';
    }
}

// =======================
// MOSTRAR FORMULARIO DE EDICIÓN DE CITA (GET)
// =======================
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id_cita'])) {
    $id_cita = filter_input(INPUT_GET, 'id_cita', FILTER_VALIDATE_INT);
    $cita = $CitaModel->getById($id_cita);

    if ($cita) {
        $cliente = $ClienteModel->getById($cita['id_cliente']);
        $productos = $ProductoModel->selectAllByCliente($cita['id_cliente']);

        if (isset($_GET['modal']) && $_GET['modal'] == 1) {
            include '../views/citas/_form_editar.php';
        } else {
            include '../views/layouts/header.php';
            include '../views/citas/index.php';
            include '../views/layouts/footer.php';
        }
    } else {
        echo "⚠️ Cita no encontrada.";
    }
}

// =======================
// OBTENER PRODUCTOS DE UN CLIENTE (AJAX)
// =======================
if (isset($_GET['action']) && $_GET['action'] == 'getProductosPorCliente' && isset($_GET['id_cliente'])) {
    $ProductoModel = new Producto($db);
    $productos = $ProductoModel->selectAllByCliente($_GET['id_cliente']);
    header('Content-Type: application/json');
    echo json_encode($productos);
    exit;
}
?>