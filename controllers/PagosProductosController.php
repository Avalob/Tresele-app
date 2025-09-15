<?php
require_once '../config/database.php';
require_once '../models/Pago.php';
require_once __DIR__ . '/../config/auth.php';
$pagosModel = new Pagos($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = $_POST['id_producto'] ?? null;

    // Añadir pago
    if (!isset($_POST['accion']) && isset($_POST['cantidad']) && $id_producto && $_POST['cantidad'] > 0) {
        $cantidad = $_POST['cantidad'];
        $fecha_pago = $_POST['fecha_pago'] ?? date('Y-m-d');
        $metodo_pago = $_POST['metodo_pago'] ?? null;
        $notas = $_POST['notas'] ?? null;
        $pagosModel->crearPago($id_producto, $cantidad, $fecha_pago, $metodo_pago, $notas);
    }

    // Editar pago
    if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
        $id_pago = $_POST['id_pago'];
        $cantidad = $_POST['cantidad'];
        $fecha_pago = $_POST['fecha_pago'];
        $metodo_pago = $_POST['metodo_pago'] ?? null;
        $notas = $_POST['notas'] ?? null;
        $pagosModel->editarPago($id_pago, $cantidad, $fecha_pago, $metodo_pago, $notas);
    }

    // Eliminar pago
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $id_pago = $_POST['id_pago'];
        $pagosModel->eliminarPago($id_pago);
    }

    // Redirige de vuelta a los detalles del producto
    header("Location: ../controllers/ProductosController.php?action=details&id_producto=$id_producto");
    exit();
} else {
    // Si no es POST, redirige al listado de productos
    header("Location: ../controllers/ProductosController.php?action=list");
    exit();
}
?>