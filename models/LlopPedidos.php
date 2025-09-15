<?php
class LlopPedidos
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Listar todos los pedidos (con nombre de prenda, imagen, temporada, año)
    public function selectAll()
    {
        $stmt = $this->db->query(
            "SELECT p.*, pr.nombre_prenda, pr.imagen_url, pr.temporada, pr.anio_temporada
             FROM pedido_llop p
             JOIN prendas_llop pr ON p.id_prenda = pr.id_prenda
             ORDER BY p.fecha_entrega ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Listar pedidos de colección
    public function selectColeccion()
    {
        $stmt = $this->db->query(
            "SELECT p.*, pr.nombre_prenda, pr.imagen_url, pr.temporada, pr.anio_temporada
             FROM pedido_llop p
             JOIN prendas_llop pr ON p.id_prenda = pr.id_prenda
             WHERE p.tipo = 'coleccion'
             ORDER BY p.fecha_entrega ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Listar pedidos de reposición
    public function selectReposicion()
    {
        $stmt = $this->db->query(
            "SELECT p.*, pr.nombre_prenda, pr.imagen_url, pr.temporada, pr.anio_temporada
             FROM pedido_llop p
             JOIN prendas_llop pr ON p.id_prenda = pr.id_prenda
             WHERE p.tipo = 'reposicion'
             ORDER BY p.fecha_entrega ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener pedido por ID (con todos los datos de la prenda)
    public function getById($id_pedido)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, pr.nombre_prenda, pr.imagen_url, pr.temporada, pr.anio_temporada
             FROM pedido_llop p
             JOIN prendas_llop pr ON p.id_prenda = pr.id_prenda
             WHERE p.id_pedido = ?"
        );
        $stmt->execute([$id_pedido]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener prenda por ID
    public function getPrendaById($id_prenda)
    {
        $stmt = $this->db->prepare("SELECT * FROM prendas_llop WHERE id_prenda = ?");
        $stmt->execute([$id_prenda]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear pedido (ahora incluye tipo)
    public function create($id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO pedido_llop (id_prenda, precio, estado, pagado, fecha_pedido, fecha_entrega, notas, tipo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo]);
        return $this->db->lastInsertId();
    }

    // Editar pedido (ahora incluye tipo)
    public function update($id_pedido, $id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo)
    {
        $stmt = $this->db->prepare(
            "UPDATE pedido_llop SET id_prenda=?, precio=?, estado=?, pagado=?, fecha_pedido=?, fecha_entrega=?, notas=?, tipo=?
             WHERE id_pedido=?"
        );
        return $stmt->execute([$id_prenda, $precio, $estado, $pagado, $fecha_pedido, $fecha_entrega, $notas, $tipo, $id_pedido]);
    }

    // Eliminar pedido
    public function delete($id_pedido)
    {
        $stmt = $this->db->prepare("DELETE FROM pedido_llop WHERE id_pedido = ?");
        return $stmt->execute([$id_pedido]);
    }

    // Obtener todas las prendas Llop
    public function getAllPrendasLlop()
    {
        $stmt = $this->db->query("SELECT * FROM prendas_llop ORDER BY nombre_prenda ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener el último error de PDO (para depuración)
    public function getLastPdoError()
    {
        $errorInfo = $this->db->errorInfo();
        return isset($errorInfo[2]) ? $errorInfo[2] : '';
    }
}
?>