<?php
// Configuración de la conexión a la base de datos del nuevo dominio
$host = "localhost"; // host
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

// Consulta SQL con JOIN para obtener citas, clientes y productos
$sql = "SELECT 
    c.id_cita, 
    c.fecha_cita,
    c.tipo_cita,
    c.notas,
    p.tipo_servicio,
    cli.nombre AS nombre_cliente,
    cli.telefono,
    cli.correo,
    p.nombre_producto,
    p.descripcion AS descripcion_producto,
    p.fecha_evento
FROM citas c
LEFT JOIN clientes cli ON c.id_cliente = cli.id_cliente
LEFT JOIN productos p ON c.id_producto = p.id_producto";

$stmt = $db->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$eventos = [];

// Recorro los resultados y armo el array de eventos para el calendario
foreach ($result as $row) {
    // Asigno una clase CSS según el tipo de cita
    $tipo = strtolower($row['tipo_cita']);
    $class = 'evento-default';
    switch ($tipo) {
        case 'primera': $class = 'evento-primera'; break;
        case 'prueba': $class = 'evento-prueba'; break;
        case 'seguimiento': $class = 'evento-seguimiento'; break;
        case 'entrega': $class = 'evento-entrega'; break;
        case 'final': $class = 'evento-final'; break;
    }
    // Estructura del evento para FullCalendar
    $eventos[] = [
        'id' => $row['id_cita'],
        'title' => $row['nombre_cliente'],
        'start' => $row['fecha_cita'],
        'end' => $row['fecha_cita'],
        'className' => [$class], // Clase CSS para el evento
        'description' => 'Tipo de cita: ' . $row['tipo_cita'],
        'extendedProps' => [
            'id_cita' => $row['id_cita'],
            'tipo_cita' => $row['tipo_cita'],
            'estado' => $row['tipo_cita'],
            'notas' => $row['notas'],
            'tipo_servicio' => $row['tipo_servicio'],
            'nombre_cliente' => $row['nombre_cliente'],
            'telefono' => $row['telefono'],
            'correo' => $row['correo'],
            'nombre_producto' => $row['nombre_producto'],
            'descripcion_producto' => $row['descripcion_producto'],
            'fecha_evento' => $row['fecha_evento']
        ]
    ];
}

// Devuelvo los eventos en formato JSON para el calendario
header('Content-Type: application/json');
echo json_encode($eventos);
?>