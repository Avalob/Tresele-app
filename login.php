<?php
session_start(); // Inicio la sesión para manejar los intentos y el login

// --- BLOQUEO POR INTENTOS FALLIDOS DE LOGIN ---
$max_intentos = 5; // Número máximo de intentos permitidos
$tiempo_bloqueo = 300; // Tiempo de bloqueo en segundos (5 minutos)

// Inicializo los contadores de intentos y bloqueo si no existen
if (!isset($_SESSION['intentos_login'])) $_SESSION['intentos_login'] = 0;
if (!isset($_SESSION['bloqueo_login'])) $_SESSION['bloqueo_login'] = 0;

// Si el usuario está bloqueado, muestro mensaje y lo redirijo
if ($_SESSION['bloqueo_login'] > time()) {
    $_SESSION['error_login'] = "Demasiados intentos fallidos. Intenta de nuevo en " . ($_SESSION['bloqueo_login'] - time()) . " segundos.";
    header("Location: index.php");
    exit();
}
// --- FIN BLOQUEO ---

require_once 'config/database.php'; // Incluyo mi archivo de conexión a la base de datos

// Recojo los datos enviados desde el formulario
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

try {
    // Busco el usuario en la base de datos
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE nombre_usuario = :usuario");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();
    $validar_login = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($validar_login) {
        // Si el usuario existe, verifico la contraseña
        if (password_verify($contrasena, $validar_login['contrasena_usuario'])) {
            // Si la contraseña es correcta, guardo los datos en la sesión
            $_SESSION['usuario'] = $validar_login['nombre_usuario'];
            $_SESSION['correo'] = $validar_login['correo_usuario'];
            $_SESSION['rol'] = $validar_login['rol'];
            $_SESSION['id_usuario'] = $validar_login['id_usuario'];
            $_SESSION['ruta_imagen'] = !empty($validar_login['imagen_usuario']) ? $validar_login['imagen_usuario'] : '';
            $_SESSION['usuario_data'] = $validar_login;
            $_SESSION['intentos_login'] = 0; // Reinicio los intentos
            $_SESSION['bloqueo_login'] = 0;  // Quito el bloqueo

            // Guardar la última conexión
            $stmtUpdate = $db->prepare("UPDATE usuarios SET ultima_conexion = NOW() WHERE id_usuario = :id");
            $stmtUpdate->bindParam(':id', $validar_login['id_usuario']);
            $stmtUpdate->execute();

            // Redirijo al usuario al panel principal tras login correcto
            header("Location: controllers/HomeController.php");
            exit();
        } else {
            // Si la contraseña es incorrecta, aumento el contador de intentos
            $_SESSION['intentos_login']++;
            if ($_SESSION['intentos_login'] >= $max_intentos) {
                // Si supera el máximo, lo bloqueo
                $_SESSION['bloqueo_login'] = time() + $tiempo_bloqueo;
                $_SESSION['error_login'] = "Demasiados intentos fallidos. Intenta de nuevo en $tiempo_bloqueo segundos.";
            } else {
                $_SESSION['error_login'] = "Contraseña incorrecta. Intentos restantes: " . ($max_intentos - $_SESSION['intentos_login']);
            }
            header("Location: index.php");
            exit();
        }
    } else {
        // Si el usuario no existe, aumento el contador de intentos
        $_SESSION['intentos_login']++;
        if ($_SESSION['intentos_login'] >= $max_intentos) {
            $_SESSION['bloqueo_login'] = time() + $tiempo_bloqueo;
            $_SESSION['error_login'] = "Demasiados intentos fallidos. Intenta de nuevo en $tiempo_bloqueo segundos.";
        } else {
            $_SESSION['error_login'] = "Usuario no encontrado. Intentos restantes: " . ($max_intentos - $_SESSION['intentos_login']);
        }
        header("Location: index.php");
        exit();
    }

} catch (PDOException $e) {
    // Si ocurre un error con la base de datos, lo registro y muestro mensaje genérico
    error_log("Error en login.php: " . $e->getMessage());
    $_SESSION['error_login'] = "Error interno al intentar iniciar sesión. Por favor, inténtalo de nuevo más tarde.";
    header("Location: index.php");
    exit();
}
?>