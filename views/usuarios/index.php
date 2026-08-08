<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Usuarios - GomeraRD SRL</title>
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
        <li class="active">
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
<div class="main-content" id="mainContent">
    
    <!-- Header Navbar -->
    <div class="navbar-custom">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarToggle" class="me-3" title="Contraer / Expandir Menú">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="header-title">
                <h4 class="mb-0 font-weight-bold">Gestion de Usuarios y Permisos</h4>
                <small class="text-muted">Administracion de Cuentas del Sistema</small>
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddUser">
                <i class="fa-solid fa-user-plus me-2"></i>Agregar Nuevo Usuario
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
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Nombre de Usuario</th>
                        <th>Rol de Acceso</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th>Fecha de Alta</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['usuarios'] as $user) : ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td class="font-weight-bold"><?= $user['nombre_completo'] ?></td>
                            <td><span class="badge bg-secondary"><?= $user['username'] ?></span></td>
                            <td>
                                <?php if ($user['rol_id'] == 1) : ?>
                                    <span class="badge bg-primary"><i class="fa-solid fa-shield-halved me-1"></i><?= $user['rol_nombre'] ?></span>
                                <?php elseif ($user['rol_id'] == 2) : ?>
                                    <span class="badge bg-success"><i class="fa-solid fa-warehouse me-1"></i><?= $user['rol_nombre'] ?></span>
                                <?php else : ?>
                                    <span class="badge bg-info text-dark"><i class="fa-solid fa-user me-1"></i><?= $user['rol_nombre'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?= $user['email'] ?: 'Sin email' ?></td>
                            <td>
                                <span class="badge bg-success py-1 px-2">Activo</span>
                            </td>
                            <td class="text-muted small"><?= date('d/m/Y h:i A', strtotime($user['created_at'])) ?></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary btn-sm btn-edit" data-id="<?= $user['id'] ?>" title="Editar">
                                        <i class="fa-solid fa-user-pen"></i>
                                    </button>
                                    <?php if ($user['id'] != $_SESSION['user_id']) : ?>
                                        <a href="<?= BASE_URL ?>index.php?controller=Usuarios&action=delete&id=<?= $user['id'] ?>" class="btn btn-outline-danger btn-sm" title="Desactivar" onclick="return confirm('¿Esta seguro de desactivar la cuenta de este usuario?');">
                                            <i class="fa-solid fa-user-minus"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Add User -->
<div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalAddUserLabel"><i class="fa-solid fa-user-plus me-2"></i>Crear Nuevo Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>index.php?controller=Usuarios&action=store" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nombre_completo" class="form-label font-weight-bold">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" placeholder="Ej: Juan Perez" required>
                        </div>
                        <div class="col-md-12">
                            <label for="username" class="form-label font-weight-bold">Nombre de Usuario (Para acceder)</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Ej: jperez" required>
                        </div>
                        <div class="col-md-12">
                            <label for="password" class="form-label font-weight-bold">Contraseña de Acceso</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimo 5 caracteres" required>
                        </div>
                        <div class="col-md-12">
                            <label for="email" class="form-label font-weight-bold">Correo Electronico</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Ej: jperez@gomerard.com">
                        </div>
                        <div class="col-md-12">
                            <label for="rol_id" class="form-label font-weight-bold">Rol de Acceso / Permisos</label>
                            <select class="form-select" id="rol_id" name="rol_id" required>
                                <option value="" selected disabled>Seleccione rol...</option>
                                <?php foreach ($data['roles'] as $rol) : ?>
                                    <option value="<?= $rol['id'] ?>"><?= $rol['nombre'] ?> (<?= $rol['descripcion'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Crear Cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalEditUserLabel"><i class="fa-solid fa-user-pen me-2"></i>Editar Datos de Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>index.php?controller=Usuarios&action=update" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="edit_nombre_completo" class="form-label font-weight-bold">Nombre Completo</label>
                            <input type="text" class="form-control" id="edit_nombre_completo" name="nombre_completo" required>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_username" class="form-label font-weight-bold">Nombre de Usuario</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_password" class="form-label font-weight-bold">Nueva Contraseña (Dejar en blanco para mantener actual)</label>
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Llenar solo para cambiar">
                        </div>
                        <div class="col-md-12">
                            <label for="edit_email" class="form-label font-weight-bold">Correo Electronico</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        <div class="col-md-12">
                            <label for="edit_rol_id" class="form-label font-weight-bold">Rol de Acceso / Permisos</label>
                            <select class="form-select" id="edit_rol_id" name="rol_id" required>
                                <?php foreach ($data['roles'] as $rol) : ?>
                                    <option value="<?= $rol['id'] ?>"><?= $rol['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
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
    // AJAX para cargar los datos del usuario al hacer clic en Editar
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            fetch(`<?= BASE_URL ?>index.php?controller=Usuarios&action=edit&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_id').value = data.id;
                    document.getElementById('edit_nombre_completo').value = data.nombre_completo;
                    document.getElementById('edit_username').value = data.username;
                    document.getElementById('edit_email').value = data.email || '';
                    document.getElementById('edit_rol_id').value = data.rol_id;
                    document.getElementById('edit_password').value = ''; // Limpiar contraseña por seguridad
                    
                    // Mostrar el modal
                    const editModal = new bootstrap.Modal(document.getElementById('modalEditUser'));
                    editModal.show();
                })
                .catch(err => console.error('Error al cargar datos de usuario:', err));
        });
    });
</script>
<script src="assets/js/search.js"></script>
<script src="assets/js/sidebar.js"></script>
</body>
</html>