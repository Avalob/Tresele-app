<?php

include '../views/layouts/header.php';

// Marcar todos los mensajes no leídos como leídos al entrar
foreach ($mensajes as $msg) {
    if (!$msg['leido']) {
        $MensajeModel->marcarLeido($msg['id']);
    }
}
?>

<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Tarjeta de título y subtítulo del panel de mensajes -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                            <i class="fas fa-envelope me-2" style="font-size:1.2rem; color:#176B87;"></i>
                            MENSAJES
                            <span class="ms-3 dashboard-sub" style="font-size:1rem; font-weight:400; color:#888; white-space:nowrap;">Internos</span>
                        </h2>
                    </div>
                </div>
                <!-- Formulario para enviar mensaje -->
                <div class="dashboard-card shadow-sm mb-4 p-4" style="font-size:14px;">
                    <form method="POST" action="../controllers/MensajesController.php">
                        <input type="hidden" name="accion" value="enviar">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <select name="destinatario_id" class="form-select" required>
                                    <option value="">Selecciona destinataria</option>
                                    <option value="0">Todas</option>
                                    <?php foreach ($empleados as $emp): ?>
                                        <?php if ($emp['id_usuario'] != $_SESSION['id_usuario']): ?>
                                            <option value="<?= $emp['id_usuario'] ?>">
                                                <?= htmlspecialchars($emp['nombre_usuario']) ?> (<?= htmlspecialchars($emp['rol']) ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="mensaje" class="form-control" placeholder="Escribe tu mensaje..." required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn dashboard-btn-primary w-100">
                                    <i class="bi bi-send"></i> Enviar
                                </button>
                            </div>
                        </div>
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger mt-2"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                    </form>
                </div>
                <!-- Conversación estilo WhatsApp -->
                <div class="dashboard-card shadow-sm p-4 mb-4" style="border-radius: 16px; background: #f8fafc; font-size:14px;">
                    <h5 class="mb-3" style="font-size:15px;"><i class="fas fa-comments me-2"></i>Conversación</h5>
                    
<style>
    .chat-row {
        display: flex;
        margin-bottom: 14px;
        width: 100%;
    }
    .chat-row.recibido {
        justify-content: flex-end;
    }
    .chat-row.enviado {
        justify-content: flex-start;
    }
    .chat-content {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .chat-row.recibido .chat-content {
        align-items: flex-end;
    }
    .chat-bubble {
        display: inline-block;
        background: #f1f0f0;
        border-radius: 14px;
        padding: 10px 14px;
        box-shadow: 0 2px 8px rgba(130,94,228,0.07);
        font-size: 14px !important;
        word-break: break-word;
        position: relative;
        border: 2px solid #e3e3e3;
        transition: background 0.2s, border 0.2s;
    }
    .chat-row.recibido .chat-bubble {
        background: #e0e7ff;
        border: 2px solid #d1d5db;
        text-align: right;
    }
    .chat-row.enviado .chat-bubble {
        background: #e6f7ff;
        border: 2px solid #d1d5db;
        text-align: left;
    }
    /* Mensaje a todas: más oscuro según tipo */
    .chat-row.recibido .chat-bubble.todas {
        background: #176B87 !important;
        border: 2px solid #3b4a5a !important;
        color: #fff !important;
        font-weight: bold;
    }
    .chat-row.enviado .chat-bubble.todas {
        background: #176B87 !important;
        border: 2px solid #3b4a5a !important;
        color: #fff !important;
        font-weight: bold;
    }
    .chat-photo {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 10px;
        border: 2px solid #e3e3e3;
        background: #fff;
        align-self: flex-end;
    }
    .chat-meta {
        font-size: 13px !important;
        color: #888;
        margin-bottom: 2px;
    }
    .chat-meta strong {
        color: #176B87;
    }
</style>
                    <?php
                    // Unimos los mensajes recibidos y enviados en un solo array
                    $todos = [];
                    foreach ($mensajes as $msg) {
                        $msg['tipo'] = 'recibido';
                        $todos[] = $msg;
                    }
                    if (!empty($mensajes_enviados)) {
                        foreach ($mensajes_enviados as $msg) {
                            $msg['tipo'] = 'enviado';
                            $todos[] = $msg;
                        }
                    }
                    // Ordenar por fecha (más reciente arriba)
                    usort($todos, function($a, $b) {
                        return strtotime($b['fecha']) - strtotime($a['fecha']);
                    });

                    // Agrupación y formato de fecha estilo WhatsApp
                    $lastDay = null;
                    ?>
                    <?php if (!empty($todos)): ?>
                        <div>
                            <?php foreach ($todos as $msg): ?>
                                <?php
                                // Foto y nombre
                                $todasClass = '';
                                if ($msg['tipo'] === 'recibido') {
                                    $foto = '/assets/img/user-default.png';
                                    foreach ($empleados as $emp) {
                                        if ($emp['nombre_usuario'] === $msg['remitente'] && !empty($emp['imagen_usuario'])) {
                                            $foto = '/' . $emp['imagen_usuario'];
                                            break;
                                        }
                                    }
                                    $nombre = $msg['remitente'];
                                    $meta = "<strong>" . htmlspecialchars($nombre) . "</strong>";
                                    $rowClass = 'recibido';
                                    if (isset($msg['destinatario_id']) && $msg['destinatario_id'] == 0) {
                                        $todasClass = 'todas';
                                        $meta = "<strong>" . htmlspecialchars($nombre) . "</strong> <span style='font-weight:normal;'>(Todas)</span>";
                                    }
                                } else {
                                    $foto = '/assets/img/user-default.png';
                                    foreach ($empleados as $emp) {
                                        if ($emp['id_usuario'] == $_SESSION['id_usuario'] && !empty($emp['imagen_usuario'])) {
                                            $foto = '/' . $emp['imagen_usuario'];
                                            break;
                                        }
                                    }
                                    if ($msg['destinatario_id'] == 0) {
                                        $nombre = 'Todas';
                                        $meta = "<strong>(Todas)</strong>";
                                        $todasClass = 'todas';
                                    } else {
                                        $nombre = isset($msg['destinatario']) ? $msg['destinatario'] : '';
                                        $meta = "<strong>" . htmlspecialchars($nombre) . "</strong>";
                                    }
                                    $rowClass = 'enviado';
                                }

                                // Fecha y hora estilo WhatsApp
                                $fechaMsg = date('Y-m-d', strtotime($msg['fecha']));
                                $horaMsg = date('H:i', strtotime($msg['fecha']));
                                $hoy = date('Y-m-d');
                                $ayer = date('Y-m-d', strtotime('-1 day'));
                                $mostrarFecha = '';

                                if ($fechaMsg !== $lastDay) {
                                    if ($fechaMsg === $hoy) {
                                        $mostrarFecha = '';
                                    } elseif ($fechaMsg === $ayer) {
                                        $mostrarFecha = '<div style="text-align:center; color:#888; font-size:13px; margin:10px 0;">Ayer</div>';
                                    } else {
                                        $mostrarFecha = '<div style="text-align:center; color:#888; font-size:13px; margin:10px 0;">' . date('d/m/Y', strtotime($msg['fecha'])) . '</div>';
                                    }
                                    $lastDay = $fechaMsg;
                                }
                                ?>
                                <?= $mostrarFecha ?>
                                <div class="chat-row <?= $rowClass ?>">
                                    <?php if ($rowClass === 'enviado'): ?>
                                        <img src="<?= htmlspecialchars($foto) ?>" class="chat-photo" alt="Foto">
                                    <?php endif; ?>
                                    <div class="chat-content">
                                        <div class="chat-meta">
                                            <?= $meta ?>
                                            <span class="ms-2"><?= $horaMsg ?></span>
                                        </div>
                                        <div class="chat-bubble <?= $todasClass ?>"><?= htmlspecialchars($msg['mensaje']) ?></div>
                                    </div>
                                    <?php if ($rowClass === 'recibido'): ?>
                                        <img src="<?= htmlspecialchars($foto) ?>" class="chat-photo" alt="Foto">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="dashboard-card shadow-sm p-4 text-center text-muted" style="border-radius: 16px; background: #f8fafc;">
                            No hay mensajes.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../views/layouts/footer.php';
?>