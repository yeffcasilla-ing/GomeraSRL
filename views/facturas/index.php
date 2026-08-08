<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Facturación - GomeraRD SRL</title>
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
            font-size: 13px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card-stat .stat-info h2 {
            font-weight: 700;
            margin: 0;
            font-size: 1.6rem;
        }
        .card-stat .stat-icon {
            font-size: 36px;
            opacity: 0.8;
        }
        .bg-card-blue { background-color: #E3F2FD; color: #1565C0; }
        .bg-card-green { background-color: #E8F5E9; color: #2E7D32; }
        .bg-card-purple { background-color: #F3E5F5; color: #7B1FA2; }
        .bg-card-orange { background-color: #FFF3E0; color: #F57C00; }

        .table-custom {
            background-color: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            padding: 30px;
        }
        .badge-efectivo { background-color: #E8F5E9; color: #2E7D32; }
        .badge-tarjeta { background-color: #E3F2FD; color: #1565C0; }
        .badge-transferencia { background-color: #F3E5F5; color: #7B1FA2; }
        .badge-credito { background-color: #FFF3E0; color: #F57C00; }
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
        <li class="active">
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
                <h4 class="mb-0 font-weight-bold">Sistema de Facturación de Ventas</h4>
                <small class="text-muted">Emisión de Comprobantes Fiscales y Facturas de Salida</small>
            </div>
        </div>

        <!-- Buscador Global y de Sección -->
        <div class="search-container mx-3">
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="globalSearchInput" class="form-control" placeholder="Buscar factura, NCF, cliente..." autocomplete="off">
                <button type="button" id="clearSearchBtn" class="d-none"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div id="searchResultsDropdown"></div>
        </div>

        <div class="action-btn">
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevaFactura">
                <i class="fa-solid fa-plus-circle me-2"></i>Nueva Factura (POS)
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

    <!-- Stats Cards Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stat bg-card-blue">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Total Facturado</h6>
                        <h2>RD$ <?= number_format($data['stats']['totalFacturado'], 2) ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-card-purple">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>ITBIS Recaudado (18%)</h6>
                        <h2>RD$ <?= number_format($data['stats']['totalItbis'], 2) ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fa-solid fa-receipt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-card-green">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Facturas Emitidas</h6>
                        <h2><?= $data['stats']['totalEmitidas'] ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fa-solid fa-file-invoice"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-card-orange">
                <div class="card-body">
                    <div class="stat-info">
                        <h6>Ventas Este Mes</h6>
                        <h2><?= $data['stats']['facturasMes'] ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Custom -->
    <div class="table-custom">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-list me-2 text-primary"></i>Historial de Facturas</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N° Factura</th>
                        <th>NCF</th>
                        <th>Cliente</th>
                        <th>RNC / Cédula</th>
                        <th>Fecha</th>
                        <th>Pago</th>
                        <th>Items</th>
                        <th>Subtotal</th>
                        <th>ITBIS (18%)</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['facturas'])) : ?>
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">No hay facturas emitidas aún.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['facturas'] as $fac) : ?>
                            <tr>
                                <td class="font-weight-bold text-primary"><?= $fac['numero_factura'] ?></td>
                                <td><span class="badge bg-secondary font-monospace"><?= $fac['ncf'] ?></span></td>
                                <td class="font-weight-bold"><?= $fac['cliente_nombre'] ?></td>
                                <td class="text-muted small"><?= $fac['cliente_rnc_cedula'] ?: 'Consumidor Final' ?></td>
                                <td class="small"><?= date('d/m/Y h:i A', strtotime($fac['created_at'])) ?></td>
                                <td>
                                    <?php 
                                        $badgePago = 'badge-efectivo';
                                        if ($fac['metodo_pago'] === 'tarjeta') $badgePago = 'badge-tarjeta';
                                        elseif ($fac['metodo_pago'] === 'transferencia') $badgePago = 'badge-transferencia';
                                        elseif ($fac['metodo_pago'] === 'credito') $badgePago = 'badge-credito';
                                    ?>
                                    <span class="badge <?= $badgePago ?> text-capitalize"><?= $fac['metodo_pago'] ?></span>
                                </td>
                                <td class="text-center"><span class="badge bg-light text-dark rounded-pill px-3"><?= $fac['total_items'] ?></span></td>
                                <td class="text-muted small">RD$ <?= number_format($fac['subtotal'], 2) ?></td>
                                <td class="text-muted small">RD$ <?= number_format($fac['itbis'], 2) ?></td>
                                <td class="font-weight-bold text-success">RD$ <?= number_format($fac['total'], 2) ?></td>
                                <td>
                                    <?php if ($fac['estado'] === 'emitida') : ?>
                                        <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i>Emitida</span>
                                    <?php else : ?>
                                        <span class="badge bg-danger"><i class="fa-solid fa-ban me-1"></i>Anulada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-info text-white me-1 btn-ver-factura" data-id="<?= $fac['id'] ?>" title="Ver Detalle">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="index.php?controller=Facturas&action=imprimir&id=<?= $fac['id'] ?>" target="_blank" class="btn btn-sm btn-primary me-1" title="Imprimir Factura">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    <?php if ($fac['estado'] === 'emitida' && $_SESSION['rol_id'] == 1) : ?>
                                        <a href="index.php?controller=Facturas&action=anular&id=<?= $fac['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Está seguro de anular la factura <?= $fac['numero_factura'] ?>? El stock de inventario será repuesto.')" title="Anular Factura">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: NUEVA FACTURA / POS -->
<div class="modal fade" id="modalNuevaFactura" tabindex="-1" aria-labelledby="modalNuevaFacturaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalNuevaFacturaLabel"><i class="fa-solid fa-cart-plus me-2"></i>Emitir Nueva Factura de Venta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?controller=Facturas&action=store" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Nombre del Cliente *</label>
                            <input type="text" name="cliente_nombre" class="form-control" placeholder="Ej: Transportes Dominicanos SRL o Juan Pérez" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">RNC / Cédula (Opcional)</label>
                            <input type="text" name="cliente_rnc_cedula" class="form-control" placeholder="Ej: 1-30-12345-6 o 001-0000000-0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Método de Pago *</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta de Crédito / Débito</option>
                                <option value="transferencia">Transferencia Bancaria</option>
                                <option value="credito">Crédito Comercial</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Observaciones / Notas</label>
                            <input type="text" name="observaciones" class="form-control" placeholder="Ej: Entrega inmediata en almacén principal">
                        </div>
                    </div>

                    <h6 class="font-weight-bold text-primary mb-3"><i class="fa-solid fa-boxes-stacked me-2"></i>Detalle de Artículos a Facturar</h6>
                    
                    <div id="itemsContainer">
                        <div class="row g-2 align-items-center mb-2 item-row">
                            <div class="col-md-6">
                                <select name="producto_id[]" class="form-select select-producto" required>
                                    <option value="">-- Seleccionar Neumático --</option>
                                    <?php foreach ($data['productos'] as $prod) : ?>
                                        <option value="<?= $prod['id'] ?>" data-precio="<?= $prod['precio_venta'] ?>" data-stock="<?= $prod['stock'] ?>">
                                            <?= $prod['codigo'] ?> - <?= $prod['nombre'] ?> (<?= $prod['medida'] ?>) - Stock: <?= $prod['stock'] ?> - RD$ <?= number_format($prod['precio_venta'], 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="cantidad[]" class="form-control input-cantidad" min="1" value="1" placeholder="Cant" required>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text">RD$</span>
                                    <input type="number" name="precio_unitario[]" class="form-control input-precio" step="0.01" placeholder="Precio" readonly required>
                                </div>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger btn-remove-item" disabled><i class="fa-solid fa-times"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="btnAddItem" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fa-solid fa-plus me-1"></i>Agregar Otro Neumático
                    </button>

                    <!-- Resumen de Calculo del Total -->
                    <div class="bg-light p-3 rounded mt-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Subtotal:</span>
                            <strong id="lblSubtotal">RD$ 0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1 text-muted">
                            <span>ITBIS (18%):</span>
                            <strong id="lblItbis">RD$ 0.00</strong>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between text-primary fs-5 font-weight-bold">
                            <span>TOTAL A PAGAR:</span>
                            <strong id="lblTotal">RD$ 0.00</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-receipt me-2"></i>Emitir Factura</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: VER DETALLE DE FACTURA -->
<div class="modal fade" id="modalVerFactura" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title font-weight-bold" id="lblModalTitleFactura">Detalle de Factura</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="contentVerFactura">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted">Cargando factura...</div>
                </div>
            </div>
            <div class="modal-footer p-3 bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="#" id="btnModalPrintFactura" target="_blank" class="btn btn-primary"><i class="fa-solid fa-print me-2"></i>Imprimir Factura</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('itemsContainer');
    const btnAddItem = document.getElementById('btnAddItem');
    const lblSubtotal = document.getElementById('lblSubtotal');
    const lblItbis = document.getElementById('lblItbis');
    const lblTotal = document.getElementById('lblTotal');

    function calculateTotals() {
        let subtotal = 0;
        const rows = itemsContainer.querySelectorAll('.item-row');
        rows.forEach(row => {
            const cant = parseFloat(row.querySelector('.input-cantidad').value) || 0;
            const precio = parseFloat(row.querySelector('.input-precio').value) || 0;
            subtotal += cant * precio;
        });

        const itbis = subtotal * 0.18;
        const total = subtotal + itbis;

        lblSubtotal.textContent = 'RD$ ' + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        lblItbis.textContent = 'RD$ ' + itbis.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        lblTotal.textContent = 'RD$ ' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function setupRowEvents(row) {
        const select = row.querySelector('.select-producto');
        const inputPrecio = row.querySelector('.input-precio');
        const inputCant = row.querySelector('.input-cantidad');
        const btnRemove = row.querySelector('.btn-remove-item');

        select.addEventListener('change', function() {
            const selectedOpt = select.options[select.selectedIndex];
            const precio = selectedOpt.getAttribute('data-precio') || 0;
            inputPrecio.value = precio;
            calculateTotals();
        });

        inputCant.addEventListener('input', calculateTotals);
        inputPrecio.addEventListener('input', calculateTotals);

        if (btnRemove) {
            btnRemove.addEventListener('click', function() {
                if (itemsContainer.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    updateRemoveButtons();
                    calculateTotals();
                }
            });
        }
    }

    function updateRemoveButtons() {
        const rows = itemsContainer.querySelectorAll('.item-row');
        rows.forEach(r => {
            const btn = r.querySelector('.btn-remove-item');
            if (btn) btn.disabled = (rows.length === 1);
        });
    }

    // Inicializar fila 1
    const firstRow = itemsContainer.querySelector('.item-row');
    if (firstRow) setupRowEvents(firstRow);

    btnAddItem.addEventListener('click', function() {
        const templateRow = itemsContainer.querySelector('.item-row').cloneNode(true);
        templateRow.querySelector('.select-producto').value = '';
        templateRow.querySelector('.input-cantidad').value = 1;
        templateRow.querySelector('.input-precio').value = '';
        itemsContainer.appendChild(templateRow);
        setupRowEvents(templateRow);
        updateRemoveButtons();
    });

    // Ver Detalle Modal AJAX
    const btnsVer = document.querySelectorAll('.btn-ver-factura');
    btnsVer.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const modalEl = document.getElementById('modalVerFactura');
            const bsModal = new bootstrap.Modal(modalEl);
            const content = document.getElementById('contentVerFactura');
            const btnPrint = document.getElementById('btnModalPrintFactura');

            btnPrint.href = `index.php?controller=Facturas&action=imprimir&id=${id}`;
            content.innerHTML = `<div class="text-center py-5"><div class="spinner-border text-primary"></div><div class="mt-2">Cargando datos...</div></div>`;
            bsModal.show();

            fetch(`index.php?controller=Facturas&action=getInvoiceJson&id=${id}`)
                .then(res => res.json())
                .then(data => {
                    const h = data.header;
                    const details = data.details;

                    let itemsHtml = '';
                    details.forEach(d => {
                        itemsHtml += `
                            <tr>
                                <td>${d.codigo}</td>
                                <td><strong>${d.producto_nombre}</strong> (${d.medida})</td>
                                <td class="text-center">${d.cantidad}</td>
                                <td>RD$ ${parseFloat(d.precio_unitario).toLocaleString('en-US', {minimumFractionDigits:2})}</td>
                                <td class="text-end font-weight-bold">RD$ ${parseFloat(d.subtotal).toLocaleString('en-US', {minimumFractionDigits:2})}</td>
                            </tr>
                        `;
                    });

                    content.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="mb-0 text-primary font-weight-bold">${h.numero_factura}</h4>
                                <span class="badge bg-secondary font-monospace">NCF: ${h.ncf}</span>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 font-weight-bold">${h.cliente_nombre}</h6>
                                <small class="text-muted">RNC/Cédula: ${h.cliente_rnc_cedula || 'Consumidor Final'}</small>
                            </div>
                        </div>
                        <div class="row text-muted small mb-3">
                            <div class="col-6"><strong>Fecha:</strong> ${h.created_at}</div>
                            <div class="col-6 text-end"><strong>Método de Pago:</strong> <span class="text-capitalize">${h.metodo_pago}</span></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Artículo</th>
                                        <th class="text-center">Cant</th>
                                        <th>P. Unitario</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>${itemsHtml}</tbody>
                            </table>
                        </div>
                        <div class="bg-light p-3 rounded text-end mt-3">
                            <div>Subtotal: <strong>RD$ ${parseFloat(h.subtotal).toLocaleString('en-US', {minimumFractionDigits:2})}</strong></div>
                            <div class="text-muted">ITBIS (18%): <strong>RD$ ${parseFloat(h.itbis).toLocaleString('en-US', {minimumFractionDigits:2})}</strong></div>
                            <div class="fs-5 font-weight-bold text-success mt-1">TOTAL FACTURADO: RD$ ${parseFloat(h.total).toLocaleString('en-US', {minimumFractionDigits:2})}</div>
                        </div>
                    `;
                });
        });
    });
});
</script>
</body>
</html>
