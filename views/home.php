<?php 
// Incluyo el header común de la web
include 'layouts/header.php'; 
?>
<?php
require_once __DIR__ . '/../config/database.php';

// Consulta para obtener nombre, estado e ID de Atelier
$pendientes_atelier = [];
try {
    $stmt = $db->query("SELECT id_producto, nombre_producto, estado FROM productos WHERE estado NOT IN ('terminado', 'entregado', 'para_entregar')");
    $pendientes_atelier = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $pendientes_atelier = [];
}

// Consulta para obtener nombre, estado e ID de Llop
$pendientes_llop = [];
try {
    $stmt = $db->query("SELECT pl.id_pedido, pr.nombre_prenda, pl.estado FROM pedido_llop pl INNER JOIN prendas_llop pr ON pl.id_prenda = pr.id_prenda WHERE pl.estado NOT IN ('terminado', 'entregado')");
    $pendientes_llop = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $pendientes_llop = [];
}

// Función para mostrar etiqueta de estado
function estado_badge($estado) {
    $colores = [
        'pendiente'      => 'secondary',
        'patronado'      => 'info',
        'cortado'        => 'warning',
        'para_probar'    => 'primary',
        'para_entregar'  => 'primary',
        'terminado'      => 'success',
        'entregado'      => 'success',
        'cancelado'      => 'danger',
    ];
    $color = isset($colores[$estado]) ? $colores[$estado] : 'dark';
    return '<span class="badge bg-' . $color . '">' . ucfirst($estado) . '</span>';
}

// Función para mostrar el estado como un punto de color
function estado_punto($estado) {
    $estados = [
        'pendiente'      => '#bfc5ce',
        'patronado'      => '#a3bffa',
        'cortado'        => '#5bc0eb',
        'para_probar'    => '#ffe066',
        'para_modificar' => '#ff922b',
        'para_entregar'  => '#51cf66',
        'terminado'      => '#099268',
        'entregado'      => '#099268',
        'cancelado'      => '#fa5252',
    ];
    $color = $estados[strtolower($estado)] ?? '#ccc';
    return '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:' . $color . ';margin-right:8px;vertical-align:middle;"></span>';
}
?>

