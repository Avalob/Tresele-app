
<?php
class EmpleadoModel {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }
    public function getAll() {
        $stmt = $this->db->query("SELECT id_usuario, nombre_usuario, correo_usuario, rol, imagen_usuario, ultima_conexion FROM usuarios WHERE rol IN ('admin', 'usuario')");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}