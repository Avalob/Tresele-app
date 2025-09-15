<?php
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once '../models/Agenda.php';
require_once '../models/Alumno.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$AgendaModel = new AgendaModel($db);
$AlumnoModel = new AlumnoModel($db);
require_once __DIR__ . '/../models/Mensaje.php';
$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

// Para el modal de recuperación: solo alumnos con clases restantes
$todas_matriculas = $AlumnoModel->getMatriculasConClasesRestantes();

// Mostrar todas las clases de ese día de la semana en el mes (sin turno_id)
if (isset($_GET['action']) && $_GET['action'] == 'clase' && isset($_GET['fecha'])) {
    $fecha = $_GET['fecha'];
    $mes = substr($fecha, 0, 7); // Solo año y mes

    // Día de la semana (0=domingo, 1=lunes, ..., 6=sábado)
    $dia_semana_num = date('w', strtotime($fecha));
    $dias = ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
    $dia_semana = $dias[$dia_semana_num];

    // Fechas del mes que caen en ese día de la semana
    $inicio = date('Y-m-01', strtotime($fecha));
    $fin = date('Y-m-t', strtotime($fecha));
    $fechas = [];
    for ($d = strtotime($inicio); $d <= strtotime($fin); $d = strtotime('+1 day', $d)) {
        if (date('w', $d) == $dia_semana_num) {
            $fechas[] = date('Y-m-d', $d);
        }
    }

    // Para cada fecha, obtener todas las clases de ese día (todos los turnos)
    $clases = [];
    foreach ($fechas as $f) {
        foreach ($AgendaModel->getTurnosPorDia($dia_semana) as $turno) {
            $clase = $AgendaModel->getClasePorFechaTurno($f, $turno['id']);
            $alumnos = $AgendaModel->getAlumnosTurno($turno['id'], substr($f, 0, 7));
            $asistencias = $clase ? $AgendaModel->getAsistenciasClase($clase['id']) : [];
            $clases[] = [
                'fecha' => $f,
                'clase' => is_array($clase) ? array_merge($clase, ['franja' => $turno['franja']]) : ['franja' => $turno['franja']],
                'alumnos' => $alumnos,
                'asistencias' => $asistencias
            ];
        }
    }

    include '../views/layouts/header.php';
    include '../views/agenda/clase.php';
    include '../views/layouts/footer.php';
    exit();
}

// Guardar recuperación (solo apunta, no marca asistencia)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar_recuperacion') {
    $matricula_id = $_POST['matricula_id'];
    $fecha = $_POST['fecha'];
    $turno_id = $_POST['turno_id'];

    // Evita duplicados
    $stmt = $db->prepare("SELECT id FROM recuperaciones WHERE matricula_id = ? AND fecha = ? AND turno_id = ?");
    $stmt->execute([$matricula_id, $fecha, $turno_id]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO recuperaciones (matricula_id, fecha, turno_id) VALUES (?, ?, ?)");
        $stmt->execute([$matricula_id, $fecha, $turno_id]);
    }
    echo 'ok';
    exit;
}

// ELIMINAR recuperación de alumno
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar_recuperacion') {
    $matricula_id = $_POST['matricula_id'];
    $turno_id = $_POST['turno_id'];
    $fecha = $_POST['fecha'];
    try {
        $stmt = $db->prepare("DELETE FROM recuperaciones WHERE matricula_id = ? AND turno_id = ? AND fecha = ?");
        $stmt->execute([$matricula_id, $turno_id, $fecha]);
        if ($stmt->rowCount() > 0) {
            echo 'ok';
        } else {
            echo 'error';
        }
    } catch (PDOException $e) {
        echo 'error: ' . $e->getMessage();
    }
    exit;
}

// Pantalla principal de calendario
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$mes = substr($fecha, 0, 7); // Solo año y mes

// Día de la semana en español
$dias = ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
$dia_semana = $dias[date('w', strtotime($fecha))];

// Turnos permitidos según el día
$turnos_permitidos = [];
switch ($dia_semana) {
    case 'lunes':
    case 'martes':
    case 'jueves':
    case 'viernes':
        $turnos_permitidos = ['10:00/12:00', '17:00/19:00', '19:00/21:00'];
        break;
    case 'miércoles':
        $turnos_permitidos = ['10:00/12:00'];
        break;
    case 'sábado':
        $turnos_permitidos = ['10:00/12:00', '12:00/14:00'];
        break;
    default:
        $turnos_permitidos = [];
}