<main class="app-main dashboard-bg">
    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Tarjeta de bienvenida al panel de estadísticas -->
                <div class="dashboard-card shadow-sm mb-4 text-center">
                    <h2 class="dashboard-hello">Panel de estadísticas</h2>
                    <p class="dashboard-sub">Resumen visual de la actividad reciente</p>
                </div>
                <!-- Cajitas resumen rápidas con datos principales -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <a href="/controllers/AlumnosController.php?action=list" class="card dashboard-stat-card text-bg-primary shadow-sm text-center dashboard-stat-hover" style="text-decoration:none;">
                            <div class="card-body">
                                <div class="fw-bold fs-4" id="stat-alumnos"><?php echo $alumnos_activos; ?></div>
                                <div class="small">Alumnos activos</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="/controllers/ProductosController.php?action=list" class="card dashboard-stat-card text-bg-success shadow-sm text-center dashboard-stat-hover" style="text-decoration:none;">
                            <div class="card-body">
                                <div class="fw-bold fs-4" id="stat-pendientes-atelier"><?php echo $prendas_pendientes_atelier; ?></div>
                                <div class="small">Prendas pendientes Atelier</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="/controllers/LlopPedidosController.php?action=list" class="card dashboard-stat-card text-bg-warning shadow-sm text-center dashboard-stat-hover" style="text-decoration:none;">
                            <div class="card-body">
                                <div class="fw-bold fs-4" id="stat-pendientes-llop"><?php echo $prendas_pendientes_llop; ?></div>
                                <div class="small">Prendas pendientes Llop</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="/controllers/CitasController.php?action=list" class="card dashboard-stat-card text-bg-info shadow-sm text-center dashboard-stat-hover" style="text-decoration:none;">
                            <div class="card-body">
                                <div class="fw-bold fs-4" id="stat-citas"><?php echo $citas_pendientes; ?></div>
                                <div class="small">Citas pendientes</div>
                            </div>
                        </a>
                    </div>
                </div>
                <style>
                .dashboard-stat-card {
                    transition: box-shadow 0.18s, transform 0.18s, background 0.18s;
                    cursor: pointer;
                }
                .dashboard-stat-card:hover, .dashboard-stat-card:focus {
                    box-shadow: 0 4px 16px 0 rgba(44,62,80,0.13);
                    transform: scale(1.04) translateY(-2px);
                    background: #eafaf1 !important;
                    text-decoration: none !important;
                }
                </style>
                <!-- Gráficas principales de estadísticas -->
                <div class="row g-4">
                    <div class="container mt-4">
    <div class="row">
        <!-- Tabla de trabajo pendiente Atelier -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header fw-bold bg-white">Trabajo pendiente por confeccionar (Atelier)</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Prenda</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($pendientes_atelier) > 0): ?>
                            <?php foreach ($pendientes_atelier as $p): ?>
                                <tr class="fila-seleccionable" data-href="https://treseleapp.es/controllers/ProductosController.php?action=details&id_producto=<?php echo $p['id_producto']; ?>">
                                    <td><?php echo htmlspecialchars($p['nombre_producto']); ?></td>
                                    <td><?php echo estado_punto($p['estado']) . htmlspecialchars(ucfirst($p['estado'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td class="text-muted" colspan="2">No hay prendas pendientes.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Tabla de trabajo pendiente Llop -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header fw-bold bg-white">Trabajo pendiente por confeccionar (Llop)</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Prenda</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($pendientes_llop) > 0): ?>
                            <?php foreach ($pendientes_llop as $p): ?>
                                <tr class="fila-seleccionable" data-href="https://treseleapp.es/controllers/LlopPedidosController.php?action=details&id_pedido=<?php echo $p['id_pedido']; ?>">
                                    <td><?php echo htmlspecialchars($p['nombre_prenda']); ?></td>
                                    <td><?php echo estado_punto($p['estado']) . htmlspecialchars(ucfirst($p['estado'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td class="text-muted" colspan="2">No hay prendas pendientes.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
                    <!-- Gráfico: Número de alumnos por mes -->
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white fw-bold">Alumnos por mes</div>
                            <div class="card-body">
                                <div id="chart-alumnos-mes"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Gráfico: Alumnos por clase -->
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white fw-bold">Alumnos por clase</div>
                            <div class="card-body">
                                <div id="chart-alumnos-clase"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Gráfico: Prendas Atelier hechas por mes -->
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white fw-bold">Prendas Atelier hechas por mes</div>
                            <div class="card-body">
                                <div id="chart-prendas-atelier-mes"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Gráfico: Prendas Llop terminadas por mes -->
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white fw-bold">Prendas Llop terminadas por mes</div>
                            <div class="card-body">
                                <div id="chart-prendas-llop-mes"></div>
                            </div>
                        </div>
                    </div>
                </div>
                

                <!-- Fin de la sección de estadísticas -->
            </div>
        </div>
    </div>
</main>
<!-- Incluyo la librería ApexCharts para las gráficas -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js" crossorigin="anonymous"></script>
<script>
// Paso los datos PHP a variables JS para las gráficas
const alumnosMes = <?php echo json_encode($alumnos_mes); ?>;
const alumnosPorClase = <?php echo json_encode($alumnos_por_clase); ?>;
const prendasAtelierMes = <?php echo json_encode($prendas_atelier_mes); ?>;
const prendasLlopTerminadasMes = <?php echo json_encode($prendas_llop_terminadas_mes); ?>;
const trabajoPendienteAtelier = <?php echo json_encode($trabajo_pendiente_atelier); ?>;
const trabajoPendienteLlop = <?php echo json_encode($trabajo_pendiente_llop); ?>;

// 1. Gráfico de alumnos por mes
new ApexCharts(document.querySelector("#chart-alumnos-mes"), {
    chart: { type: 'line', height: 250 },
    series: [{
        name: 'Alumnos',
        data: alumnosMes.map(x => parseInt(x.total))
    }],
    xaxis: { categories: alumnosMes.map(x => x.mes) }
}).render();

// 2. Gráfico de alumnos por clase
new ApexCharts(document.querySelector("#chart-alumnos-clase"), {
    chart: { type: 'bar', height: 350 },
    series: [{
        name: 'Alumnos',
        data: alumnosPorClase.map(x => parseInt(x.total))
    }],
    xaxis: { categories: alumnosPorClase.map(x => x.clase) },
    colors: ['#20c997']
}).render();

// 3. Prendas Atelier hechas por mes
new ApexCharts(document.querySelector("#chart-prendas-atelier-mes"), {
    chart: { type: 'area', height: 250 },
    series: [{
        name: 'Prendas Atelier',
        data: prendasAtelierMes.map(x => parseInt(x.total))
    }],
    xaxis: { categories: prendasAtelierMes.map(x => x.mes) },
    colors: ['#176B87']
}).render();

// 4. Prendas Llop terminadas por mes
new ApexCharts(document.querySelector("#chart-prendas-llop-mes"), {
    chart: { type: 'area', height: 250 },
    series: [{
        name: 'Prendas Llop',
        data: prendasLlopTerminadasMes.map(x => parseInt(x.total))
    }],
    xaxis: { categories: prendasLlopTerminadasMes.map(x => x.mes) },
    colors: ['#ffc107']
}).render();
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hacer clic en la fila para redirigir
    document.querySelectorAll('.fila-seleccionable').forEach(function(row) {
        row.addEventListener('click', function() {
            const href = this.getAttribute('data-href');
            if (href) {
                window.location.href = href;
            }
        });
    });
});
</script>
<?php 
// Incluyo el footer común de la web
include 'layouts/footer.php'; 
?>

