<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — GomeraRD SRL | Sistema de Gestión de Inventario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background-color: #FFFFFF;
            padding: 40px 30px;
        }
        .btn-primary {
            background-color: #1565C0;
            border-color: #1565C0;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0D47A1;
            border-color: #0D47A1;
        }
        .text-brand {
            color: #1565C0;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .form-control:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 0.25rem rgba(21, 101, 192, 0.25);
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <img src="assets/images/logo.png" alt="GomeraRD Logo" class="img-fluid mb-3" style="max-height: 80px; width: auto;">
    <h2 class="mb-2 text-brand">GomeraRD SRL</h2>
    <p class="text-muted mb-4">Sistema de Gestión de Inventario</p>
    
    <?php if(!empty($data['error'])) : ?>
        <div class="alert alert-danger py-2" role="alert">
            <?= $data['error'] ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>index.php?controller=Auth&action=login" method="POST">
        <div class="form-floating mb-3 text-start">
            <input type="text" class="form-control" id="username" name="username" placeholder="Usuario" required autocomplete="username">
            <label for="username">Usuario</label>
        </div>
        <div class="form-floating mb-4 text-start">
            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required autocomplete="current-password">
            <label for="password">Contraseña</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Ingresar al Sistema</button>
    </form>
    
    <div class="mt-3">
        <small class="text-muted">&copy; <?= date('Y') ?> GomeraRD SRL<br>Versión 1.0 - GOMERARD-INV-2026</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>