// Mostrar siempre los turnos posibles para ese día, aunque estén vacíos
$turnos = [];
foreach ($AgendaModel->getTurnosPorDia($dia_semana) as $turno) {
    if (in_array($turno['franja'], $turnos_permitidos)) {
        // Buscar si existe clase_disponible para ese turno y fecha
        $clase = $AgendaModel->getClasePorFechaTurno($fecha, $turno['id']);
        $clase_id = $clase ? $clase['id'] : null;
        $capacidad_max = $clase ? $clase['capacidad_max'] : 20; // valor por defecto si no hay clase

        $turno['clase_id'] = $clase_id;
        $turno['capacidad_max'] = $capacidad_max;

        // Alumnos matriculados normalmente
        $alumnos_matriculados = $AgendaModel->getAlumnosTurno($turno['id'], $mes);
        foreach ($alumnos_matriculados as &$mat) {
            $mat['es_recuperacion'] = false;
        }
        unset($mat);

        // Alumnos con recuperación para este turno y fecha
        $alumnos_recuperacion = $AgendaModel->getAlumnosRecuperacion($turno['id'], $fecha);
        foreach ($alumnos_recuperacion as &$recup) {
            $recup['es_recuperacion'] = true;
        }
        unset($recup);

        // Unir ambos arrays (evita duplicados por si acaso)
        $todos_alumnos = $alumnos_matriculados;
        foreach ($alumnos_recuperacion as $recup) {
            $ya_esta = false;
            foreach ($alumnos_matriculados as $mat) {
                if ($mat['matricula_id'] == $recup['matricula_id']) {
                    $ya_esta = true;
                    break;
                }
            }
            if (!$ya_esta) $todos_alumnos[] = $recup;
        }

        $turno['alumnos'] = $todos_alumnos;
        $turno['asistencias'] = $clase_id ? $AgendaModel->getAsistencias($clase_id) : [];
        $turno['num_asistencias'] = count($todos_alumnos);
        $turnos[] = $turno;
    }
}

// Guardar matrícula (varios turnos)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar_matricula') {
    $alumno_id = $_POST['alumno_id'];
    $mes = $_POST['mes']; // Solo año y mes
    $clases_compradas = $_POST['clases_compradas'];
    $pagado = $_POST['pagado'];
    $turnos = $_POST['turno_id']; // array de turnos seleccionados

    // Validar que no existe matrícula para ese alumno, turno y mes
    foreach ($turnos as $turno_id) {
        $stmt = $db->prepare("SELECT id FROM matriculas WHERE alumno_id = ? AND turno_id = ? AND mes = ?");
        $stmt->execute([$alumno_id, $turno_id, $mes]);
        if ($stmt->fetch()) {
            // Ya existe matrícula para ese turno y mes, no permitir duplicado
            continue;
        }
        $AlumnoModel->guardarMatricula([
            'alumno_id' => $alumno_id,
            'turno_id' => $turno_id,
            'mes' => $mes,
            'clases_compradas' => $clases_compradas,
            'pagado' => $pagado
        ]);
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        echo 'ok';
        exit;
    }

    header('Location: AlumnosController.php?action=list');
    exit;
}

// Marcar asistencia (crea clase_disponible si no existe y descuenta clase)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'marcar_asistencia') {
    $matricula_id = $_POST['matricula_id'];
    $fecha = $_POST['fecha'];
    $turno_id = $_POST['turno_id'];

    // Busca la clase_disponible para esa fecha y turno
    $stmt = $db->prepare("SELECT id FROM clases_disponibles WHERE fecha = ? AND turno_id = ?");
    $stmt->execute([$fecha, $turno_id]);
    $clase = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si no existe, la creamos (capacidad_max por defecto: 20)
    if (!$clase) {
        $stmt = $db->prepare("INSERT INTO clases_disponibles (fecha, turno_id, capacidad_max) VALUES (?, ?, ?)");
        $stmt->execute([$fecha, $turno_id, 20]);
        $clase_id = $db->lastInsertId();
    } else {
        $clase_id = $clase['id'];
    }

    // Inserta la asistencia solo si no existe ya
    $stmt = $db->prepare("SELECT id FROM asistencias WHERE matricula_id = ? AND clase_disponible_id = ?");
    $stmt->execute([$matricula_id, $clase_id]);
    if (!$stmt->fetch()) {
        try {
            $stmt = $db->prepare("INSERT INTO asistencias (matricula_id, clase_disponible_id) VALUES (?, ?)");
            $stmt->execute([$matricula_id, $clase_id]);
            // Sumar 1 a clases_usadas
            $stmt = $db->prepare("UPDATE matriculas SET clases_usadas = clases_usadas + 1 WHERE id = ?");
            $stmt->execute([$matricula_id]);
            echo 'ok';
            exit;
        } catch (PDOException $e) {
            echo 'error: ' . $e->getMessage();
            exit;
        }
    } else {
        echo 'ok';
        exit;
    }
    echo 'error: clase no encontrada';
    exit;
}

// BORRAR asistencia al desmarcar el check
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'borrar_asistencia') {
    $matricula_id = $_POST['matricula_id'];
    $turno_id = $_POST['turno_id'];
    $fecha = $_POST['fecha'];
    // Busca la clase disponible para ese turno y fecha
    $stmt = $db->prepare("SELECT id FROM clases_disponibles WHERE turno_id = ? AND fecha = ?");
    $stmt->execute([$turno_id, $fecha]);
    $clase = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($clase) {
        $clase_id = $clase['id'];
        // Borra la asistencia
        $stmt = $db->prepare("DELETE FROM asistencias WHERE matricula_id = ? AND clase_disponible_id = ?");
        $stmt->execute([$matricula_id, $clase_id]);
        // Resta 1 a clases_usadas (solo si era mayor que 0)
        $stmt = $db->prepare("UPDATE matriculas SET clases_usadas = GREATEST(clases_usadas - 1, 0) WHERE id = ?");
        $stmt->execute([$matricula_id]);
        echo 'ok';
    } else {
        echo 'error';
    }
    exit;
}

include '../views/layouts/header.php';
include '../views/agenda/calendario.php';
include '../views/layouts/footer.php';