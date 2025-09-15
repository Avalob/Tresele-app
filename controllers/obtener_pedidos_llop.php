<?php
// Configuración de la conexión a la base de datos del nuevo dominio
$host = "localhost"; // Cambia si tu hosting usa otro host
$dbname = "u362208350_tresele"; // Nombre de la base de datos
$username = "u362208350_andrea"; // Usuario de la base de datos
$password = "oHz8JF@vG6"; // Contraseña de la base de datos

try {
    // Conexión PDO a MySQL con charset utf8mb4 y puerto 3306
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4;port=3306", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    // Si falla la conexión, muestro mensaje de error y detengo el script
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

header('Content-Type: application/json');

// Consulta para obtener los pedidos de Llop con el nombre de la prenda
$sql = "SELECT p.id_pedido, p.fecha_entrega, p.estado, p.precio, pr.nombre_prenda
        FROM pedido_llop p
        JOIN prendas_llop pr ON p.id_prenda = pr.id_prenda";
$stmt = $db->prepare($sql);
$stmt->execute();
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$eventos = [];
// Recorro los pedidos y armo el array de eventos para el calendario
foreach ($pedidos as $pedido) {
    $eventos[] = [
        'id' => $pedido['id_pedido'],
        'title' => $pedido['nombre_prenda'], // Mostrar nombre de la prenda
        'start' => date('Y-m-d', strtotime($pedido['fecha_entrega'])),
        'end' => date('Y-m-d', strtotime($pedido['fecha_entrega'])),
        'className' => ['pedido-llop'],
        'id_pedido' => $pedido['id_pedido'],
        'estado' => $pedido['estado'],
        'precio' => $pedido['precio']
    ];
}

// Devuelvo los eventos en formato JSON para el calendario
echo json_encode($eventos);
?>