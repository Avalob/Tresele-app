<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tresele · Acceso</title>
    <!-- Incluyo Bootstrap 5 desde CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <!-- Fuente Poppins de Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Iconos de Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Mi hoja de estilos personalizada -->
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card login-card shadow-lg p-4">
                    <div class="text-center">
                        <!-- Logo de mi proyecto -->
                        <img src="assets/img/logo-sin-fondo.png" alt="Tresele" class="brand-logo">
                        <h3 class="login-title mb-2">Acceso Tresele</h3>
                        <div class="mb-3 login-bienvenida">Bienvenido/a al panel Atelier</div> 
                        <!-- Muestro avisos si la sesión expiró o hubo error de login -->
                        <?php
                        session_start();
                        // Si la sesión expiró por inactividad, muestro aviso
                        if (isset($_GET['expirado'])) {
                            echo '<div class="alert alert-warning" role="alert">
                                Tu sesión ha expirado por inactividad. Por favor, inicia sesión de nuevo.
                            </div>';
                        }
                        // Si hubo error de login, muestro el mensaje y lo elimino de la sesión
                        if (isset($_SESSION['error_login'])) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo $_SESSION['error_login'];
                            echo '</div>';
                            unset($_SESSION['error_login']);
                        }
                        ?>
                        <!-- Formulario de acceso -->
                        <form action="login.php" method="POST" class="mt-2">
                            <div class="mb-3">
                                <label class="form-label" for="usuario"><i class="fas fa-user me-1"></i> Usuario</label>
                                <input type="text" class="form-control" placeholder="Usuario" name="usuario" id="usuario" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="contrasena"><i class="fas fa-lock me-1"></i> Contraseña</label>
                                <input type="password" class="form-control" placeholder="Contraseña" name="contrasena" id="contrasena" required>
                            </div>
                            <button type="submit" class="btn btn-tresele w-100 mb-2">
                                <i class="fas fa-sign-in-alt me-1"></i> Entrar
                            </button>
                        </form>
                        <div class="text-center mt-2">
                            <a href="#" class="login-footer">¿Olvidaste tu contraseña?</a>
                        </div>
                    </div>
                </div>
                <!-- Pie de página con copyright y autor -->
                <div class="text-center mt-3 login-footer">
                    &copy; <?php echo date('Y'); ?> Tresele Atelier · <span style="color:#176B87;">by Avalob</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Incluyo Bootstrap JS desde CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>