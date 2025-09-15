<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../models/Mensaje.php'; // <-- Añade esta línea
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones


$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);

$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5); // Solo los 5 más recientes
// 1. Alumnos activos (azul)
$stmt = $db->query("SELECT COUNT(*) FROM alumnos WHERE activo = 1");
$alumnos_activos = $stmt->fetchColumn();

// 2. Prendas pendientes Atelier (verde)
// Estado != 'terminado' y != 'entregado'
$stmt = $db->query("SELECT COUNT(*) FROM productos WHERE estado NOT IN ('terminado','entregado')");
$prendas_pendientes_atelier = $stmt->fetchColumn();

// 3. Prendas pendientes Llop (amarilla)
// Estado != 'terminado' y != 'entregado'
$stmt = $db->query("SELECT COUNT(*) FROM pedido_llop WHERE estado NOT IN ('terminado','entregado')");
$prendas_pendientes_llop = $stmt->fetchColumn();

// 4. Citas pendientes (azul claro)
// Todas las citas desde hoy en adelante
$stmt = $db->prepare("SELECT COUNT(*) FROM citas WHERE fecha_cita >= CURDATE()");
$stmt->execute();
$citas_pendientes = $stmt->fetchColumn();

// --------- GRÁFICAS ---------

// 1. Número de alumnos por mes
$stmt = $db->query("
    SELECT DATE_FORMAT(mes, '%Y-%m') as mes, COUNT(DISTINCT alumno_id) as total
    FROM matriculas
    GROUP BY mes
    ORDER BY mes ASC
    LIMIT 12
");
$alumnos_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Alumnos por clase (turno y día)
$stmt = $db->query("
    SELECT CONCAT(UPPER(LEFT(t.dia,1)), SUBSTRING(t.dia,2), ' ', t.franja) AS clase,
           COUNT(DISTINCT m.alumno_id) as total
    FROM matriculas m
    JOIN turnos t ON m.turno_id = t.id
    GROUP BY t.dia, t.franja
    ORDER BY 
        FIELD(t.dia, 'lunes','martes','miercoles','jueves','viernes','sabado','domingo'),
        t.franja
");
$alumnos_por_clase = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Prendas Atelier hechas por mes (productos terminados o entregados)
$stmt = $db->query("
    SELECT DATE_FORMAT(fecha_evento, '%Y-%m') as mes, COUNT(*) as total
    FROM productos
    WHERE estado IN ('terminado','entregado')
    GROUP BY mes
    ORDER BY mes ASC
    LIMIT 12
");
$prendas_atelier_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. Prendas Llop terminadas por mes
$stmt = $db->query("
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') as mes, COUNT(*) as total
    FROM pedido_llop
    WHERE estado = 'terminado'
    GROUP BY mes
    ORDER BY mes ASC
    LIMIT 12
");
$prendas_llop_terminadas_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Prendas Atelier pendientes por confeccionar (no terminadas ni entregadas)
$stmt = $db->query("
    SELECT COUNT(*) as total
    FROM productos
    WHERE estado NOT IN ('terminado','entregado')
");
$trabajo_pendiente_atelier = $stmt->fetchColumn();

// 6. Prendas Llop pendientes por confeccionar (no terminadas ni entregadas)
$stmt = $db->query("
    SELECT COUNT(*) as total
    FROM pedido_llop
    WHERE estado NOT IN ('terminado','entregado')
");
$trabajo_pendiente_llop = $stmt->fetchColumn();

// Carga la vista (los includes de header/footer van en la vista)
include '../views/home.php';