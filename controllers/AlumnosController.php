<?php
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../config/auth.php';
require_once '../config/database.php';
require_once '../models/Alumno.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$AlumnoModel = new AlumnoModel($db);

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5); // Solo los 5 más recientes
// --- Endpoint AJAX para turnos comprados en un mes concreto ---
if (
    isset($_GET['action']) && $_GET['action'] == 'turnos_comprados'
    && isset($_GET['alumno_id']) && isset($_GET['mes'])
) {
    $stmt = $db->prepare("SELECT turno_id FROM matriculas WHERE alumno_id = ? AND DATE_FORMAT(mes, '%Y-%m') = ?");
    $stmt->execute([$_GET['alumno_id'], $_GET['mes']]);
    $turnos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    header('Content-Type: application/json');
    echo json_encode($turnos);
    exit;
}

// Protección: si llega un POST sin 'accion', devuelve error y no la página entera
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['accion']) || $_POST['accion'] == '')) {
    http_response_code(400);
    echo json_encode(['error' => 'Acción no especificada']);
    exit;
}

// ➕ CREAR ALUMNO
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    if ($AlumnoModel->crear($_POST)) {
        // Si es AJAX, responde solo "ok"
        if (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            if (ob_get_length()) ob_end_clean();
            echo "ok";
            exit();
        }
        header('Location: ../controllers/AlumnosController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al crear el alumno.";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($AlumnoModel->eliminar($id)) {
        header('Location: ../controllers/AlumnosController.php?action=list');
        exit();
    } else {
        echo '<div class="alert alert-danger">No se pudo eliminar el alumno.</div>';
        exit();
    }
}

// Eliminar matrícula (clases compradas)
if (isset($_GET['action']) && $_GET['action'] == 'eliminar_matricula' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("DELETE FROM matriculas WHERE id = ?");
    $ok = $stmt->execute([$id]);
    if ($ok) {
        if (ob_get_length()) ob_end_clean();
        echo "ok";
    } else {
        echo "error";
    }
    exit;
}

// Guardar edición de clases compradas (solo clases_compradas y pagado)
// Cambiado: acepta 'id' o 'id_clase' para máxima compatibilidad
if (isset($_POST['accion']) && $_POST['accion'] == 'editar_clases_compradas') {
    $id = $_POST['id'] ?? $_POST['id_clase'] ?? null;
    $clases_compradas = $_POST['clases_compradas'];
    $pagado = $_POST['pagado'];

    if (!$id) {
        echo '<div class="alert alert-danger">Falta el ID de la matrícula.</div>';
        exit;
    }

    $stmt = $db->prepare("UPDATE matriculas SET clases_compradas=?, pagado=? WHERE id=?");
    $ok = $stmt->execute([$clases_compradas, $pagado, $id]);
    if ($ok) {
        if (ob_get_length()) ob_end_clean();
        echo "ok";
    } else {
        echo '<div class="alert alert-danger">No se pudo guardar la matrícula.</div>';
    }
    exit;
}

// Mostrar formulario editar clases compradas (modal)
if (isset($_GET['action']) && $_GET['action'] == 'editar_clases_compradas' && isset($_GET['id'])) {
    $matricula = $AlumnoModel->getMatriculaById($_GET['id']);
    // Obtener datos del turno si existe turno_id
    $turno = null;
    if (!empty($matricula['turno_id'])) {
        $turno = $AlumnoModel->getTurnoById($matricula['turno_id']);
    }
    include '../views/alumnos/_form_clases_compradas.php';
    exit;
}

// 🔄 ACTUALIZAR ALUMNO (¡Este bloque debe ir antes del de mostrar formulario!)
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    // Cambiado para usar id_alumno
    $id = $_POST['id_alumno'];
    $nombre_completo = $_POST['nombre_completo'];
    $dni = $_POST['dni'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $notas = $_POST['notas'];
    $activo = isset($_POST['activo']) ? $_POST['activo'] : 0;

    if ($AlumnoModel->editar($id, $nombre_completo, $dni, $telefono, $correo, $direccion, $notas, $activo)) {
        // Si es AJAX, responde solo "ok"
        if (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            if (ob_get_length()) ob_end_clean();
            echo "ok";
            exit();
        }
        header('Location: ../controllers/AlumnosController.php?action=list');
        exit();
    } else {
        echo "⚠️ Error al actualizar el alumno.";
    }
}

// ✏️ EDITAR ALUMNO (Mostrar formulario de edición en modal AJAX)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $alumno = $AlumnoModel->getById($id);

    // Si es petición AJAX para modal, solo el formulario
    if (isset($_GET['modal'])) {
        include '../views/alumnos/_form_editar.php';
        exit;
    }

    // Si no, vista completa
    include '../views/layouts/header.php';
    include '../views/alumnos/editar.php';
    include '../views/layouts/footer.php';
}


// Nueva matrícula (formulario)
if (isset($_GET['action']) && $_GET['action'] == 'nueva_matricula' && isset($_GET['id'])) {
    $alumno = $AlumnoModel->getById($_GET['id']);
    $turnos = $AlumnoModel->getTurnos();
    // Usa el mes recibido por GET, si existe, si no el mes actual
    $mes_actual = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
    $stmt = $db->prepare("SELECT turno_id FROM matriculas WHERE alumno_id = ? AND DATE_FORMAT(mes, '%Y-%m') = ?");
    $stmt->execute([$alumno['id'], $mes_actual]);
    $turnos_comprados = $stmt->fetchAll(PDO::FETCH_COLUMN);
    // Pasa $mes_actual a la vista para que el input tenga el valor correcto
    $mes = $mes_actual;
    include '../views/alumnos/_form_inscribir.php';
    exit();
}

