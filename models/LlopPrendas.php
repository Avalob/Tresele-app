
<?php
class LlopPrendas
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Obtener todas las prendas
    public function selectAll()
    {
        $stmt = $this->db->query("SELECT * FROM prendas_llop");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una prenda por ID
    public function getById($id_prenda)
    {
        $stmt = $this->db->prepare("SELECT * FROM prendas_llop WHERE id_prenda = ?");
        $stmt->execute([$id_prenda]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear una nueva prenda (sin imagen_url)
    public function create($temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO prendas_llop (temporada, nombre_prenda, precio, ficha_tecnica, notas, anio_temporada)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada]);
    }

    // Actualizar una prenda (sin imagen_url)
    public function update($id_prenda, $temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada)
    {
        $stmt = $this->db->prepare(
            "UPDATE prendas_llop SET temporada=?, nombre_prenda=?, precio=?, ficha_tecnica=?, notas=?, anio_temporada=? WHERE id_prenda=?"
        );
        return $stmt->execute([$temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada, $id_prenda]);
    }

    // Eliminar una prenda
    public function delete($id_prenda)
    {
        $stmt = $this->db->prepare("DELETE FROM prendas_llop WHERE id_prenda = ?");
        return $stmt->execute([$id_prenda]);
    }
}
?>