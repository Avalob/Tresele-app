
<?php

require_once '../config/database.php';
require_once '../models/MaterialLlop.php';
require_once __DIR__ . '/../config/auth.php'; 
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);
$MaterialModel = new MaterialLlop($db);

// ➕ CREAR MATERIAL (procesar formulario)
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $nombre = $_POST['nombre'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $color = $_POST['color'] ?? '';
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $notas = $_POST['notas'] ?? '';

    if ($MaterialModel->create($nombre, $tipo, $color, $disponible, $notas)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: MaterialesLlopController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al crear el material.";
    }
}

// ➕ MOSTRAR FORMULARIO DE CREACIÓN (modal o página)
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    if (isset($_GET['modal'])) {
        include '../views/llop/materiales/_form_crear.php';
        exit;
    } else {
        include '../views/layouts/header.php';
        include '../views/llop/materiales/_form_crear.php';
        include '../views/layouts/footer.php';
        exit;
    }
}

// ✏️ EDITAR MATERIAL (mostrar formulario de edición)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id_material'])) {
    $id_material = $_GET['id_material'];
    $material = $MaterialModel->getById($id_material);

    if (isset($_GET['modal'])) {
        include '../views/llop/materiales/_form_editar.php';
        exit;
    } else {
        include '../views/layouts/header.php';
        include '../views/llop/materiales/_form_editar.php';
        include '../views/layouts/footer.php';
        exit;
    }
}

// 🔄 ACTUALIZAR MATERIAL (procesar edición)
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_material = $_POST['id_material'];
    $nombre = $_POST['nombre'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $color = $_POST['color'] ?? '';
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $notas = $_POST['notas'] ?? '';

    if ($MaterialModel->update($id_material, $nombre, $tipo, $color, $disponible, $notas)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: MaterialesLlopController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al actualizar el material.";
    }
}

// 🗑️ ELIMINAR MATERIAL
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_material'])) {
    $id_material = $_GET['id_material'];
    if ($MaterialModel->delete($id_material)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: MaterialesLlopController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al eliminar el material.";
    }
}

// 📝 LISTAR MATERIALES (con header y footer)
elseif (!isset($_GET['action']) || $_GET['action'] == 'list') {
    $tipo = $_GET['tipo'] ?? null;
    $materiales = $MaterialModel->selectAll($tipo);
    $tipos = $MaterialModel->getTipos();
    include '../views/layouts/header.php';
    include '../views/llop/materiales/index.php';
    include '../views/layouts/footer.php';
    exit;
}

// Si no coincide ninguna acción, redirige al listado
header('Location: MaterialesLlopController.php?action=list');
exit;