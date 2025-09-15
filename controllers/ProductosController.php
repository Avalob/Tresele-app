<?php
require_once '../models/Pago.php';
require_once '../config/database.php';
require_once '../models/Producto.php';
require_once '../models/Cliente.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Mensaje.php';
require_once '../models/Cita.php'; // Incluye el modelo de Cita para notificaciones
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db);

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

// --- MODELOS ---
$PagosModel = new Pagos($db);
$ProductoModel = new Producto($db);
$ClienteModel = new Cliente($db);

// --- SUBIDA DE IMAGEN ---
if (
    ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'upload_image')
    && isset($_FILES['imagen']) && isset($_POST['id_producto'])
) {
    $id_producto = $_POST['id_producto'];
    $carpeta = __DIR__ . '/../assets/img/prendas_atelier/';
    if (!file_exists($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    if (!is_writable($carpeta)) {
        die("La carpeta $carpeta no tiene permisos de escritura.");
    }
    $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen']['name']);
    $rutaDestino = $carpeta . $nombreArchivo;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
        $rutaRelativa = 'assets/img/prendas_atelier/' . $nombreArchivo;
        $ProductoModel->agregarImagen($id_producto, $rutaRelativa);
    } else {
        die("Error al mover el archivo. Código: " . $_FILES['imagen']['error']);
    }
    header('Location: ../controllers/ProductosController.php?action=details&id_producto=' . $id_producto);
    exit;
}

// --- ELIMINAR IMAGEN ---
if (
    ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'delete_image')
    && isset($_POST['id_imagen']) && isset($_POST['id_producto'])
) {
    $id_imagen = $_POST['id_imagen'];
    $id_producto = $_POST['id_producto'];
    $stmt = $db->prepare("SELECT url FROM imagenes_productos WHERE id_imagen = ?");
    $stmt->execute([$id_imagen]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($img && isset($img['url'])) {
        $rutaFisica = __DIR__ . '/../' . $img['url'];
        if (file_exists($rutaFisica)) {
            unlink($rutaFisica);
        }
    }
    $stmt = $db->prepare("DELETE FROM imagenes_productos WHERE id_imagen = ?");
    $stmt->execute([$id_imagen]);
    header('Location: ../controllers/ProductosController.php?action=details&id_producto=' . $id_producto);
    exit;
}

// --- CREAR PAGO DE PRODUCTO ---
if (isset($_POST['accion']) && $_POST['accion'] == 'crear_pago') {
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    $fecha_pago = $_POST['fecha_pago'] ?? date('Y-m-d');
    $metodo_pago = $_POST['metodo_pago'];
    $notas = $_POST['notas'] ?? null;

    $PagosModel->crearPago($id_producto, $cantidad, $fecha_pago, $metodo_pago, $notas);

    header('Location: ../controllers/ProductosController.php?action=details&id_producto=' . $id_producto);
    exit;
}

// --- EDITAR PAGO DE PRODUCTO ---
if (isset($_POST['accion']) && $_POST['accion'] == 'editar_pago') {
    $id_pago = $_POST['id_pago'];
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    $fecha_pago = $_POST['fecha_pago'];
    $metodo_pago = $_POST['metodo_pago'];
    $notas = $_POST['notas'] ?? null;

    $PagosModel->editarPago($id_pago, $cantidad, $fecha_pago, $metodo_pago, $notas);

    header('Location: ../controllers/ProductosController.php?action=details&id_producto=' . $id_producto);
    exit;
}

// Eliminar pago
if (isset($_POST['accion']) && $_POST['accion'] == 'delete' && isset($_POST['id_pago'])) {
    $id_pago = $_POST['id_pago'];
    $id_producto = $_POST['id_producto'];
    $PagosModel->eliminarPago($id_pago);
    header('Location: ../controllers/ProductosController.php?action=details&id_producto=' . $id_producto);
    exit;
}

// ➕ CREAR PRODUCTO
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $nombre_producto = $_POST['nombre_producto'];
    $descripcion = $_POST['descripcion'];
    $fecha_evento = $_POST['fecha_evento'];
    $cliente_id = $_POST['cliente_id'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'] ?? 'pendiente';
    $tipo_servicio = $_POST['tipo_servicio'] ?? null;

    if ($ProductoModel->create($nombre_producto, $descripcion, $fecha_evento, $cliente_id, $precio, $estado, $tipo_servicio)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: ../controllers/ProductosController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al crear el producto.";
    }
}

// ✏️ EDITAR PRODUCTO (Mostrar formulario de edición)
elseif (isset($_GET['action']) && isset($_GET['id_producto']) && $_GET['action'] == 'edit') {
    $id_producto = $_GET['id_producto'];
    $producto = $ProductoModel->getById($id_producto);
    $cliente = $ProductoModel->getClientePorProducto($id_producto);

    if (isset($_GET['modal'])) {
        include '../views/productos/_form_editar.php';
        exit;
    }

    include '../views/layouts/header.php';
    include '../views/productos/editar.php';
    include '../views/layouts/footer.php';
    exit;
}

// 🔄 ACTUALIZAR PRODUCTO
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_producto = $_POST['id_producto'];
    $nombre_producto = $_POST['nombre_producto'];
    $descripcion = $_POST['descripcion'];
    $fecha_evento = $_POST['fecha_evento'];
    $cliente_id = $_POST['cliente_id'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'] ?? 'pendiente';
    $tipo_servicio = $_POST['tipo_servicio'] ?? null;

    if ($ProductoModel->update($id_producto, $nombre_producto, $descripcion, $fecha_evento, $cliente_id, $precio, $estado, $tipo_servicio)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo "ok";
            exit();
        }
        header('Location: ../controllers/ProductosController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al actualizar el producto.";
    }
}

// 🗑️ ELIMINAR PRODUCTO
elseif (isset($_GET['action']) && isset($_GET['id_producto']) && $_GET['action'] == 'delete') {
    $id_producto = $_GET['id_producto'];
    if ($ProductoModel->delete($id_producto)) {
        header('Location: ../controllers/ProductosController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al eliminar el producto.";
    }
}

// 📝 LISTAR PRODUCTOS
elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    $productos = $ProductoModel->selectAll();
    include '../views/layouts/header.php';
    include '../views/productos/index.php';
    include '../views/layouts/footer.php';
    exit;
}

// ➕ MOSTRAR FORMULARIO DE CREACIÓN (modal o página)
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    if (isset($_GET['modal'])) {
        include '../views/productos/_form_crear.php';
        exit;
    }
    include '../views/layouts/header.php';
    include '../views/productos/crear.php';
    include '../views/layouts/footer.php';
    exit;
}

// ➕ MOSTRAR DETALLES DEL PRODUCTO
elseif (isset($_GET['action']) && isset($_GET['id_producto']) && $_GET['action'] == 'details') {
    $id_producto = $_GET['id_producto'];
    $producto = $ProductoModel->getById($id_producto);
    $cliente = $ProductoModel->getClientePorProducto($id_producto);
    $citas = $ProductoModel->getCitasPorProducto($id_producto);
    $pagos = $ProductoModel->getPagosYpendiente($id_producto);

    $historial_pagos = $PagosModel->obtenerPagosPorProducto($id_producto);

    $stmt = $db->prepare("SELECT id_imagen, url FROM imagenes_productos WHERE id_producto = ?");
    $stmt->execute([$id_producto]);
    $imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    include '../views/layouts/header.php';
    include '../views/productos/detalles.php';
    include '../views/layouts/footer.php';
    exit;
}
?>