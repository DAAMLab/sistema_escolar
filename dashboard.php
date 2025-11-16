<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include_once "conexion.php";

// Reporte general
$sql = "SELECT COUNT(*) as total,
               SUM(CASE WHEN calificacion >= 6 THEN 1 ELSE 0 END) as aprobados,
               SUM(CASE WHEN calificacion > 8 THEN 1 ELSE 0 END) as altas
        FROM calificaciones";
$result = $conn->query($sql);
$total = 0; $aprobados = 0; $calificaciones_altas = 0;
if ($result && $row = $result->fetch_assoc()) {
    $total = (int)$row['total'];
    $aprobados = (int)$row['aprobados'];
    $calificaciones_altas = (int)$row['altas'];
}
$porcentaje_aprobados = $total > 0 ? round(($aprobados / $total) * 100, 2) : 0;
$porcentaje_altas = $total > 0 ? round(($calificaciones_altas / $total) * 100, 2) : 0;

// Reporte maestros
$sqlMaestros = "
    SELECT m.id_maestro, m.nombre, m.apellido,
       COUNT(c.id_calificacion) AS total_calificaciones,
       SUM(CASE WHEN c.calificacion >= 6 THEN 1 ELSE 0 END) AS aprobados,
       AVG(c.calificacion) AS promedio
    FROM maestros m
    LEFT JOIN materias mat ON m.id_maestro = mat.id_maestro
    LEFT JOIN calificaciones c ON mat.id_materia = c.id_materia
    GROUP BY m.id_maestro
    HAVING COUNT(c.id_calificacion) > 0
    ORDER BY (SUM(CASE WHEN c.calificacion >= 6 THEN 1 ELSE 0 END) / COUNT(c.id_calificacion)) DESC
    LIMIT 5
";
$resultMaestros = $conn->query($sqlMaestros);

$maestros = [];
$porcentajesAprobados = [];
$promedios = [];
$nombresMaestros = [];
if ($resultMaestros) {
    while ($row = $resultMaestros->fetch_assoc()) {
        $nombreCompleto = $row['nombre'] . ' ' . $row['apellido'];
        $nombresMaestros[] = $nombreCompleto;
        $porcentaje = round(($row['aprobados'] / $row['total_calificaciones']) * 100, 2);
        $maestros[] = $row;
        $porcentajesAprobados[] = $porcentaje;
        $promedios[] = round($row['promedio'], 2);
    }
}

// Gráfico de pastel: distribución de calificaciones
$sqlPie = "SELECT calificacion, COUNT(*) AS cantidad FROM calificaciones GROUP BY calificacion ORDER BY calificacion DESC";
$resultPie = $conn->query($sqlPie);
$labelsPie = [];
$dataPie = [];
if ($resultPie) {
    while ($row = $resultPie->fetch_assoc()) {
        $labelsPie[] = $row['calificacion'];
        $dataPie[] = $row['cantidad'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Sistema Escolar - Reportes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .report-card { margin-top: 100px; }
        .navbar-brand { font-weight: bold; }
        .nav-link:hover { color: #0d6efd !important; }
        #chart-container, #chart-container-maestros, #chart-container-pie {
            max-width: 600px;
            margin: 30px auto;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Sistema Escolar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index2.php">Alumnos</a></li>
                <li class="nav-item"><a class="nav-link" href="registro_materia.php">Materias</a></li>
                <li class="nav-item"><a class="nav-link" href="registro_calificacion.php">Calificaciones</a></li>
                <li class="nav-item"><a class="nav-link" href="registro_maestros.php">Maestros</a></li>
            </ul>
            <span class="navbar-text text-white me-3"><?= htmlspecialchars($_SESSION['usuario']) ?></span>
            <a href="logout.php" class="btn btn-outline-light">Cerrar sesión</a>
        </div>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container report-card">
    <div class="row">
        <!-- Reporte general -->
        <div class="col-md-6">
            <div class="card shadow text-center mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Reporte de Calificaciones</h4>
                    <p class="card-text fs-5">Total de calificaciones registradas: <strong><?= $total ?></strong></p>
                    <p class="card-text fs-5 text-success">Aprobados (≥ 6): <strong><?= $porcentaje_aprobados ?>%</strong></p>
                    <p class="card-text fs-5 text-primary">Calificaciones > 8: <strong><?= $porcentaje_altas ?>%</strong></p>
                    <div id="chart-container">
                        <canvas id="reportChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reporte maestros -->
        <div class="col-md-6">
            <div class="card shadow text-center mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Top 5 Maestros por % Aprobados</h4>
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Maestro</th>
                                <th>Total</th>
                                <th>% Aprobados</th>
                                <th>Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($maestros as $m): ?>
                                <tr>
                                    <td><?= htmlspecialchars($m['nombre'] . ' ' . $m['apellido']) ?></td>
                                    <td><?= $m['total_calificaciones'] ?></td>
                                    <td><?= round(($m['aprobados'] / $m['total_calificaciones']) * 100, 2) ?>%</td>
                                    <td><?= round($m['promedio'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div id="chart-container-maestros">
                        <canvas id="maestrosChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de pastel -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow text-center mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Distribución de Calificaciones (Gráfico de pastel)</h4>
                    <div id="chart-container-pie">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxReport = document.getElementById('reportChart').getContext('2d');
new Chart(ctxReport, {
    type: 'bar',
    data: {
        labels: ['Aprobados (≥ 6)', 'Calificaciones > 8'],
        datasets: [{
            label: 'Porcentaje',
            data: [<?= $porcentaje_aprobados ?>, <?= $porcentaje_altas ?>],
            backgroundColor: ['rgba(40, 167, 69, 0.7)', 'rgba(13, 110, 253, 0.7)'],
            borderColor: ['rgba(40, 167, 69, 1)', 'rgba(13, 110, 253, 1)'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' }, title: {display:true, text:'Porcentaje (%)'} }
        },
        plugins: { legend: { display: false } }
    }
});

const ctxMaestros = document.getElementById('maestrosChart').getContext('2d');
new Chart(ctxMaestros, {
    type: 'bar',
    data: {
        labels: <?= json_encode($nombresMaestros) ?>,
        datasets: [
            {
                label: '% Aprobados',
                data: <?= json_encode($porcentajesAprobados) ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            },
            {
                label: 'Promedio',
                data: <?= json_encode($promedios) ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, max: 100 }
        },
        plugins: { legend: { position: 'top' } }
    }
});

const ctxPie = document.getElementById('pieChart').getContext('2d');
new Chart(ctxPie, {
    type: 'pie',
    data: {
        labels: <?= json_encode($labelsPie) ?>,
        datasets: [{
            data: <?= json_encode($dataPie) ?>,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1','#fd7e14','#20c997','#0dcaf0','#6c757d'],
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

</body>
</html>
