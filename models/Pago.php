<?php


class Pagos
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function crearPago($id_producto, $cantidad, $fecha_pago, $metodo_pago, $notas = null)
    {
        $sql = "INSERT INTO pagos_productos (id_producto, cantidad, fecha_pago, metodo_pago, notas) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_producto, $cantidad, $fecha_pago, $metodo_pago, $notas]);
    }

    public function editarPago($id_pago, $cantidad, $fecha_pago, $metodo_pago, $notas = null)
    {
        $sql = "UPDATE pagos_productos SET cantidad = ?, fecha_pago = ?, metodo_pago = ?, notas = ? WHERE id_pago = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cantidad, $fecha_pago, $metodo_pago, $notas, $id_pago]);
    }

    public function eliminarPago($id_pago)
    {
        $sql = "DELETE FROM pagos_productos WHERE id_pago = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_pago]);
    }

    public function obtenerPagosPorProducto($id_producto)
    {
        $sql = "SELECT id_pago, cantidad, fecha_pago, metodo_pago FROM pagos_productos WHERE id_producto = ? ORDER BY fecha_pago DESC, id_pago DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_producto]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>