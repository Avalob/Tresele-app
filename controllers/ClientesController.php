
<?php
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once '../models/Cliente.php';
require_once '../models/Cita.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../config/notificaciones.php'; // <-- Añade esta línea

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

$ClienteModel = new Cliente($db);

// ➕ CREAR CLIENTE
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'] ?? null;
    $direccion = $_POST['direccion'] ?? null;
    $notas = $_POST['notas'] ?? null;

    if ($ClienteModel->create($nombre, $telefono, $correo, $direccion, $notas)) {
        // Si es AJAX, responde solo "ok"
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: ../controllers/ClientesController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al crear el cliente.";
    }
}

// ✏️ EDITAR CLIENTE (Mostrar formulario de edición en modal AJAX)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id_cliente'])) {
    $id_cliente = $_GET['id_cliente'];
    $cliente = $ClienteModel->getById($id_cliente);

    // Si es petición AJAX para modal, solo el formulario
    if (isset($_GET['modal'])) {
        include '../views/clientes/_form_editar.php';
        exit;
    }

    // Si no, vista completa
    include '../views/layouts/header.php';
    include '../views/clientes/editar.php';
    include '../views/layouts/footer.php';
}

// 🔄 ACTUALIZAR CLIENTE
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_cliente = $_POST['id_cliente'];
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'] ?? null;
    $direccion = $_POST['direccion'] ?? null;
    $notas = $_POST['notas'] ?? null;

    if ($ClienteModel->update($id_cliente, $nombre, $telefono, $correo, $direccion, $notas)) {
        // Si es AJAX, responde solo "ok"
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: ../controllers/ClientesController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al actualizar el cliente.";
    }
}

// 🗑️ ELIMINAR CLIENTE
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_cliente'])) {
    $id = $_GET['id_cliente'];
    if ($ClienteModel->delete($id)) {
        header('Location: ../controllers/ClientesController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al eliminar el cliente.";
    }
}

// 📝 MOSTRAR DETALLES DE UN CLIENTE
elseif (isset($_GET['action']) && isset($_GET['id_cliente']) && $_GET['action'] == 'show') {
    $id_cliente = $_GET['id_cliente'];
    $cliente = $ClienteModel->getById($id_cliente);
    $productos = $ClienteModel->getProductosPorCliente($id_cliente);
    $CitaModel = new Cita($db);
    $citas = $CitaModel->getByCliente($id_cliente);

    include '../views/layouts/header.php';
    include '../views/clientes/detalles.php';
    include '../views/layouts/footer.php';
}

// 📝 LISTAR CLIENTES
elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    $clientes = $ClienteModel->selectAll();
    include '../views/layouts/header.php';
    include '../views/clientes/index.php';
    include '../views/layouts/footer.php';
}

// ➕ MOSTRAR FORMULARIO DE CREACIÓN (modal o página)
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    if (isset($_GET['modal'])) {
        include '../views/clientes/_form_crear.php';
        exit;
    }
    include '../views/layouts/header.php';
    include '../views/clientes/crear.php';
    include '../views/layouts/footer.php';
}