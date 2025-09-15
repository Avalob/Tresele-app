<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once '../models/LlopPedidos.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);
$LlopPedidosModel = new LlopPedidos($db);

// Crear pedido
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $id_prenda = $_POST['id_prenda'];

    // Obtener el precio real de la prenda desde la base de datos para evitar manipulación en el cliente
    $prenda = $LlopPedidosModel->getPrendaById($id_prenda);
    $precio = $prenda ? $prenda['precio'] : 0;

    $estado = $_POST['estado'] ?? 'pendiente';
    $pagado = isset($_POST['pagado']) ? (int)$_POST['pagado'] : 0;
    $fecha_pedido = $_POST['fecha_pedido'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $notas = $_POST['notas'];
    $tipo = $_POST['tipo'] ?? 'coleccion';

    $LlopPedidosModel->create($id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo);

    // Si es AJAX, responde solo "ok"
    if (
        isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) {
        echo 'ok';
        exit;
    }

    header('Location: LlopPedidosController.php?action=list');
    exit();
}

// Mostrar formulario de crear pedido (pantalla completa o modal)
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    $todas_prendas = $LlopPedidosModel->getAllPrendasLlop();
    if (isset($_GET['modal']) && $_GET['modal'] == '1') {
        // Solo el formulario, sin header/footer
        include '../views/llop/pedidos/_form_crear.php';
    } else {
        // Pantalla completa
        include '../views/layouts/header.php';
        include '../views/llop/pedidos/_form_crear.php';
        include '../views/layouts/footer.php';
    }
    exit;
}

// Mostrar formulario de editar pedido (modal o pantalla completa)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id_pedido'])) {
    $id_pedido = $_GET['id_pedido'];
    $pedido = $LlopPedidosModel->getById($id_pedido);
    $todas_prendas = $LlopPedidosModel->getAllPrendasLlop();

    if (isset($_GET['modal']) && $_GET['modal'] == '1') {
        include '../views/llop/pedidos/_form_editar.php';
    } else {
        include '../views/layouts/header.php';
        include '../views/llop/pedidos/_form_editar.php';
        include '../views/layouts/footer.php';
    }
    exit;
}

// Procesar edición de pedido
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_pedido = $_POST['id_pedido'];
    $id_prenda = $_POST['id_prenda'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'];
    $pagado = isset($_POST['pagado']) ? (int)$_POST['pagado'] : 0;
    $fecha_pedido = $_POST['fecha_pedido'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $notas = $_POST['notas'];
    $tipo = $_POST['tipo'] ?? 'coleccion';

    try {
        $ok = $LlopPedidosModel->update($id_pedido, $id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo);
    } catch (Exception $e) {
        // Devuelve el error al frontend para depuración AJAX
        echo 'ERROR: ' . $e->getMessage();
        exit;
    }

    // Si es AJAX, responde solo "ok" o el error
    if (
        isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) {
        if ($ok) {
            echo 'ok';
        } else {
            // Devuelve el error SQL si lo hay
            $errorInfo = $LlopPedidosModel->getLastPdoError();
            echo 'error en update: ' . $errorInfo;
        }
        exit;
    }

    header('Location: LlopPedidosController.php?action=details&id_pedido=' . $id_pedido);
    exit;
}

// Eliminar pedido
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_pedido'])) {
    $id_pedido = $_GET['id_pedido'];
    $LlopPedidosModel->delete($id_pedido);
    header('Location: LlopPedidosController.php?action=list');
    exit();
}

// Listar pedidos (dos tablas: colección y reposición)
elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    $pedidos_coleccion = $LlopPedidosModel->selectColeccion();
    $pedidos_reposicion = $LlopPedidosModel->selectReposicion();
    include '../views/layouts/header.php';
    include '../views/llop/pedidos/index.php';
    include '../views/layouts/footer.php';
}

// Detalles de pedido
elseif (isset($_GET['action']) && $_GET['action'] == 'details' && isset($_GET['id_pedido'])) {
    $id_pedido = $_GET['id_pedido'];
    // Trae todos los datos de la prenda asociada al pedido
    $pedido = $LlopPedidosModel->getById($id_pedido);

    include '../views/layouts/header.php';
    include '../views/llop/pedidos/detalles.php';
    include '../views/layouts/footer.php';
}
?>