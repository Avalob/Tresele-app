<?php
class AlumnoModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Buscar alumnos por nombre o DNI
    public function buscar($busqueda)
    {
        try {
            $sql = "SELECT * FROM alumnos WHERE nombre_completo LIKE ? OR dni LIKE ? ORDER BY nombre_completo";
            $stmt = $this->db->prepare($sql);
            $like = "%$busqueda%";
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al buscar alumnos: " . $e->getMessage();
            return [];
        }
    }

    // Obtener alumno por ID
    public function getById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM alumnos WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener el alumno: " . $e->getMessage();
            return null;
        }
    }

    // Crear alumno
    public function crear($data)
    {
        try {
            $sql = "INSERT INTO alumnos (nombre_completo, dni, telefono, correo, direccion, notas, activo)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nombre_completo'],
                $data['dni'],
                $data['telefono'],
                $data['correo'],
                $data['direccion'],
                $data['notas'],
                $data['activo']
            ]);
        } catch (PDOException $e) {
            echo "Error al crear el alumno: " . $e->getMessage();
            return false;
        }
    }

    // Eliminar alumno por ID
    public function eliminar($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM alumnos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            echo "Error al eliminar el alumno: " . $e->getMessage();
            return false;
        }
    }

    // Editar alumno
    public function editar($id, $nombre_completo, $dni, $telefono, $correo, $direccion, $notas, $activo)
    {
        try {
            $sql = "UPDATE alumnos 
                    SET nombre_completo = ?, dni = ?, telefono = ?, correo = ?, direccion = ?, notas = ?, activo = ?
                    WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $nombre_completo,
                $dni,
                $telefono,
                $correo,
                $direccion,
                $notas,
                $activo,
                $id
            ]);
        } catch (PDOException $e) {
            echo "Error al actualizar el alumno: " . $e->getMessage();
            return false;
        }
    }

    // Comprobar si el alumno está activo en un mes concreto
    public function estaActivo($id_alumno, $mes)
    {
        try {
            $stmt = $this->db->prepare("SELECT 1 FROM matriculas WHERE alumno_id = ? AND DATE_FORMAT(mes, '%Y-%m') = ?");
            $stmt->execute([$id_alumno, $mes]);
            return $stmt->fetchColumn() ? true : false;
        } catch (PDOException $e) {
            echo "Error al comprobar si está activo: " . $e->getMessage();
            return false;
        }
    }

    // Obtener todas las matrículas y turnos de un alumno
    public function getMatriculas($id_alumno)
    {
        try {
            $sql = "SELECT m.*, t.dia, t.franja FROM matriculas m
                    JOIN turnos t ON m.turno_id = t.id
                    WHERE m.alumno_id = ? ORDER BY m.mes DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_alumno]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener matrículas: " . $e->getMessage();
            return [];
        }
    }

    // Obtener asistencias y recuperaciones de un alumno
    public function getAsistencias($id_alumno)
    {
        try {
            $sql = "SELECT a.*, c.fecha, t.dia, t.franja
                    FROM asistencias a
                    JOIN clases_disponibles c ON a.clase_disponible_id = c.id
                    JOIN turnos t ON c.turno_id = t.id
                    JOIN matriculas m ON a.matricula_id = m.id
                    WHERE m.alumno_id = ?
                    ORDER BY c.fecha DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_alumno]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener asistencias: " . $e->getMessage();
            return [];
        }
    }

    // Obtener todos los turnos
    public function getTurnos()
    {
        try {
            $stmt = $this->db->query("SELECT * FROM turnos ORDER BY dia, franja");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener turnos: " . $e->getMessage();
            return [];
        }
    }

    // Guardar matrícula (crear o editar)
    public function guardarMatricula($data)
    {
        try {
            // Guarda el mes como 'YYYY-MM-01' para mantener compatibilidad, pero las consultas comparan solo año y mes
            if (preg_match('/^\d{4}-\d{2}$/', $data['mes'])) {
                $data['mes'] .= '-01';
            }
            if (!empty($data['id'])) {
                // Editar matrícula existente
                $sql = "UPDATE matriculas SET turno_id=?, mes=?, clases_compradas=?, pagado=? WHERE id=?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    $data['turno_id'],
                    $data['mes'],
                    $data['clases_compradas'],
                    $data['pagado'],
                    $data['id']
                ]);
            } else {
                // Crear nueva matrícula
                $sql = "INSERT INTO matriculas (alumno_id, turno_id, mes, clases_compradas, pagado) VALUES (?, ?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    $data['alumno_id'],
                    $data['turno_id'],
                    $data['mes'],
                    $data['clases_compradas'],
                    $data['pagado']
                ]);
            }
            return true;
        } catch (PDOException $e) {
            echo "Error al guardar matrícula: " . $e->getMessage();
            return false;
        }
    }

    // Obtener matrícula por ID
    public function getMatriculaById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM matriculas WHERE id=?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener la matrícula: " . $e->getMessage();
            return null;
        }
    }

    // Obtener turno por ID
    public function getTurnoById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM turnos WHERE id=?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener el turno: " . $e->getMessage();
            return null;
        }
    }

    // Obtener matrículas con clases restantes
    public function getMatriculasConClasesRestantes()
    {
        try {
            $sql = "SELECT m.id, a.nombre_completo, a.dni, m.mes
                    FROM matriculas m
                    JOIN alumnos a ON m.alumno_id = a.id
                    WHERE m.clases_compradas > m.clases_usadas";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener matrículas con clases restantes: " . $e->getMessage();
            return [];
        }
    }

    // Obtener los turnos comprados por un alumno en un mes concreto
    public function getTurnosComprados($alumno_id, $mes)
    {
        try {
            // El mes debe estar en formato 'YYYY-MM'
            $stmt = $this->db->prepare("SELECT turno_id FROM matriculas WHERE alumno_id = ? AND DATE_FORMAT(mes, '%Y-%m') = ?");
            $stmt->execute([$alumno_id, $mes]);
            // Devuelve un array de IDs de turno
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            echo "Error al obtener turnos comprados: " . $e->getMessage();
            return [];
        }
    }
}