// Nueva matrícula (formulario edición)
if (isset($_GET['action']) && $_GET['action'] == 'editar_matricula' && isset($_GET['id'])) {
    $matricula = $AlumnoModel->getMatriculaById($_GET['id']);
    $alumno = $AlumnoModel->getById($matricula['alumno_id']);
    $turnos = $AlumnoModel->getTurnos();
    // Turnos comprados para el mes de la matrícula
    $mes_matricula = substr($matricula['mes'], 0, 7);
    $stmt = $db->prepare("SELECT turno_id FROM matriculas WHERE alumno_id = ? AND DATE_FORMAT(mes, '%Y-%m') = ?");
    $stmt->execute([$alumno['id'], $mes_matricula]);
    $turnos_comprados = $stmt->fetchAll(PDO::FETCH_COLUMN);
    include '../views/alumnos/_form_inscribir.php';
    exit();
}

// Guardar matrícula (POST) - ADAPTADO PARA VARIOS TURNOS
if (isset($_POST['accion']) && $_POST['accion'] == 'guardar_matricula') {
    $alumno_id = $_POST['alumno_id'];
    $mes = $_POST['mes'];
    $clases_compradas = $_POST['clases_compradas'];
    $pagado = $_POST['pagado'];
    $turnos = isset($_POST['turno_id']) ? $_POST['turno_id'] : [];

    if (empty($turnos)) {
        echo '<div class="alert alert-danger">Debes seleccionar al menos un turno.</div>';
        exit;
    }

    foreach ($turnos as $turno_id) {
        // Comprobar si ya existe matrícula para ese alumno, turno y mes
        $existe = $db->prepare("SELECT COUNT(*) FROM matriculas WHERE alumno_id=? AND turno_id=? AND DATE_FORMAT(mes, '%Y-%m')=?");
        $existe->execute([
            $alumno_id,
            $turno_id,
            substr($mes, 0, 7)
        ]);
        if ($existe->fetchColumn() > 0) {
            echo '<div class="alert alert-danger">Ya está inscrito en ese turno para ese mes. No se puede inscribir dos veces.</div>';
            exit;
        }
        $AlumnoModel->guardarMatricula([
            'alumno_id' => $alumno_id,
            'turno_id' => $turno_id,
            'mes' => $mes,
            'clases_compradas' => $clases_compradas,
            'pagado' => $pagado
        ]);
    }
    if (ob_get_length()) ob_end_clean();
    echo 'ok';
    exit;
}

// Borrar asistencia desde el check
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'borrar_asistencia') {
    $matricula_id = $_POST['matricula_id'];
    $clase_id = $_POST['clase_id'];
    // Borra la asistencia
    $stmt = $db->prepare("DELETE FROM asistencias WHERE matricula_id = ? AND clase_disponible_id = ?");
    $stmt->execute([$matricula_id, $clase_id]);
    // Resta 1 a clases_usadas
    $stmt = $db->prepare("UPDATE matriculas SET clases_usadas = clases_usadas - 1 WHERE id = ?");
    $stmt->execute([$matricula_id]);
    if (ob_get_length()) ob_end_clean();
    echo 'ok';
    exit;
}

// Listado de alumnos (por defecto o desde menú)
if (!isset($_GET['action']) || $_GET['action'] == 'list') {
    $alumnos = $AlumnoModel->buscar('');
    include '../views/layouts/header.php';
    include '../views/alumnos/index.php';
    include '../views/layouts/footer.php';
    exit();
}

// Buscar alumnos
if (isset($_GET['action']) && $_GET['action'] == 'buscar') {
    $busqueda = $_GET['q'] ?? '';
    $alumnos = $AlumnoModel->buscar($busqueda);
    include '../views/layouts/header.php';
    include '../views/alumnos/index.php';
    include '../views/layouts/footer.php';
    exit();
}

// Ficha de alumno
if (isset($_GET['action']) && $_GET['action'] == 'ficha' && isset($_GET['id'])) {
    $alumno = $AlumnoModel->getById($_GET['id']);
    $matriculas = $AlumnoModel->getMatriculas($_GET['id']);
    $asistencias = $AlumnoModel->getAsistencias($_GET['id']);
    include '../views/layouts/header.php';
    include '../views/alumnos/detalles.php';
    include '../views/layouts/footer.php';
    exit();
}

// Mostrar formulario crear alumno (modal)
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    if (isset($_GET['modal'])) {
        include '../views/alumnos/_form_crear.php';
        exit;
    }
    include '../views/layouts/header.php';
    include '../views/alumnos/crear.php';
    include '../views/layouts/footer.php';
}

// Mostrar formulario matrícula (AJAX)
if (isset($_GET['action']) && $_GET['action'] == 'matricula_form' && isset($_GET['alumno_id']) && isset($_GET['mes'])) {
    $alumno_id = $_GET['alumno_id'];
    $mes = $_GET['mes'];
    // Filtra SOLO por el mes recibido
    $stmt = $db->prepare("SELECT * FROM matriculas WHERE alumno_id = ? AND mes = ?");
    $stmt->execute([$alumno_id, $mes]);
    $matriculas_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // ...carga los turnos disponibles y otras variables necesarias...
    // Pasa $matriculas_mes y $mes a la vista
    include '../views/alumnos/_form_matricula.php';
    exit;
}

