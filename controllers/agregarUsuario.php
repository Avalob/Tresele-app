<?php
session_start();
include '../config/database.php'; // Ajusta la ruta si es necesario

$mensaje = '';
$clave_correcta = 'FaniSaraAndrea3'; // Cambia esto por tu clave secreta

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave_secreta = $_POST['clave_secreta'] ?? '';
    if ($clave_secreta !== $clave_correcta) {
        $mensaje = '<div style="color:red;">Clave secreta incorrecta.</div>';
    } else {
        $nombre_usuario = $_POST['nombre_usuario'] ?? '';
        $correo_usuario = $_POST['correo_usuario'] ?? '';
        $contrasena = $_POST['contrasena_usuario'] ?? '';
        $rol = $_POST['rol'] ?? 'usuario';
        $imagen_usuario = null;

        // Procesar imagen si se sube una nueva
        if (isset($_FILES['imagen_usuario']) && $_FILES['imagen_usuario']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['imagen_usuario']['tmp_name'];
            $nombre_archivo = uniqid() . '_' . basename($_FILES['imagen_usuario']['name']);
            $ruta_destino = "../assets/img/usuarios/" . $nombre_archivo;
            move_uploaded_file($tmp_name, $ruta_destino);
            $imagen_usuario = "assets/img/usuarios/" . $nombre_archivo;
        }

        if ($nombre_usuario && $correo_usuario && $contrasena) {
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            try {
                $sql = "INSERT INTO usuarios (nombre_usuario, correo_usuario, contrasena_usuario, imagen_usuario, rol) VALUES (?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $ok = $stmt->execute([
                    $nombre_usuario,
                    $correo_usuario,
                    $contrasena_hash,
                    $imagen_usuario,
                    $rol
                ]);
                if ($ok) {
                    $mensaje = '<div style="color:green;">Usuario agregado correctamente.</div>';
                } else {
                    $mensaje = '<div style="color:red;">Error al agregar usuario.</div>';
                }
            } catch (PDOException $e) {
                $mensaje = '<div style="color:red;">Error en la base de datos: ' . $e->getMessage() . '</div>';
            }
        } else {
            $mensaje = '<div style="color:red;">Todos los campos son obligatorios.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario Manualmente</title>
</head>
<body>
    <h2>Agregar Usuario Manualmente</h2>
    <?php if ($mensaje) echo $mensaje; ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <div>
            <label>Nombre:</label>
            <input type="text" name="nombre_usuario" required>
        </div>
        <div>
            <label>Correo:</label>
            <input type="email" name="correo_usuario" required>
        </div>
        <div>
            <label>Contraseña:</label>
            <input type="password" name="contrasena_usuario" required>
        </div>
        <div>
            <label>Rol:</label>
            <select name="rol">
                <option value="usuario">Usuario</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div>
            <label>Imagen (opcional):</label>
            <input type="file" name="imagen_usuario" accept="image/*">
        </div>
        <div>
            <label>Clave secreta:</label>
            <input type="password" name="clave_secreta" required>
        </div>
        <button type="submit">Agregar usuario</button>
    </form>
        <?php if ($mensaje && strpos($mensaje, 'correctamente') !== false): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        Swal.fire({
            icon: 'success',
            title: '¡Usuario agregado!',
            text: 'El usuario se ha creado correctamente.',
            timer: 1800,
            showConfirmButton: false
        });
        </script>
    <?php endif; ?>
</body>
</html>
</body>
</html>