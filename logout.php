<?php
session_start(); // Inicio la sesión para poder destruirla
session_unset(); // Elimino todas las variables de sesión
session_destroy(); // Destruyo la sesión completamente
header("Location: index.php"); // Redirijo al login
exit();
?>