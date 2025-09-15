
<?php
require_once '../config/database.php';
require_once '../models/LlopPrendas.php';
require_once __DIR__ . '/../config/auth.php';
$LlopPrendasModel = new LlopPrendas($db);
require_once __DIR__ . '/../models/Mensaje.php';
require_once __DIR__ . '/../models/Cita.php'; // Incluye el modelo Cita
require_once __DIR__ . '/../config/notificaciones.php'; // Incluye el archivo global de notificaciones

$MensajeModel = new MensajeModel($db); // <-- Añade esta línea

$num_mensajes_no_leidos = $MensajeModel->contarNoLeidos($_SESSION['id_usuario']);
$mensajes_recientes = $MensajeModel->recibidos($_SESSION['id_usuario']);
$mensajes_recientes = array_slice($mensajes_recientes, 0, 5);

// Subir imagen (galería)
if (
    isset($_POST['accion']) && $_POST['accion'] === 'upload_image'
    && isset($_FILES['imagen']) && isset($_POST['id_prenda'])
) {
    $id_prenda = $_POST['id_prenda'];
    $carpeta = __DIR__ . '/../assets/img/prendas_llop/';
    if (!file_exists($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen']['name']);
    $rutaDestino = $carpeta . $nombreArchivo;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
        $rutaRelativa = 'assets/img/prendas_llop/' . $nombreArchivo;
        $stmt = $db->prepare("INSERT INTO imagenes_prendas_llop (id_prenda, url) VALUES (?, ?)");
        $stmt->execute([$id_prenda, $rutaRelativa]);
    }
    header('Location: LlopPrendasController.php?action=details&id_prenda=' . $id_prenda);
    exit;
}

// Guardar ficha técnica desde el modal
if (isset($_POST['accion']) && $_POST['accion'] === 'editar_ficha_tecnica' && isset($_POST['id_prenda'])) {
    $id_prenda = $_POST['id_prenda'];
    $ficha_tecnica = $_POST['ficha_tecnica'] ?? '';

    $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

    // Solo actualiza el campo ficha_tecnica
    $stmt = $db->prepare("UPDATE prendas_llop SET ficha_tecnica = ? WHERE id_prenda = ?");
    $ok = $stmt->execute([$ficha_tecnica, $id_prenda]);

    if ($ok) {
        if ($isAjax) {
            echo "ok";
            exit();
        } else {
            header('Location: LlopPrendasController.php?action=details&id_prenda=' . $id_prenda);
            exit();
        }
    } else {
        echo "⚠️ Error al guardar los detalles técnicos.";
        exit();
    }
}
// Eliminar imagen (galería)
if (
    isset($_POST['accion']) && $_POST['accion'] === 'delete_image'
    && isset($_POST['id_imagen']) && isset($_POST['id_prenda'])
) {
    $id_imagen = $_POST['id_imagen'];
    $id_prenda = $_POST['id_prenda'];
    $stmt = $db->prepare("SELECT url FROM imagenes_prendas_llop WHERE id_imagen = ?");
    $stmt->execute([$id_imagen]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($img && isset($img['url'])) {
        $rutaFisica = __DIR__ . '/../' . $img['url'];
        if (file_exists($rutaFisica)) {
            unlink($rutaFisica);
        }
    }
    $stmt = $db->prepare("DELETE FROM imagenes_prendas_llop WHERE id_imagen = ?");
    $stmt->execute([$id_imagen]);
    header('Location: LlopPrendasController.php?action=details&id_prenda=' . $id_prenda);
    exit;
}

// Crear prenda
if (isset($_POST['accion']) && $_POST['accion'] == 'create') {
    $temporada = $_POST['temporada'];
    $nombre_prenda = $_POST['nombre_prenda'];
    $precio = $_POST['precio'];
    $notas = $_POST['notas'];
    $anio_temporada = $_POST['anio_temporada'];
    $ficha_tecnica = isset($_POST['ficha_tecnica']) ? $_POST['ficha_tecnica'] : '';

    $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

    if ($LlopPrendasModel->create($temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada)) {
        if ($isAjax) {
            echo "ok";
            exit();
        } else {
            header('Location: LlopPrendasController.php?action=list');
            exit();
        }
    } else {
        echo "⚠️ Error al crear la prenda.";
    }
}

// Editar prenda (mostrar formulario)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id_prenda'])) {
    $id_prenda = $_GET['id_prenda'];
    $prenda = $LlopPrendasModel->getById($id_prenda);

    $isModal = (isset($_GET['modal']) && $_GET['modal'] == '1') ||
               (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

    if (!$isModal) include '../views/layouts/header.php';
    include '../views/llop/prendas/_form_editar.php';
    if (!$isModal) include '../views/layouts/footer.php';
}

// Actualizar prenda
elseif (isset($_POST['accion']) && $_POST['accion'] == 'edit') {
    $id_prenda = $_POST['id_prenda'];
    $temporada = $_POST['temporada'];
    $nombre_prenda = $_POST['nombre_prenda'];
    $precio = $_POST['precio'];
    $notas = $_POST['notas'];
    $anio_temporada = $_POST['anio_temporada'];
    $ficha_tecnica = isset($_POST['ficha_tecnica']) ? $_POST['ficha_tecnica'] : '';

    $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

    if ($LlopPrendasModel->update($id_prenda, $temporada, $nombre_prenda, $precio, $ficha_tecnica, $notas, $anio_temporada)) {
        if ($isAjax) {
            echo "ok";
            exit();
        } else {
            header('Location: LlopPrendasController.php?action=list');
            exit();
        }
    } else {
        echo "⚠️ Error al actualizar la prenda.";
    }
}

// Eliminar prenda
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id_prenda'])) {
    $id_prenda = $_GET['id_prenda'];
    $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');
    if ($LlopPrendasModel->delete($id_prenda)) {
        if ($isAjax) {
            echo "ok";
            exit();
        } else {
            header('Location: LlopPrendasController.php?action=list');
            exit();
        }
    } else {
        echo "⚠️ Error al eliminar la prenda.";
    }
}

// Listar prendas
elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    $prendas = $LlopPrendasModel->selectAll();
    include '../views/layouts/header.php';
    include '../views/llop/prendas/index.php';
    include '../views/layouts/footer.php';
}

// Mostrar formulario de creación (modal)
elseif (isset($_GET['action']) && $_GET['action'] == 'create' && isset($_GET['modal']) && $_GET['modal'] == '1') {
    $prenda = [
        'nombre_prenda' => '',
        'precio' => '',
        'ficha_tecnica' => '',
        'notas' => '',
        'temporada' => '',
        'anio_temporada' => ''
    ];
    include '../views/llop/prendas/_form_crear.php';
    exit();
}

// Detalles de prenda
elseif (isset($_GET['action']) && $_GET['action'] == 'details' && isset($_GET['id_prenda'])) {
    $id_prenda = $_GET['id_prenda'];
    $prenda = $LlopPrendasModel->getById($id_prenda);

    // Cargar imágenes de la prenda
    $stmt = $db->prepare("SELECT id_imagen, url FROM imagenes_prendas_llop WHERE id_prenda = ?");
    $stmt->execute([$id_prenda]);
    $imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    include '../views/layouts/header.php';
    include '../views/llop/prendas/detalles.php';
    include '../views/layouts/footer.php';
}
?>