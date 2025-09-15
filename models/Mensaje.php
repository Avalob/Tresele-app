<?php
class MensajeModel {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }

    // Enviar mensaje
    public function enviar($remitente_id, $destinatario_id, $mensaje) {
        $stmt = $this->db->prepare("INSERT INTO mensajes (remitente_id, destinatario_id, mensaje) VALUES (?, ?, ?)");
        return $stmt->execute([$remitente_id, $destinatario_id, $mensaje]);
    }

    // Contar mensajes no leídos (incluye los enviados a todos)
    public function contarNoLeidos($usuario_id) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM mensajes 
             WHERE (destinatario_id = ? OR destinatario_id = 0) 
               AND leido = 0"
        );
        $stmt->execute([$usuario_id]);
        return $stmt->fetchColumn();
    }

    // Listar mensajes recibidos por usuario (incluye los enviados a todos, menos los que él mismo envió)
    public function recibidos($usuario_id) {
        $stmt = $this->db->prepare(
            "SELECT m.*, u.nombre_usuario AS remitente, u.imagen_usuario
             FROM mensajes m 
             JOIN usuarios u ON m.remitente_id = u.id_usuario 
             WHERE 
                (m.destinatario_id = :usuario_id OR (m.destinatario_id = 0 AND m.remitente_id != :usuario_id))
             ORDER BY m.fecha DESC"
        );
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Listar mensajes enviados por usuario (rectificado para destinatario 'Todas')
    public function enviados($usuario_id) {
        $stmt = $this->db->prepare(
            "SELECT m.*, 
                CASE 
                    WHEN m.destinatario_id = 0 THEN 'Todas' 
                    ELSE u.nombre_usuario 
                END AS destinatario,
                u.imagen_usuario
             FROM mensajes m 
             LEFT JOIN usuarios u ON m.destinatario_id = u.id_usuario 
             WHERE m.remitente_id = ?
             ORDER BY m.fecha DESC"
        );
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Marcar mensaje como leído
    public function marcarLeido($mensaje_id) {
        $stmt = $this->db->prepare("UPDATE mensajes SET leido = 1 WHERE id = ?");
        return $stmt->execute([$mensaje_id]);
    }
}