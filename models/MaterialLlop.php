
<?php
class MaterialLlop
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // 🔍 Obtener todos los materiales (opcionalmente por tipo)
    public function selectAll($tipo = null)
    {
        try {
            if ($tipo) {
                $stmt = $this->db->prepare("SELECT * FROM materiales_llop WHERE tipo = :tipo ORDER BY nombre ASC");
                $stmt->bindParam(':tipo', $tipo);
                $stmt->execute();
            } else {
                $stmt = $this->db->query("SELECT * FROM materiales_llop ORDER BY nombre ASC");
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "😓 Error al obtener materiales: " . $e->getMessage();
            return [];
        }
    }

    // ➕ Añadir un nuevo material
    public function create($nombre, $tipo, $color, $disponible, $notas)
    {
        try {
            $query = "INSERT INTO materiales_llop (nombre, tipo, color, disponible, notas) 
                      VALUES (:nombre, :tipo, :color, :disponible, :notas)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':tipo', $tipo);
            $stmt->bindParam(':color', $color);
            $stmt->bindParam(':disponible', $disponible, PDO::PARAM_INT);
            $stmt->bindParam(':notas', $notas);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al crear el material: " . $e->getMessage();
            return false;
        }
    }

    // 🔑 Obtener un material por su ID
    public function getById($id_material)
    {
        try {
            $query = "SELECT * FROM materiales_llop WHERE id_material = :id_material";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_material', $id_material);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "⚡ Error al obtener el material: " . $e->getMessage();
            return null;
        }
    }

    // ✏️ Actualizar los datos del material
    public function update($id_material, $nombre, $tipo, $color, $disponible, $notas)
    {
        try {
            $stmt = $this->db->prepare(
                "UPDATE materiales_llop 
                 SET nombre = ?, tipo = ?, color = ?, disponible = ?, notas = ?
                 WHERE id_material = ?"
            );
            return $stmt->execute([
                $nombre,
                $tipo,
                $color,
                $disponible,
                $notas,
                $id_material
            ]);
        } catch (PDOException $e) {
            echo "🛑 Error al actualizar el material: " . $e->getMessage();
            return false;
        }
    }

    // 🗑️ Eliminar un material
    public function delete($id_material)
    {
        try {
            $query = "DELETE FROM materiales_llop WHERE id_material = :id_material";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id_material', $id_material);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "🚨 Error al eliminar el material: " . $e->getMessage();
            return false;
        }
    }

    // 🔍 Obtener todos los tipos distintos de materiales (para filtros)
    public function getTipos()
    {
        try {
            $stmt = $this->db->query("SELECT DISTINCT tipo FROM materiales_llop ORDER BY tipo ASC");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
}