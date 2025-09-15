
<?php

class LlopDatos {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Obtener todos los registros (por si hay más de uno)
    public function getAll() {
        $sql = "SELECT * FROM datos_llop";
        $stmt = $this->db->query($sql);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    // Obtener el primer registro (caso típico: solo hay uno)
    public function getFirst() {
        $sql = "SELECT * FROM datos_llop ORDER BY id ASC LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
    }

    // Obtener por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM datos_llop WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar datos
    public function update($id, $nombre_empresa, $direccion_tiendas, $correo_empresa, $nombre_disenador, $telefono_disenador, $email_disenador, $fecha_inicio, $pagina_web, $redes_sociales, $notas) {
        $sql = "UPDATE datos_llop SET nombre_empresa=?, direccion_tiendas=?, correo_empresa=?, nombre_disenador=?, telefono_disenador=?, email_disenador=?, fecha_inicio=?, pagina_web=?, redes_sociales=?, notas=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $nombre_empresa, $direccion_tiendas, $correo_empresa, $nombre_disenador, $telefono_disenador,
            $email_disenador, $fecha_inicio, $pagina_web, $redes_sociales, $notas, $id
        ]);
    }

    // Crear nuevo registro (opcional)
    public function create($nombre_empresa, $direccion_tiendas, $correo_empresa, $nombre_disenador, $telefono_disenador, $email_disenador, $fecha_inicio, $pagina_web, $redes_sociales, $notas) {
        $sql = "INSERT INTO datos_llop (nombre_empresa, direccion_tiendas, correo_empresa, nombre_disenador, telefono_disenador, email_disenador, fecha_inicio, pagina_web, redes_sociales, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $nombre_empresa, $direccion_tiendas, $correo_empresa, $nombre_disenador, $telefono_disenador,
            $email_disenador, $fecha_inicio, $pagina_web, $redes_sociales, $notas
        ]);
    }
}
?>