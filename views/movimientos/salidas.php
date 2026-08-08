<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salidas de Stock - GomeraRD SRL</title>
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
        .table-custom {
            background-color: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            padding: 30px;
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
        <li class="active">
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
                <h4 class="mb-0 font-weight-bold">Registro de Salidas de Stock</h4>
                <small class="text-muted">Ventas, Ajustes y Despachos de Neumaticos</small>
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
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalAddSalida">
                <i class="fa-solid fa-plus me-2"></i>Registrar Despacho / Salida
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if(!empty($data['success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i><?= $data['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(!empty($data['error'])) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-xmark me-2"></i><?= $data['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Table Custom -->
    <div class="table-custom">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Fecha de Salida</th>
                        <th>Codigo</th>
                        <th>Neumatico</th>
                        <th>Medida</th>
                        <th>Marca</th>
                        <th class="text-center">Cantidad Retirada</th>
                        <th>Operador</th>
                        <th>Venta / Referencia</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['salidas'])) : ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No se registran salidas de stock en el sistema.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['salidas'] as $sal) : ?>
                            <tr>
                                <td><?= date('d/m/Y h:i A', strtotime($sal['fecha_movimiento'])) ?></td>
                                <td class="font-weight-bold"><?= $sal['codigo'] ?></td>
                                <td><?= $sal['producto_nombre'] ?></td>
                                <td><span class="badge bg-secondary"><?= $sal['medida'] ?></span></td>
                                <td><?= $sal['marca_nombre'] ?></td>
                                <td class="text-center font-weight-bold text-danger">- <?= $sal['cantidad'] ?></td>
                                <td><?= $sal['usuario_nombre'] ?></td>
                                <td>
                                    <?php if (!empty($sal['numero_factura'])) : ?>
                                        <a href="index.php?controller=Facturas&action=imprimir&id=<?= $sal['factura_id'] ?>" target="_blank" class="badge bg-primary text-decoration-none shadow-sm me-1" title="Imprimir / Ver Factura Oficial">
                                            <i class="fa-solid fa-file-invoice me-1"></i><?= $sal['numero_factura'] ?>
                                        </a>
                                        <?php if(!empty($sal['ncf'])) : ?>
                                            <span class="badge bg-secondary font-monospace"><?= $sal['ncf'] ?></span>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="text-muted"><?= $sal['referencia'] ?: 'DESPACHO-DIRECTO' ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= $sal['observaciones'] ?: 'N/A' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Add Salida -->
<div class="modal fade" id="modalAddSalida" tabindex="-1" aria-labelledby="modalAddSalidaLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold" id="modalAddSalidaLabel"><i class="fa-solid fa-circle-up me-2"></i>Registrar Despacho de Stock</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>index.php?controller=Movimientos&action=storeSalida" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="producto_id" class="form-label font-weight-bold">Neumatico a Despachar</label>
                            <select class="form-select" id="producto_id" name="producto_id" required>
                                <option value="" selected disabled>Seleccione neumatico...</option>
                                <?php foreach ($data['productos'] as $prod) : ?>
                                    <option value="<?= $prod['id'] ?>" <?= $prod['stock'] <= 0 ? 'disabled' : '' ?>>
                                        [<?= $prod['codigo'] ?>] <?= $prod['marca_nombre'] ?> <?= $prod['nombre'] ?> (<?= $prod['medida'] ?>) - Stock: <?= $prod['stock'] ?> <?= $prod['stock'] <= 0 ? '(Agotado)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="cantidad" class="form-label font-weight-bold">Cantidad a Retirar</label>
                            <input type="number" class="form-control" id="cantidad" name="cantidad" placeholder="Cantidad que sale del almacén" min="1" required>
                        </div>

                        <!-- Sección Integrada de Facturación NCF -->
                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 bg-light rounded border">
                                <input class="form-check-input ms-0 me-2" type="checkbox" id="generar_factura" name="generar_factura" value="1" checked>
                                <label class="form-check-label font-weight-bold text-primary" for="generar_factura">
                                    <i class="fa-solid fa-receipt me-1"></i>Emitir Factura Oficial con NCF (DGII)
                                </label>
                            </div>
                        </div>

                        <div id="sectionFacturaFields" class="col-md-12">
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <label class="form-label small font-weight-bold">Nombre del Cliente / Empresa</label>
                                    <input type="text" class="form-control form-control-sm" name="cliente_nombre" placeholder="Ej: Transportes Dominicanos SRL o Cliente Contado">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small font-weight-bold">RNC / Cédula (Opcional)</label>
                                    <input type="text" class="form-control form-control-sm" name="cliente_rnc_cedula" placeholder="Ej: 1-30-12345-6">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small font-weight-bold">Método de Pago</label>
                                    <select name="metodo_pago" class="form-select form-select-sm">
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta Crédito / Débito</option>
                                        <option value="transferencia">Transferencia</option>
                                        <option value="credito">Crédito Commercial</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="referencia" class="form-label font-weight-bold">Referencia Interna / Código Venta</label>
                            <input type="text" class="form-control" id="referencia" name="referencia" placeholder="Ej: DESPACHO-ALMACEN-01">
                        </div>
                        <div class="col-md-12">
                            <label for="observaciones" class="form-label font-weight-bold">Observaciones / Detalles</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="2" placeholder="Ej: Venta directa con instalación"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-receipt me-2"></i>Procesar Despacho y Facturar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
</html>