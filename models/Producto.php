<?php
class Producto
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // 🔍 Obtener todos los productos
    public function selectAll()
    {
        try {
            $stmt = $this->db->query("
                SELECT 
                    p.*, 
                    c.nombre AS cliente,
                    IFNULL((SELECT SUM(cantidad) FROM pagos_productos WHERE id_producto = p.id_producto), 0) AS pagado
                FROM productos p
                LEFT JOIN clientes c ON p.cliente_id = c.id_cliente
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "😓 Error al obtener productos: " . $e->getMessage();
            return [];
        }
    }

public function getProductosProximosEvento($dias = 3) {
    $sql = "SELECT id_producto, nombre_producto, fecha_evento
            FROM productos
            WHERE fecha_evento >= CURDATE() AND fecha_evento <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
            ORDER BY fecha_evento ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$dias]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    // ➕ Añadir un nuevo producto
    public function create($nombre_producto, $descripcion, $fecha_evento, $cliente_id, $precio, $estado, $tipo_servicio)
    {
        try {
            $query = "INSERT INTO productos (nombre_producto, descripcion, fecha_evento, cliente_id, precio, estado, tipo_servicio) 
                      VALUES (:nombre_producto, :descripcion, :fecha_evento, :cliente_id, :precio, :estado, :tipo_servicio)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre_producto', $nombre_producto);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':fecha_evento', $fecha_evento);
            $stmt->bindParam(':cliente_id', $cliente_id);
            $stmt->bindParam(':precio', $precio);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':tipo_servicio', $tipo_servicio);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al crear el producto: " . $e->getMessage();
            return false;
        }
    }

    // 🔑 Obtener un producto por su ID
    public function getById($id_producto)
    {
        try {
            $query = "SELECT * FROM productos WHERE id_producto = :id_producto";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_producto', $id_producto);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚡ Error al obtener el producto: " . $e->getMessage();
        }
    }

    // ✏️ Actualizar los datos del producto
    public function update($id_producto, $nombre_producto, $descripcion, $fecha_evento, $cliente_id, $precio, $estado, $tipo_servicio)
    {
        try {
            $stmt = $this->db->prepare(
                "UPDATE productos 
                 SET nombre_producto = ?, descripcion = ?, fecha_evento = ?, cliente_id = ?, precio = ?, estado = ?, tipo_servicio = ?
                 WHERE id_producto = ?"
            );
            return $stmt->execute([
                $nombre_producto,
                $descripcion,
                $fecha_evento,
                $cliente_id,
                $precio,
                $estado,
                $tipo_servicio,
                $id_producto
            ]);
        } catch (PDOException $e) {
            echo "🛑 Error al actualizar el producto: " . $e->getMessage();
            return false;
        }
    }

    // 🗑️ Eliminar un producto
    public function delete($id_producto)
    {
        try {
            $query = "DELETE FROM productos WHERE id_producto = :id_producto";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_producto', $id_producto);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al eliminar el producto: " . $e->getMessage();
            return false;
        }
    }

    // 🔗 Obtener las citas asociadas a un producto
    public function getCitasPorProducto($id_producto)
    {
        try {
            $query = "
                SELECT * FROM citas 
                WHERE id_producto = :id_producto
            ";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_producto', $id_producto);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚠️ Error al obtener citas del producto: " . $e->getMessage();
            return [];
        }
    }

    // 🔗 Obtener el cliente asociado a un producto
    public function getClientePorProducto($id_producto)
    {
        try {
            $query = "
                SELECT c.* FROM clientes c
                JOIN productos p ON c.id_cliente = p.cliente_id
                WHERE p.id_producto = :id_producto
            ";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_producto', $id_producto);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚠️ Error al obtener cliente asociado al producto: " . $e->getMessage();
            return [];
        }
    }

    // 💸 Obtener pagos y pendiente de un producto
    public function getPagosYpendiente($id_producto)
    {
        try {
            $sql = "SELECT 
                        p.precio,
                        IFNULL(SUM(pg.cantidad), 0) AS total_pagado,
                        (p.precio - IFNULL(SUM(pg.cantidad), 0)) AS pendiente
                    FROM productos p
                    LEFT JOIN pagos_productos pg ON p.id_producto = pg.id_producto
                    WHERE p.id_producto = :id_producto
                    GROUP BY p.id_producto";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_producto', $id_producto);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚡ Error al obtener pagos: " . $e->getMessage();
            return [
                'precio' => 0,
                'total_pagado' => 0,
                'pendiente' => 0
            ];
        }
    }

    // Historial de pagos de un producto (incluye metodo_pago)
    public function getHistorialPagos($id_producto)
    {
        try {
            $sql = "SELECT id_pago, cantidad, fecha_pago, metodo_pago FROM pagos_productos WHERE id_producto = :id_producto ORDER BY fecha_pago DESC, id_pago DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_producto', $id_producto);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // ✅ Obtener todos los productos de un cliente específico
    public function selectAllByCliente($id_cliente)
    {
        try {
            $query = "SELECT * FROM productos WHERE cliente_id = :id_cliente";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_cliente', $id_cliente);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // 📸 Agregar imagen a un producto
    public function agregarImagen($id_producto, $rutaRelativa)
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO imagenes_productos (id_producto, url) VALUES (?, ?)");
            return $stmt->execute([$id_producto, $rutaRelativa]);
        } catch (PDOException $e) {
            echo "🚨 Error al guardar la imagen: " . $e->getMessage();
            return false;
        }
    }
}