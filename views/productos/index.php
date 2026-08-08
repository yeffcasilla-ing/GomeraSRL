<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Neumaticos - GomeraRD SRL</title>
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
        .badge-stock-normal { background-color: #E8F5E9; color: #2E7D32; }
        .badge-stock-critico { background-color: #FFEBEE; color: #D32F2F; font-weight: bold; }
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
        <li class="active">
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
                <h4 class="mb-0 font-weight-bold">Inventario de Neumaticos</h4>
                <small class="text-muted">Gestion del Catalogo y Stock General</small>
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddProduct">
                <i class="fa-solid fa-plus me-2"></i>Agregar Neumatico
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
                        <th>Codigo</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Medida</th>
                        <th>Categoria</th>
                        <th>P. Compra</th>
                        <th>P. Venta</th>
                        <th>Stock</th>
                        <th>Ubicacion</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['productos'])) : ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No se registran neumaticos en el inventario.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['productos'] as $prod) : ?>
                            <tr>
                                <td class="font-weight-bold"><?= $prod['codigo'] ?></td>
                                <td><?= $prod['marca_nombre'] ?></td>
                                <td class="font-weight-bold"><?= $prod['nombre'] ?></td>
                                <td>
                                    <span class="badge bg-primary font-monospace fs-6 px-2 py-1"><?= $prod['medida'] ?></span>
                                    <div class="small text-muted font-monospace mt-1">
                                        <i class="fa-solid fa-ruler-combined me-1 text-primary"></i><?= $prod['ancho'] ?>mm / <?= $prod['perfil'] ?>% <?= $prod['aro'] ?> (<?= $prod['indice_carga_velocidad'] ?: 'Standard' ?>)
                                    </div>
                                </td>
                                <td><?= $prod['categoria_nombre'] ?></td>
                                <td class="text-muted">RD$ <?= number_format($prod['precio_compra'], 2) ?></td>
                                <td class="font-weight-bold">RD$ <?= number_format($prod['precio_venta'], 2) ?></td>
                                <td>
                                    <?php if ($prod['stock'] <= $prod['stock_minimo']) : ?>
                                        <span class="badge badge-stock-critico py-2 px-3"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= $prod['stock'] ?> (Min. <?= $prod['stock_minimo'] ?>)</span>
                                    <?php else : ?>
                                        <span class="badge badge-stock-normal py-2 px-3"><i class="fa-solid fa-circle-check me-1"></i><?= $prod['stock'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= $prod['ubicacion'] ?: 'Sin ubicar' ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-outline-primary btn-sm btn-edit" data-id="<?= $prod['id'] ?>" title="Editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <a href="<?= BASE_URL ?>index.php?controller=Productos&action=delete&id=<?= $prod['id'] ?>" class="btn btn-outline-danger btn-sm" title="Desactivar" onclick="return confirm('¿Esta seguro de desactivar este neumatico del catalogo?');">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Add Product -->
<div class="modal fade" id="modalAddProduct" tabindex="-1" aria-labelledby="modalAddProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalAddProductLabel"><i class="fa-solid fa-tire me-2"></i>Agregar Nuevo Neumatico</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>index.php?controller=Productos&action=store" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="codigo" class="form-label font-weight-bold">Codigo Unico</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Ej: MICH-205-55-16" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nombre" class="form-label font-weight-bold">Modelo / Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Primacy 4" required>
                        </div>
                        <div class="col-md-6">
                            <label for="marca_id" class="form-label font-weight-bold">Marca</label>
                            <select class="form-select" id="marca_id" name="marca_id" required>
                                <option value="" selected disabled>Seleccione marca...</option>
                                <?php foreach ($data['marcas'] as $marca) : ?>
                                    <option value="<?= $marca['id'] ?>"><?= $marca['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="categoria_id" class="form-label font-weight-bold">Categoria de Vehiculo</label>
                            <select class="form-select" id="categoria_id" name="categoria_id" required>
                                <option value="" selected disabled>Seleccione categoria...</option>
                                <?php foreach ($data['categorias'] as $cat) : ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="medida" class="form-label font-weight-bold">Medida Completa</label>
                            <input type="text" class="form-control" id="medida" name="medida" placeholder="Ej: 205/55R16" required>
                        </div>
                        
                        <!-- Dimensiones Detalladas del Neumático -->
                        <div class="col-md-3">
                            <label for="ancho" class="form-label font-weight-bold small">Ancho (mm)</label>
                            <input type="text" class="form-control form-control-sm" id="ancho" name="ancho" placeholder="Ej: 205" required>
                        </div>
                        <div class="col-md-3">
                            <label for="perfil" class="form-label font-weight-bold small">Perfil (%)</label>
                            <input type="text" class="form-control form-control-sm" id="perfil" name="perfil" placeholder="Ej: 55" required>
                        </div>
                        <div class="col-md-3">
                            <label for="aro" class="form-label font-weight-bold small">Aro / Rin (Pulgadas)</label>
                            <input type="text" class="form-control form-control-sm" id="aro" name="aro" placeholder="Ej: R16" required>
                        </div>
                        <div class="col-md-3">
                            <label for="indice_carga_velocidad" class="form-label font-weight-bold small">Índice Carga / Vel.</label>
                            <input type="text" class="form-control form-control-sm" id="indice_carga_velocidad" name="indice_carga_velocidad" placeholder="Ej: 91V">
                        </div>
                        <div class="col-md-6">
                            <label for="stock_minimo" class="form-label font-weight-bold">Stock Minimo (Alerta)</label>
                            <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" value="5" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="precio_compra" class="form-label font-weight-bold">Precio Compra (RD$)</label>
                            <input type="number" step="0.01" class="form-control" id="precio_compra" name="precio_compra" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label for="precio_venta" class="form-label font-weight-bold">Precio Venta (RD$)</label>
                            <input type="number" step="0.01" class="form-control" id="precio_venta" name="precio_venta" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label for="ubicacion" class="form-label font-weight-bold">Ubicacion en Almacen</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" placeholder="Ej: Pasillo A - Estante 2">
                        </div>
                        <div class="col-md-12">
                            <label for="descripcion" class="form-label font-weight-bold">Descripcion Detallada</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Informacion adicional, tipo de clima, etc."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar Neumatico</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Product -->
<div class="modal fade" id="modalEditProduct" tabindex="-1" aria-labelledby="modalEditProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalEditProductLabel"><i class="fa-solid fa-pen-to-square me-2"></i>Editar Neumatico</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>index.php?controller=Productos&action=update" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_codigo" class="form-label font-weight-bold">Codigo Unico</label>
                            <input type="text" class="form-control" id="edit_codigo" name="codigo" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_nombre" class="form-label font-weight-bold">Modelo / Nombre</label>
                            <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_marca_id" class="form-label font-weight-bold">Marca</label>
                            <select class="form-select" id="edit_marca_id" name="marca_id" required>
                                <?php foreach ($data['marcas'] as $marca) : ?>
                                    <option value="<?= $marca['id'] ?>"><?= $marca['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_categoria_id" class="form-label font-weight-bold">Categoria de Vehiculo</label>
                            <select class="form-select" id="edit_categoria_id" name="categoria_id" required>
                                <?php foreach ($data['categorias'] as $cat) : ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_medida" class="form-label font-weight-bold">Medida Completa</label>
                            <input type="text" class="form-control" id="edit_medida" name="medida" required>
                        </div>
                        
                        <!-- Dimensiones Detalladas del Neumático -->
                        <div class="col-md-3">
                            <label for="edit_ancho" class="form-label font-weight-bold small">Ancho (mm)</label>
                            <input type="text" class="form-control form-control-sm" id="edit_ancho" name="ancho" required>
                        </div>
                        <div class="col-md-3">
                            <label for="edit_perfil" class="form-label font-weight-bold small">Perfil (%)</label>
                            <input type="text" class="form-control form-control-sm" id="edit_perfil" name="perfil" required>
                        </div>
                        <div class="col-md-3">
                            <label for="edit_aro" class="form-label font-weight-bold small">Aro / Rin (Pulgadas)</label>
                            <input type="text" class="form-control form-control-sm" id="edit_aro" name="aro" required>
                        </div>
                        <div class="col-md-3">
                            <label for="edit_indice_carga_velocidad" class="form-label font-weight-bold small">Índice Carga / Vel.</label>
                            <input type="text" class="form-control form-control-sm" id="edit_indice_carga_velocidad" name="indice_carga_velocidad">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_stock_minimo" class="form-label font-weight-bold">Stock Minimo</label>
                            <input type="number" class="form-control" id="edit_stock_minimo" name="stock_minimo" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_precio_compra" class="form-label font-weight-bold">Precio Compra (RD$)</label>
                            <input type="number" step="0.01" class="form-control" id="edit_precio_compra" name="precio_compra" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_precio_venta" class="form-label font-weight-bold">Precio Venta (RD$)</label>
                            <input type="number" step="0.01" class="form-control" id="edit_precio_venta" name="precio_venta" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_ubicacion" class="form-label font-weight-bold">Ubicacion en Almacen</label>
                            <input type="text" class="form-control" id="edit_ubicacion" name="ubicacion">
                        </div>
                        <div class="col-md-12">
                            <label for="edit_descripcion" class="form-label font-weight-bold">Descripcion Detallada</label>
                            <textarea class="form-control" id="edit_descripcion" name="edit_descripcion" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // AJAX para cargar los datos del producto al hacer clic en Editar
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            fetch(`<?= BASE_URL ?>index.php?controller=Productos&action=edit&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_id').value = data.id;
                    document.getElementById('edit_codigo').value = data.codigo;
                    document.getElementById('edit_nombre').value = data.nombre;
                    document.getElementById('edit_marca_id').value = data.marca_id;
                    document.getElementById('edit_categoria_id').value = data.categoria_id;
                    document.getElementById('edit_medida').value = data.medida;
                    document.getElementById('edit_ancho').value = data.ancho || '';
                    document.getElementById('edit_perfil').value = data.perfil || '';
                    document.getElementById('edit_aro').value = data.aro || '';
                    document.getElementById('edit_indice_carga_velocidad').value = data.indice_carga_velocidad || '';
                    document.getElementById('edit_stock_minimo').value = data.stock_minimo;
                    document.getElementById('edit_precio_compra').value = data.precio_compra;
                    document.getElementById('edit_precio_venta').value = data.precio_venta;
                    document.getElementById('edit_ubicacion').value = data.ubicacion;
                    document.getElementById('edit_descripcion').value = data.descripcion;
                    
                    // Mostrar el modal
                    const editModal = new bootstrap.Modal(document.getElementById('modalEditProduct'));
                    editModal.show();
                })
                .catch(err => console.error('Error al cargar datos:', err));
        });
    });
</script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
</html>