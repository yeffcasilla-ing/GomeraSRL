<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes Financieros - GomeraRD SRL</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome para Iconos Profesionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Search Bar Stylesheet -->
    <link rel="stylesheet" href="assets/css/search.css">
    <!-- Sidebar Stylesheet -->
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F5;
            color: #333333;
        }
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #1565C0; /* Azul Principal */
            color: #FFFFFF;
            padding-top: 20px;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 10px 25px;
            font-size: 22px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li a {
            display: block;
            padding: 12px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            color: #FFFFFF;
            background-color: rgba(255,255,255,0.1);
            border-left: 4px solid #FFFFFF;
        }
        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
        }
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }
        .navbar-custom {
            background-color: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 30px;
            margin-bottom: 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-stat {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s;
        }
        .card-stat:hover {
            transform: translateY(-5px);
        }
        .card-stat .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 25px;
        }
        .card-stat .stat-info h6 {
            color: #888888;
            font-size: 14px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card-stat .stat-info h2 {
            font-weight: 700;
            margin: 0;
        }
        .card-stat .stat-icon {
            font-size: 36px;
            opacity: 0.8;
        }
        .bg-card-blue { background-color: #E3F2FD; color: #1565C0; }
        .bg-card-green { background-color: #E8F5E9; color: #2E7D32; }
        .bg-card-orange { background-color: #FFF3E0; color: #F57C00; }
        .bg-card-red { background-color: #FFEBEE; color: #D32F2F; }
        
        .table-custom {
            background-color: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            padding: 30px;
            margin-bottom: 30px;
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
        <li>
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
        <li class="active">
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
                <h4 class="mb-0 font-weight-bold">Valoracion Financiera de Inventario</h4>
                <small class="text-muted">Reportes de Inversion, Ganancia y Retorno Comercial</small>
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

        <div class="action-btn">
            <a href="<?= BASE_URL ?>index.php?controller=Reportes&action=exportar" class="btn btn-primary">
                <i class="fa-solid fa-file-excel me-2"></i>Exportar Catalogo a Excel
            </a>
        </div>
    </div>

    <!-- Stats Cards Row (Financial Audit) -->
    <div class="row g-4 mb-4">
        <!-- Stock Total Físico -->
        <div class="col-md-3">
            <div class="card card-stat bg-card-blue">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Gomas en Almacen</h6>
                        <h2><?= number_format($data['valoracion']['stock_total'] ?? 0) ?> uds</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Inversión Total (Costo) -->
        <div class="col-md-3">
            <div class="card card-stat bg-card-orange">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Costo (Inversion Total)</h6>
                        <h2>RD$ <?= number_format($data['valoracion']['total_inversion'] ?? 0, 2) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Retorno Total Comercial -->
        <div class="col-md-3">
            <div class="card card-stat bg-card-green">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Valor Venta (Retorno)</h6>
                        <h2>RD$ <?= number_format($data['valoracion']['total_retorno'] ?? 0, 2) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fa-solid fa-money-bill-trend-up"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ganancia Estimada Comercial -->
        <div class="col-md-3">
            <div class="card card-stat bg-card-red" style="background-color: #E8F5E9 !important; color: #2E7D32 !important;">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Margen / Ganancia</h6>
                        <h2>RD$ <?= number_format(($data['valoracion']['total_retorno'] ?? 0) - ($data['valoracion']['total_inversion'] ?? 0), 2) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fa-solid fa-chart-line-up"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row: Tables of Audit -->
    <div class="row">
        <!-- Stock & Finances by Brand -->
        <div class="col-lg-5">
            <div class="table-custom">
                <h5 class="font-weight-bold mb-4"><i class="fa-solid fa-tags me-2 text-primary"></i>Resumen por Marca</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Marca</th>
                                <th class="text-center">Uds</th>
                                <th>Inversion</th>
                                <th>Ganancia Estimada</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['reporte_marcas'] as $marca) : ?>
                                <tr>
                                    <td class="font-weight-bold"><?= $marca['marca_nombre'] ?></td>
                                    <td class="text-center font-weight-bold"><?= $marca['total_gomas'] ?></td>
                                    <td class="text-muted small">RD$ <?= number_format($marca['inversion_marca'], 2) ?></td>
                                    <td class="text-success font-weight-bold">RD$ <?= number_format($marca['retorno_marca'] - $marca['inversion_marca'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detailed Valuation Table -->
        <div class="col-lg-7">
            <div class="table-custom">
                <h5 class="font-weight-bold mb-4"><i class="fa-solid fa-magnifying-glass-chart me-2 text-primary"></i>Auditoria Detallada de Neumaticos</h5>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Codigo</th>
                                <th>Neumatico</th>
                                <th>Stock</th>
                                <th>Costo Unit.</th>
                                <th>Venta Unit.</th>
                                <th>Inversion Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['reporte_detallado'] as $det) : ?>
                                <tr>
                                    <td class="font-weight-bold small"><?= $det['codigo'] ?></td>
                                    <td>
                                        <div class="font-weight-bold small"><?= $det['marca_nombre'] ?> <?= $det['modelo_nombre'] ?></div>
                                        <small class="text-muted"><?= $det['medida'] ?></small>
                                    </td>
                                    <td class="font-weight-bold"><?= $det['stock'] ?></td>
                                    <td class="text-muted small">RD$ <?= number_format($det['precio_compra'], 2) ?></td>
                                    <td class="font-weight-bold small">RD$ <?= number_format($det['precio_venta'], 2) ?></td>
                                    <td class="text-primary font-weight-bold small">RD$ <?= number_format($det['costo_total_invertido'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
</html>