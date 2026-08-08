<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel General - GomeraRD SRL</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome para Iconos Profesionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Search Bar Stylesheet -->
    <link rel="stylesheet" href="assets/css/search.css">
    <!-- Sidebar Stylesheet -->
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <!-- Chart.js para Gráficos Interactivos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-blue: #1565C0;
            --dark-blue: #0D47A1;
            --accent-green: #2E7D32;
            --accent-orange: #EF6C00;
            --accent-red: #C62828;
            --bg-canvas: #F4F6F9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-canvas);
            color: #2C3E50;
        }

        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #1565C0 0%, #0D47A1 100%);
            color: #FFFFFF;
            padding-top: 20px;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }

        .sidebar .brand {
            padding: 10px 25px;
            font-size: 22px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 20px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 13px 25px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            color: #FFFFFF;
            background-color: rgba(255,255,255,0.15);
            border-left: 4px solid #FFFFFF;
        }

        .sidebar-menu li a i {
            margin-right: 12px;
            width: 20px;
            font-size: 1.1rem;
        }

        .main-content {
            margin-left: 260px;
            padding: 35px 40px;
        }

        .navbar-custom {
            background-color: #FFFFFF;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            padding: 16px 30px;
            margin-bottom: 30px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Hero Welcome Banner */
        .hero-banner {
            background: linear-gradient(135deg, #1565C0 0%, #1976D2 50%, #0D47A1 100%);
            color: #FFFFFF;
            border-radius: 16px;
            padding: 28px 35px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(21, 101, 192, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .hero-actions .btn {
            border-radius: 30px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .hero-actions .btn-light-custom {
            background-color: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
        }

        .hero-actions .btn-light-custom:hover {
            background-color: #FFFFFF;
            color: #1565C0;
            transform: translateY(-2px);
        }

        /* Card Stat Premium Design */
        .card-stat {
            border: none;
            border-radius: 14px;
            background: #FFFFFF;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.07);
        }

        .card-stat .card-body {
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-stat .stat-info h6 {
            color: #7F8C8D;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .card-stat .stat-info h2 {
            font-weight: 800;
            font-size: 1.75rem;
            margin: 0;
            color: #2C3E50;
        }

        .card-stat .stat-icon-wrapper {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .icon-blue { background-color: #E3F2FD; color: #1565C0; }
        .icon-green { background-color: #E8F5E9; color: #2E7D32; }
        .icon-orange { background-color: #FFF3E0; color: #EF6C00; }
        .icon-purple { background-color: #F3E5F5; color: #7B1FA2; }
        .icon-red { background-color: #FFEBEE; color: #C62828; }

        /* Custom Containers & Tables */
        .content-card {
            background-color: #FFFFFF;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            padding: 28px;
            margin-top: 30px;
        }

        .badge-entrada { background-color: #E8F5E9; color: #2E7D32; font-weight: 600; }
        .badge-salida { background-color: #FFEBEE; color: #C62828; font-weight: 600; }
        .badge-ajuste { background-color: #FFF3E0; color: #EF6C00; font-weight: 600; }

        .pulsing-red-dot {
            width: 10px;
            height: 10px;
            background-color: #C62828;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 rgba(198, 40, 40, 0.4);
            animation: pulseRed 1.8s infinite;
        }

        @keyframes pulseRed {
            0% { box-shadow: 0 0 0 0 rgba(198, 40, 40, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(198, 40, 40, 0); }
            100% { box-shadow: 0 0 0 0 rgba(198, 40, 40, 0); }
        }
    </style>
</head>
<body>

<!-- Sidebar Menu -->
<div class="sidebar">
    <div class="brand text-center py-2 px-3">
        <img src="assets/images/logo.svg" alt="GomeraRD Logo" class="img-fluid" style="max-height: 50px; width: auto;">
    </div>
    <ul class="sidebar-menu">
        <li class="active">
            <a href="index.php?controller=Dashboard&action=index" data-tooltip="Panel General">
                <i class="fa-solid fa-chart-pie"></i><span class="menu-text">Panel General</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Productos&action=index" data-tooltip="Inventario">
                <i class="fa-solid fa-boxes-stacked"></i><span class="menu-text">Inventario</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Movimientos&action=entradas" data-tooltip="Entradas">
                <i class="fa-solid fa-arrow-down-long"></i><span class="menu-text">Entradas</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Movimientos&action=salidas" data-tooltip="Salidas">
                <i class="fa-solid fa-arrow-up-long"></i><span class="menu-text">Salidas</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Facturas&action=index" data-tooltip="Facturación">
                <i class="fa-solid fa-file-invoice"></i><span class="menu-text">Facturación</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Reportes&action=index" data-tooltip="Reportes">
                <i class="fa-solid fa-file-invoice-dollar"></i><span class="menu-text">Reportes</span>
            </a>
        </li>
        <li>
            <a href="index.php?controller=Usuarios&action=index" data-tooltip="Usuarios">
                <i class="fa-solid fa-users"></i><span class="menu-text">Usuarios</span>
            </a>
        </li>
        <li class="mt-5">
            <a href="index.php?controller=Auth&action=logout" class="text-danger" data-tooltip="Cerrar Sesión">
                <i class="fa-solid fa-right-from-bracket"></i><span class="menu-text">Cerrar Sesión</span>
            </a>
        </li>
    </ul>
</div>

<!-- Main Content Area -->
<div class="main-content">
    
    <!-- Header Navbar -->
    <div class="navbar-custom">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarToggle" class="me-3" title="Contraer / Expandir Menú">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="header-title">
                <h4 class="mb-0 font-weight-bold" style="color: #1565C0;"><i class="fa-solid fa-gauge-high me-2"></i>Panel General de Control</h4>
                <small class="text-muted">Centro Ejecutivo de Inventarios y Ventas GomeraRD SRL</small>
            </div>
        </div>

        <!-- Buscador Global y de Sección -->
        <div class="search-container mx-3">
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="globalSearchInput" class="form-control" placeholder="Buscar en esta sección o en el sistema..." autocomplete="off">
                <button type="button" id="clearSearchBtn" class="d-none"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div id="searchResultsDropdown"></div>
        </div>

        <div class="user-profile d-flex align-items-center">
            <div class="text-end me-3">
                <h6 class="mb-0 font-weight-bold"><?= $_SESSION['nombre_completo'] ?></h6>
                <small class="text-muted"><?= $_SESSION['rol_nombre'] ?></small>
            </div>
            <div class="avatar bg-primary text-white d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 45px; height: 45px; font-weight: 700; font-size: 1.1rem;">
                <?= strtoupper(substr($_SESSION['username'], 0, 2)) ?>
            </div>
        </div>
    </div>

    <!-- Hero Welcome Banner -->
    <div class="hero-banner d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <span class="badge bg-light text-primary mb-2 font-weight-bold px-3 py-2 rounded-pill">
                <i class="fa-solid fa-calendar-day me-1"></i><?= date('d \d\e F, Y') ?>
            </span>
            <h2 class="font-weight-bold mb-1">¡Bienvenido al Panel General, <?= explode(' ', $_SESSION['nombre_completo'])[0] ?>!</h2>
            <p class="mb-0 text-white-50" style="font-size: 0.95rem;">Resumen en tiempo real de operaciones, movimientos de stock e ingresos comerciales.</p>
        </div>
        <div class="hero-actions d-flex gap-2 mt-3 mt-lg-0">
            <a href="index.php?controller=Facturas&action=index" class="btn btn-light-custom">
                <i class="fa-solid fa-cart-plus me-1"></i>Nueva Factura (POS)
            </a>
            <a href="index.php?controller=Productos&action=index" class="btn btn-light-custom">
                <i class="fa-solid fa-tire me-1"></i>Inventario
            </a>
            <a href="index.php?controller=Movimientos&action=entradas" class="btn btn-light-custom">
                <i class="fa-solid fa-arrow-down-long me-1"></i>Entrada
            </a>
            <a href="index.php?controller=Movimientos&action=salidas" class="btn btn-light-custom">
                <i class="fa-solid fa-arrow-up-long me-1"></i>Salida
            </a>
        </div>
    </div>

    <!-- Executive Stats Cards Grid -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Productos -->
        <div class="col-md-4 col-lg">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Catálogo Activo</h6>
                        <h2><?= number_format($data['totalProductos']) ?></h2>
                    </div>
                    <div class="stat-icon-wrapper icon-blue">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Entradas Mes -->
        <div class="col-md-4 col-lg">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Entradas Mes</h6>
                        <h2 class="text-success">+<?= number_format($data['entradasMes']) ?></h2>
                    </div>
                    <div class="stat-icon-wrapper icon-green">
                        <i class="fa-solid fa-circle-arrow-down"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Salidas Mes -->
        <div class="col-md-4 col-lg">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Salidas Mes</h6>
                        <h2 class="text-danger">-<?= number_format($data['salidasMes']) ?></h2>
                    </div>
                    <div class="stat-icon-wrapper icon-orange">
                        <i class="fa-solid fa-circle-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Facturación Mes -->
        <div class="col-md-6 col-lg">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Facturación Mes</h6>
                        <h2 style="color: #7B1FA2;">RD$ <?= number_format($data['totalFacturadoMes'], 2) ?></h2>
                    </div>
                    <div class="stat-icon-wrapper icon-purple">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 5: Stock Crítico -->
        <div class="col-md-6 col-lg">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>
                            <span class="pulsing-red-dot me-1"></span>Stock Crítico
                        </h6>
                        <h2 class="text-danger"><?= number_format($data['stockCritico']) ?></h2>
                    </div>
                    <div class="stat-icon-wrapper icon-red">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Section -->
    <div class="row g-4 mb-2">
        <!-- Chart 1: Tendencia de Movimientos -->
        <div class="col-lg-8">
            <div class="content-card mt-0 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold mb-0 text-dark">
                        <i class="fa-solid fa-chart-column me-2 text-primary"></i>Tendencia de Entradas vs Salidas
                    </h5>
                    <span class="badge bg-light text-muted">Últimos 6 meses</span>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="chartTendencia"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart 2: Distribución por Categorías -->
        <div class="col-lg-4">
            <div class="content-card mt-0 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold mb-0 text-dark">
                        <i class="fa-solid fa-chart-pie me-2 text-primary"></i>Categorías Top
                    </h5>
                    <span class="badge bg-light text-muted">Stock</span>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="chartCategorias"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Movements Table -->
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="font-weight-bold mb-0 text-dark">
                <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Últimos Movimientos Registrados
            </h5>
            <a href="index.php?controller=Movimientos&action=entradas" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Ver Todos los Movimientos <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Neumático / Artículo</th>
                        <th>Medida</th>
                        <th>Tipo Movimiento</th>
                        <th>Cantidad</th>
                        <th>Operador Asignado</th>
                        <th>Referencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['ultimosMovimientos'])) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No se registran movimientos recientes de inventario.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['ultimosMovimientos'] as $movimiento) : ?>
                            <tr>
                                <td class="small text-muted font-monospace"><?= date('d/m/Y h:i A', strtotime($movimiento['fecha_movimiento'])) ?></td>
                                <td class="font-weight-bold text-dark"><?= $movimiento['producto_nombre'] ?></td>
                                <td><span class="badge bg-secondary font-monospace"><?= $movimiento['medida'] ?></span></td>
                                <td>
                                    <?php if ($movimiento['tipo_movimiento'] == 'entrada') : ?>
                                        <span class="badge badge-entrada py-2 px-3"><i class="fa-solid fa-circle-arrow-down me-1"></i>Entrada</span>
                                    <?php elseif ($movimiento['tipo_movimiento'] == 'salida') : ?>
                                        <span class="badge badge-salida py-2 px-3"><i class="fa-solid fa-circle-arrow-up me-1"></i>Salida</span>
                                    <?php else : ?>
                                        <span class="badge badge-ajuste py-2 px-3"><i class="fa-solid fa-triangle-exclamation me-1"></i>Ajuste</span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-weight-bold fs-6 <?= $movimiento['tipo_movimiento'] == 'entrada' ? 'text-success' : 'text-danger' ?>">
                                    <?= $movimiento['tipo_movimiento'] == 'entrada' ? '+' : '-' ?><?= number_format($movimiento['cantidad']) ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-light text-primary rounded-circle me-2 d-flex align-items-center justify-content-center small font-weight-bold" style="width: 28px; height: 28px;">
                                            <?= strtoupper(substr($movimiento['usuario_nombre'], 0, 1)) ?>
                                        </div>
                                        <span><?= $movimiento['usuario_nombre'] ?></span>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= $movimiento['referencia'] ?: 'N/A' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 1. Gráfico de Tendencia de Movimientos
    const ctxTendencia = document.getElementById('chartTendencia').getContext('2d');
    
    const mesesLabels = <?= json_encode(array_column($data['movimientosMeses'], 'mes')) ?>;
    const entradasData = <?= json_encode(array_map('intval', array_column($data['movimientosMeses'], 'entradas'))) ?>;
    const salidasData = <?= json_encode(array_map('intval', array_column($data['movimientosMeses'], 'salidas'))) ?>;

    new Chart(ctxTendencia, {
        type: 'bar',
        data: {
            labels: mesesLabels.length > 0 ? mesesLabels : ['Jun 2026', 'Jul 2026', 'Ago 2026'],
            datasets: [
                {
                    label: 'Entradas',
                    data: entradasData.length > 0 ? entradasData : [30, 45, 60],
                    backgroundColor: 'rgba(46, 125, 50, 0.85)',
                    borderRadius: 6
                },
                {
                    label: 'Salidas',
                    data: salidasData.length > 0 ? salidasData : [12, 25, 45],
                    backgroundColor: 'rgba(239, 108, 0, 0.85)',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4] } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Gráfico Donut de Categorías Top
    const ctxCategorias = document.getElementById('chartCategorias').getContext('2d');
    const catLabels = <?= json_encode(array_column($data['categoriasData'], 'nombre')) ?>;
    const catCounts = <?= json_encode(array_map('intval', array_column($data['categoriasData'], 'cantidad'))) ?>;

    new Chart(ctxCategorias, {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catCounts,
                backgroundColor: [
                    '#1565C0',
                    '#2E7D32',
                    '#EF6C00',
                    '#7B1FA2',
                    '#00838F'
                ],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } }
            },
            cutout: '70%'
        }
    });
});
</script>
</body>
</html>