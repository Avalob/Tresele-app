<?php

$ruta_imagen = !empty($_SESSION['ruta_imagen']) ? $_SESSION['ruta_imagen'] : '';
$usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
$controlador_actual = basename($_SERVER['SCRIPT_NAME'], '.php');

// Contadores y mensajes recientes (debes calcularlos en tu controlador)
$num_mensajes_no_leidos = isset($num_mensajes_no_leidos) ? $num_mensajes_no_leidos : 0;
$num_notificaciones = isset($num_notificaciones) ? $num_notificaciones : 0;
$mensajes_recientes = isset($mensajes_recientes) ? $mensajes_recientes : [];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tresele</title>
    <link rel="icon" type="image/x-icon" href="../assets/img/miniatura.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <link rel="stylesheet" href="../assets/css/styles.css" />
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary sidebar-open">
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="../controllers/HomeController.php">
                    <img src="../assets/img/logo-sin-fondo.png" alt="Logo Tresele" class="brand-image opacity-75" />
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" role="menu">
                        <!-- Sección Atelier -->
                        <li class="nav-header">ATELIER</li>
                        <li class="nav-item">
                            <a href="../views/calendarioAtelier.php"
                                class="nav-link <?php echo (basename($_SERVER['SCRIPT_NAME']) == 'calendarioAtelier.php') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-calendar-week"></i>
                                <p>Calendario Atelier</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../controllers/CitasController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'CitasController') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-calendar-check"></i>
                                <p>Citas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../controllers/ClientesController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'ClientesController') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Clientes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../controllers/ProductosController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'ProductosController') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-tshirt"></i>
                                <p>Prendas</p>
                            </a>
                        </li>
                        <!-- Sección Diseñadores -->
                        <li class="nav-header">DISEÑADORES</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link mi-treeview-toggle">
                                <i class="nav-icon bi bi-person-fill"></i>
                                <p>
                                    Llop Madrid
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../views/calendarioLlop.php"
                                        class="nav-link <?php echo (basename($_SERVER['SCRIPT_NAME']) == 'calendarioLlop.php') ? 'active' : ''; ?>">
                                        <i class="nav-icon bi bi-calendar-week"></i>
                                        <p>Calendario Llop</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../controllers/LlopDatosController.php" class="nav-link <?php echo ($controlador_actual == 'LlopDatosController') ? 'active' : ''; ?>">
                                        <i class="nav-icon bi bi-info-circle"></i>
                                        <p>Datos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../controllers/LlopPedidosController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'LlopPedidosController') ? 'active' : ''; ?>">
                                        <i class="nav-icon fas fa-clipboard-list"></i>
                                        <p>Pedidos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../controllers/LlopPrendasController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'LlopPrendasController') ? 'active' : ''; ?>">
                                        <i class="nav-icon fas fa-tshirt"></i>
                                        <p>Prendas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../controllers/MaterialesLlopController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'MaterialesLlopController') ? 'active' : ''; ?>">
                                        <i class="nav-icon fas fa-boxes-stacked"></i>
                                        <p>Materiales</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Sección Escuela -->
                        <li class="nav-header">ESCUELA</li>
                        <li class="nav-item">
                            <a href="../controllers/AlumnosController.php?action=list" class="nav-link <?php echo ($controlador_actual == 'AlumnosController') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Alumnos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../controllers/AgendaController.php" class="nav-link <?php echo ($controlador_actual == 'AgendaController') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-calendar3"></i>
                                <p>Agenda</p>
                            </a>
                        </li>
                        <!-- QUITADO MENSAJES DE LA SIDEBAR -->
                        <!-- Sección Empleados SOLO para admin -->
                        <?php if ($rol === 'admin'): ?>
                            <li class="nav-header">EMPLEADOS</li>
                            <li class="nav-item">
                                <a href="../controllers/EmpleadosController.php?action=datos" class="nav-link <?php echo ($controlador_actual == 'EmpleadosController') ? 'active' : ''; ?>">
                                    <i class="nav-icon bi bi-person-badge"></i>
                                    <p>Datos</p>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- Header superior -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Icono de mensajes con vista previa -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <i class="fas fa-envelope"></i>
                            <?php if ($num_mensajes_no_leidos > 0): ?>
                                <span class="badge bg-danger navbar-badge" id="msg-count"><?= $num_mensajes_no_leidos ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="dropdown-header">Tienes <?= $num_mensajes_no_leidos ?> mensajes nuevos</li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach ($mensajes_recientes as $msg): ?>
                                <?php
                                    // Si el mensaje no está leído, agregamos la clase 'msg-unread'
                                    $unreadClass = (empty($msg['leido']) || $msg['leido'] == 0) ? 'msg-unread' : '';
                                ?>
                                <li>
                                    <a href="/controllers/MensajesController.php?id=<?= $msg['id'] ?>" class="dropdown-item d-flex align-items-center <?= $unreadClass ?>">
                                        <img src="<?= !empty($msg['imagen_usuario']) ? '/' . $msg['imagen_usuario'] : '/assets/img/user-default.png' ?>"
                                             class="rounded-circle me-2" style="width:32px; height:32px; object-fit:cover; border:1px solid #825ee4;">
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($msg['remitente']) ?></div>
                                            <div class="text-truncate" style="max-width:150px;"><?= htmlspecialchars($msg['mensaje']) ?></div>
                                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($msg['fecha'])) ?></small>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endforeach; ?>
                            <li>
                                <a href="/controllers/MensajesController.php?action=list" class="dropdown-item text-center text-primary">
                                    <i class="fas fa-envelope-open-text me-2"></i> Ver todos los mensajes
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- Icono de notificaciones -->
                    
                    <li class="nav-item dropdown">
    <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
        <i class="fas fa-bell"></i>
        <?php if (!empty($notificaciones)): ?>
            <span class="badge bg-warning navbar-badge" id="notif-count"><?= count($notificaciones) ?></span>
        <?php endif; ?>
    </a>
    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
        <li class="dropdown-header">Tienes <?= count($notificaciones) ?> notificaciones</li>
        <li><hr class="dropdown-divider"></li>
        <?php foreach ($notificaciones as $notif): ?>
            <li>
                <a href="<?= $notif['url'] ?>" class="dropdown-item d-flex align-items-center">
                    <i class="bi bi-calendar-event me-2 text-primary"></i>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($notif['titulo']) ?></div>
                        <div class="text-truncate" style="max-width:150px;">
                            <?= htmlspecialchars($notif['texto']) ?>
                            <span class="badge bg-warning ms-2">
                                <?= $notif['dias_restantes'] == 0 ? '¡Hoy!' : 'Faltan ' . $notif['dias_restantes'] . ' días' ?>
                            </span>
                        </div>
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($notif['fecha'])) ?></small>
                    </div>
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
        <?php endforeach; ?>
        <?php if (empty($notificaciones)): ?>
            <li>
                <span class="dropdown-item text-muted text-center">No tienes notificaciones</span>
            </li>
        <?php endif; ?>
    </ul>
