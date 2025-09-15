
<?php
class Cliente
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // 🔍 Obtener todos los clientes
    public function selectAll()
    {
        try {
            $stmt = $this->db->query("SELECT * FROM clientes");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "😓 Error al obtener clientes: " . $e->getMessage();
            return [];
        }
    }

    // ➕ Añadir un nuevo cliente
    public function create($nombre, $telefono, $correo, $direccion, $notas = null)
    {
        try {
            $query = "INSERT INTO clientes (nombre, telefono, correo, direccion, notas) 
                      VALUES (:nombre, :telefono, :correo, :direccion, :notas)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':direccion', $direccion);
            $stmt->bindParam(':notas', $notas);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al crear el cliente: " . $e->getMessage();
            return false;
        }
    }

    // 🔑 Obtener un cliente por su ID
    public function getById($id_cliente)
    {
        try {
            $query = "SELECT * FROM clientes WHERE id_cliente = :id_cliente";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_cliente', $id_cliente);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚡ Error al obtener el cliente: " . $e->getMessage();
        }
    }

    // ✏️ Actualizar datos del cliente
    public function update($id_cliente, $nombre, $telefono, $correo, $direccion, $notas = null)
    {
        try {
            $stmt = $this->db->prepare(
                "UPDATE clientes 
                 SET nombre = ?, telefono = ?, correo = ?, direccion = ?, notas = ?
                 WHERE id_cliente = ?"
            );
            return $stmt->execute([$nombre, $telefono, $correo, $direccion, $notas, $id_cliente]);
        } catch (PDOException $e) {
            echo "🛑 Error al actualizar el cliente: " . $e->getMessage();
            return false;
        }
    }

    // 🗑️ Eliminar un cliente
    public function delete($id_cliente)
    {
        try {
            $query = "DELETE FROM clientes WHERE id_cliente = :id_cliente";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_cliente', $id_cliente);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al eliminar el cliente: " . $e->getMessage();
            return false;
        }
    }

    // 🔗 Obtener productos asociados a un cliente
    public function getProductosPorCliente($id_cliente)
    {
        try {
            $query = "
                SELECT * FROM productos 
                WHERE cliente_id = :id_cliente
            ";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_cliente', $id_cliente);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚠️ Error al obtener productos del cliente: " . $e->getMessage();
            return [];
        }
    }
}