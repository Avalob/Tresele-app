<?php
session_start();
include '../config/database.php'; // Aquí se define $db (PDO)
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../config/auth.php';

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5); // Solo los 5 más recientes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'editar') {
    $id_usuario = $_POST['id_usuario'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $correo_usuario = $_POST['correo_usuario'];
    $contrasena = $_POST['contrasena_usuario'];
    $imagen_actual = $_SESSION['usuario_data']['imagen_usuario'];

    // Procesar imagen si se sube una nueva
    if (isset($_FILES['imagen_usuario']) && $_FILES['imagen_usuario']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['imagen_usuario']['tmp_name'];
        $nombre_archivo = uniqid() . '_' . basename($_FILES['imagen_usuario']['name']);
        $ruta_destino = "../assets/img/usuarios/" . $nombre_archivo;
        move_uploaded_file($tmp_name, $ruta_destino);
        $imagen_usuario = "assets/img/usuarios/" . $nombre_archivo;
    } else {
        $imagen_usuario = $imagen_actual;
    }

    try {
        if (!empty($contrasena)) {
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre_usuario=?, correo_usuario=?, contrasena_usuario=?, imagen_usuario=? WHERE id_usuario=?";
            $stmt = $db->prepare($sql);
            $ok = $stmt->execute([$nombre_usuario, $correo_usuario, $contrasena_hash, $imagen_usuario, $id_usuario]);
        } else {
            $sql = "UPDATE usuarios SET nombre_usuario=?, correo_usuario=?, imagen_usuario=? WHERE id_usuario=?";
            $stmt = $db->prepare($sql);
            $ok = $stmt->execute([$nombre_usuario, $correo_usuario, $imagen_usuario, $id_usuario]);
        }

        if ($ok) {
            // Actualiza los datos en la sesión
            $sql = "SELECT * FROM usuarios WHERE id_usuario=?";
            $stmt2 = $db->prepare($sql);
            $stmt2->execute([$id_usuario]);
            $usuario_actualizado = $stmt2->fetch(PDO::FETCH_ASSOC);
            $_SESSION['usuario_data'] = $usuario_actualizado;
            $_SESSION['usuario'] = $usuario_actualizado['nombre_usuario'];
            $_SESSION['ruta_imagen'] = $usuario_actualizado['imagen_usuario'];

            header("Location: ../views/detallesUsuario.php?ok=1");
            exit();
        } else {
            header("Location: ../views/editarUsuario.php?error=1");
            exit();
        }
    } catch (PDOException $e) {
        // Puedes mostrar el error si es desarrollo
        die("Error en la base de datos: " . $e->getMessage());
    }
}
?>