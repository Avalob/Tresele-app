
<?php
class AgendaModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    // Obtener turnos activos para una fecha
    public function getTurnosActivos($fecha) {
        $sql = "SELECT t.*, c.id as clase_id, c.capacidad_max
                FROM turnos t
                LEFT JOIN clases_disponibles c ON c.turno_id = t.id AND c.fecha = ?
                ORDER BY t.dia, t.franja";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Alumnos matriculados en ese turno y mes (para calendario)
    public function getAlumnosTurno($turno_id, $mes) {
        // $mes debe venir como 'YYYY-MM'
        $sql = "SELECT a.id AS alumno_id, a.nombre_completo, a.dni, a.telefono, m.id as matricula_id, m.clases_compradas, m.clases_usadas
                FROM matriculas m
                JOIN alumnos a ON m.alumno_id = a.id
                WHERE m.turno_id = ? AND DATE_FORMAT(m.mes, '%Y-%m') = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$turno_id, $mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // NUEVO: Alumnos con recuperación para ese turno y fecha
    public function getAlumnosRecuperacion($turno_id, $fecha) {
        $sql = "SELECT a.id AS alumno_id, a.nombre_completo, a.dni, a.telefono, m.id as matricula_id, m.clases_compradas, m.clases_usadas
                FROM recuperaciones r
                JOIN matriculas m ON r.matricula_id = m.id
                JOIN alumnos a ON m.alumno_id = a.id
                WHERE r.turno_id = ? AND r.fecha = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$turno_id, $fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Asistencias ya marcadas para esa clase (para calendario)
    public function getAsistencias($clase_id) {
        $sql = "SELECT * FROM asistencias WHERE clase_disponible_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clase_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Número de asistencias para ese turno y fecha (para calendario)
    public function getNumAsistencias($clase_id) {
        $sql = "SELECT COUNT(*) FROM asistencias WHERE clase_disponible_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clase_id]);
        return $stmt->fetchColumn();
    }

    // Obtener clase concreta por fecha y turno (para clase específica)
    public function getClasePorFechaTurno($fecha, $turno_id) {
        $sql = "SELECT * FROM clases_disponibles WHERE fecha = ? AND turno_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha, $turno_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Alumnos programados para ese turno y mes (para clase específica)
    public function getAlumnosProgramados($turno_id, $mes) {
        $sql = "SELECT a.id AS alumno_id, a.nombre_completo, a.dni, a.telefono, m.id as matricula_id, m.clases_compradas, m.clases_usadas
                FROM matriculas m
                JOIN alumnos a ON m.alumno_id = a.id
                WHERE m.turno_id = ? AND DATE_FORMAT(m.mes, '%Y-%m') = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$turno_id, $mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Asistencias de la clase concreta (para clase específica)
    public function getAsistenciasClase($clase_id) {
        $sql = "SELECT * FROM asistencias WHERE clase_disponible_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clase_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todos los turnos posibles para un día de la semana (sin importar la fecha)
    public function getTurnosPorDia($dia) {
        $sql = "SELECT * FROM turnos WHERE dia = ? ORDER BY franja";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
        
    public function crearClaseDisponible($fecha, $turno_id, $capacidad_max = 20) {
        $sql = "INSERT INTO clases_disponibles (fecha, turno_id, capacidad_max) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha, $turno_id, $capacidad_max]);
    }
}