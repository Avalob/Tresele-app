
<?php

class Cita {
    private $db;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($db) {
        $this->db = $db;
    }

    // Obtener todas las citas con detalles de clientes y productos, incluyendo fecha del evento y tipo_servicio del producto
    public function selectAll() {
        $stmt = $this->db->query(
            "SELECT citas.id_cita, citas.fecha_cita, citas.tipo_cita, citas.notas, 
                    citas.id_cliente, citas.id_producto,
                    clientes.nombre AS nombre_cliente, 
                    productos.nombre_producto AS nombre_producto,
                    productos.fecha_evento AS fecha_evento,
                    productos.tipo_servicio AS tipo_servicio
             FROM citas
             LEFT JOIN clientes ON citas.id_cliente = clientes.id_cliente
             LEFT JOIN productos ON citas.id_producto = productos.id_producto"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una cita por su ID
    public function getById($id_cita) {
        $stmt = $this->db->prepare("SELECT * FROM citas WHERE id_cita = ?");
        $stmt->execute([$id_cita]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener las citas de un cliente específico, incluyendo fecha del evento y tipo_servicio del producto
    public function getByCliente($id_cliente) {
        $stmt = $this->db->prepare(
            "SELECT citas.id_cita, citas.fecha_cita, citas.tipo_cita, citas.notas, 
                    citas.id_producto, 
                    productos.nombre_producto AS nombre_producto,
                    productos.fecha_evento AS fecha_evento,
                    productos.tipo_servicio AS tipo_servicio
             FROM citas
             LEFT JOIN productos ON citas.id_producto = productos.id_producto
             WHERE citas.id_cliente = ?"
        );
        $stmt->execute([$id_cliente]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear una nueva cita
    public function create($fecha_cita, $tipo_cita, $notas, $id_cliente, $id_producto) {
        try {
            $query = "INSERT INTO citas (fecha_cita, tipo_cita, notas, id_cliente, id_producto) 
                      VALUES (:fecha_cita, :tipo_cita, :notas, :id_cliente, :id_producto)";
            $stmt = $this->db->prepare($query);

            $stmt->bindParam(':fecha_cita', $fecha_cita);
            $stmt->bindParam(':tipo_cita', $tipo_cita);
            $stmt->bindParam(':notas', $notas);
            $stmt->bindParam(':id_cliente', $id_cliente);

            // Si id_producto es null, pásalo como null real
            if ($id_producto === null) {
                $stmt->bindValue(':id_producto', null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(':id_producto', $id_producto, PDO::PARAM_INT);
            }

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // Actualiza una cita existente
    public function update($id_cita, $fecha_cita, $tipo_cita, $notas, $id_cliente, $id_producto) {
        $query = "UPDATE citas 
                  SET fecha_cita = :fecha_cita, tipo_cita = :tipo_cita, notas = :notas, id_cliente = :id_cliente, id_producto = :id_producto 
                  WHERE id_cita = :id_cita";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':fecha_cita', $fecha_cita);
        $stmt->bindParam(':tipo_cita', $tipo_cita);
        $stmt->bindParam(':notas', $notas);
        $stmt->bindParam(':id_cliente', $id_cliente);
        if ($id_producto === null) {
            $stmt->bindValue(':id_producto', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':id_producto', $id_producto, PDO::PARAM_INT);
        }
        $stmt->bindParam(':id_cita', $id_cita);

        if (!$stmt->execute()) {
            error_log("Error SQL: " . print_r($stmt->errorInfo(), true));
            return false;
        }
        return true;
    }

    // Elimina una cita por su ID
    public function delete($id_cita) {
        $stmt = $this->db->prepare("DELETE FROM citas WHERE id_cita = ?");
        return $stmt->execute([$id_cita]);
    }

    // Obtiene los productos asociados a un cliente específico
    public function getProductosPorCliente($id_cliente) {
        $stmt = $this->db->prepare(
            "SELECT id_producto, nombre_producto 
             FROM productos 
             WHERE cliente_id = ?"
        );
        $stmt->execute([$id_cliente]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene la información del cliente asociado a una cita específica
    public function getClientePorCita($id_cita) {
        $stmt = $this->db->prepare(
            "SELECT clientes.* 
             FROM citas
             JOIN clientes ON citas.id_cliente = clientes.id_cliente
             WHERE citas.id_cita = ?"
        );
        $stmt->execute([$id_cita]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtiene la información del producto asociado a una cita específica
    public function getProductoPorCita($id_cita) {
        $stmt = $this->db->prepare(
            "SELECT productos.* 
             FROM citas
             JOIN productos ON citas.id_producto = productos.id_producto
             WHERE citas.id_cita = ?"
        );
        $stmt->execute([$id_cita]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Método para obtener los eventos del calendario
    public function getEventosCalendar() {
        $stmt = $this->db->query("SELECT id_cita, fecha_cita, tipo_cita FROM citas");
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($eventos as &$evento) {
            if (empty($evento['tipo_cita'])) {
                $evento['tipo_cita'] = 'Tipo de cita no disponible';
            }
            $evento['description'] = 'Tipo de cita: ' . $evento['tipo_cita'];
            $evento['start'] = $evento['fecha_cita'];
            $evento['end'] = $evento['fecha_cita'];
        }
        return $eventos;
    }
    public function getCitasAviso($usuario_id) {
    $sql = "SELECT c.id_cita, c.fecha_cita, cli.nombre AS nombre_cliente, c.tipo_cita
            FROM citas c
            LEFT JOIN clientes cli ON c.id_cliente = cli.id_cliente
            WHERE c.fecha_cita >= CURDATE() AND c.fecha_cita <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
            ORDER BY c.fecha_cita ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>