</li>
                    
                    <li class="nav-item me-2 d-none d-md-block">
                        <span class="navbar-text fw-semibold" style="font-size: 14px;">
                            Hola, <?php echo htmlspecialchars($usuario); ?>
                        </span>
                    </li>
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
                            <?php if ($ruta_imagen): ?>
                                <img
                                    src="/<?php echo htmlspecialchars($ruta_imagen); ?>"
                                    class="user-image rounded-circle"
                                    style="width:40px; height:40px; object-fit:cover; display:block; border:2px solid #825ee4; box-shadow:none;"
                                    alt="User Image" />
                            <?php else: ?>
                                <span class="user-image rounded-circle bg-secondary d-inline-block" style="width:40px; height:40px; border:2px solid #825ee4; box-shadow:none;"></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end" style="max-width: 250px; min-width: 200px;border-radius: px !important;">
                            <li class="user-header text-bg-primary d-flex flex-column align-items-center justify-content-center p-0"
                                style="background: radial-gradient(circle,rgb(255, 255, 255) 0%, #825ee4 100%) !important; border-radius: 0px !important; height: 120px; width: 100%; overflow: hidden; position: relative;">
                                <?php if ($ruta_imagen): ?>
                                    <img src="/<?php echo htmlspecialchars($ruta_imagen); ?>"
                                        alt="Foto de <?php echo htmlspecialchars($usuario); ?>"
                                        style="width: 100%; height: 100%; object-fit: cover; border: none; box-shadow: none; margin: 0; border-radius: 0; background: #fff; position: absolute; top: 0; left: 0;">
                                <?php endif; ?>
                                <p class="m-0 px-2 py-1 text-white text-center position-relative" style="font-weight: 500; background: rgba(34,34,34,0.25); border-radius: 8px; z-index: 2; margin-top: 90px;">
                                    <?php echo htmlspecialchars($usuario); ?>
                                </p>
                            </li>
                            <li class="user-footer d-flex justify-content-between px-3 py-2">
                                <a href="../views/detallesUsuario.php" class="btn btn-default btn-flat">Ver perfil</a>
                                <a href="../logout.php" class="btn btn-default btn-flat float-end">Cerrar sesión</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="content-wrapper">
            <!-- Aquí va el contenido de cada página -->
        </div>
      
        <!-- jQuery (si lo necesitas) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="../assets/js/adminlte.js"></script>
        <script src="../assets/js/sidebar-scroll.js"></script>
        <script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.mi-treeview-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const parent = toggle.closest('.nav-item');
            const submenu = parent.querySelector('.nav-treeview');
            const isOpen = parent.classList.contains('mi-menu-open');

            // Cierra otros submenús (opcional, modo acordeón)
            document.querySelectorAll('.nav-item.mi-menu-open').forEach(function (openItem) {
                if (openItem !== parent) {
                    openItem.classList.remove('mi-menu-open');
                    const openSub = openItem.querySelector('.nav-treeview');
                    if (openSub) openSub.style.display = 'none';
                }
            });

            // Alterna el submenú actual
            if (isOpen) {
                parent.classList.remove('mi-menu-open');
                if (submenu) submenu.style.display = 'none';
            } else {
                parent.classList.add('mi-menu-open');
                if (submenu) submenu.style.display = 'block';
            }
        });

        // Oculta el submenú por defecto si no está abierto
        const parent = toggle.closest('.nav-item');
        const submenu = parent.querySelector('.nav-treeview');
        if (submenu && !parent.classList.contains('mi-menu-open')) {
            submenu.style.display = 'none';
        }
    });
});
</script>
        <script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.querySelector('[data-lte-toggle="sidebar"]');
    const sidebar = document.querySelector('.app-sidebar');
    if (!sidebarToggle || !sidebar) return;

    sidebarToggle.addEventListener('click', function (e) {
        e.preventDefault();
        document.body.classList.toggle('sidebar-open');
        document.body.classList.toggle('sidebar-collapse');
    });

    // Solo cerrar sidebar al hacer click fuera en móvil
    document.addEventListener('click', function (e) {
        // Detecta si es móvil (ancho menor a 992px)
        if (window.matchMedia('(max-width: 991.98px)').matches) {
            if (
                document.body.classList.contains('sidebar-open') &&
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)
            ) {
                document.body.classList.remove('sidebar-open');
                document.body.classList.add('sidebar-collapse');
            }
        }
    });
});
</script>
<style>
    /* Mensaje no leído en el dropdown: fondo más oscuro */
    .dropdown-menu .dropdown-item.msg-unread {
        background: #e0d7fa !important;
    }
    .dropdown-menu .dropdown-item.msg-unread .fw-bold {
        color: #825ee4 !important;
    }
</style>

</body>
</html>