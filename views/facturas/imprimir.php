<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Factura <?= $data['header']['numero_factura'] ?> - GomeraRD SRL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: #111111;
            padding: 30px;
        }
        .invoice-box {
            max-width: 850px;
            margin: auto;
            padding: 30px;
            border: 1px solid #EEEEEE;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }
        .invoice-header {
            border-bottom: 2px solid #1565C0;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .invoice-title {
            color: #1565C0;
            font-weight: 700;
        }
        .table-invoice th {
            background-color: #F8F9FA;
            color: #333333;
            font-weight: 600;
        }
        @media print {
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="no-print text-center mb-4">
    <button onclick="window.print()" class="btn btn-primary btn-lg shadow-sm me-2">
        <i class="fa-solid fa-print me-2"></i>Imprimir Factura
    </button>
    <a href="index.php?controller=Facturas&action=index" class="btn btn-outline-secondary btn-lg">
        Volver a Facturación
    </a>
</div>

<div class="invoice-box">
    <!-- Header -->
    <div class="invoice-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="invoice-title mb-1">GOMERARD SRL</h3>
            <div class="text-muted small">Importadora y Distribuidora de Neumáticos</div>
            <div class="text-muted small">RNC: 1-32-45678-9 | Tel: (809) 555-0199</div>
            <div class="text-muted small">Av. 27 de Febrero #450, Santo Domingo, Rep. Dom.</div>
        </div>
        <div class="text-end">
            <h4 class="text-danger font-weight-bold mb-1"><?= $data['header']['numero_factura'] ?></h4>
            <div class="badge bg-dark font-monospace fs-6">NCF: <?= $data['header']['ncf'] ?></div>
            <div class="small text-muted mt-1">Factura de Crédito Fiscal / Consumidor Final</div>
        </div>
    </div>

    <!-- Client & Order Meta Info -->
    <div class="row mb-4">
        <div class="col-6">
            <h6 class="font-weight-bold text-uppercase text-muted small">Datos del Cliente:</h6>
            <h5 class="mb-1 font-weight-bold"><?= $data['header']['cliente_nombre'] ?></h5>
            <div><strong>RNC / Cédula:</strong> <?= $data['header']['cliente_rnc_cedula'] ?: 'Consumidor Final' ?></div>
            <div><strong>Método de Pago:</strong> <span class="text-capitalize"><?= $data['header']['metodo_pago'] ?></span></div>
        </div>
        <div class="col-6 text-end">
            <h6 class="font-weight-bold text-uppercase text-muted small">Detalles de Emisión:</h6>
            <div><strong>Fecha:</strong> <?= date('d/m/Y h:i A', strtotime($data['header']['created_at'])) ?></div>
            <div><strong>Cajero / Atendido por:</strong> <?= $data['header']['usuario_nombre'] ?></div>
            <div><strong>Estado:</strong> <span class="badge bg-success text-uppercase"><?= $data['header']['estado'] ?></span></div>
        </div>
    </div>

    <!-- Line Items Table -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle table-invoice">
            <thead>
                <tr>
                    <th style="width: 10%;">Código</th>
                    <th style="width: 45%;">Descripción del Neumático</th>
                    <th class="text-center" style="width: 10%;">Cant</th>
                    <th class="text-end" style="width: 15%;">P. Unitario</th>
                    <th class="text-end" style="width: 20%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['details'] as $item) : ?>
                    <tr>
                        <td class="font-monospace small"><?= $item['codigo'] ?></td>
                        <td>
                            <strong><?= $item['producto_nombre'] ?></strong> (<?= $item['medida'] ?>)
                            <div class="small text-muted"><?= $item['marca_nombre'] ?> | <?= $item['categoria_nombre'] ?></div>
                        </td>
                        <td class="text-center font-weight-bold"><?= $item['cantidad'] ?></td>
                        <td class="text-end">RD$ <?= number_format($item['precio_unitario'], 2) ?></td>
                        <td class="text-end font-weight-bold">RD$ <?= number_format($item['subtotal'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Totals Summary -->
    <div class="row align-items-center">
        <div class="col-7">
            <div class="p-3 bg-light rounded small">
                <strong>Observaciones:</strong><br>
                <?= $data['header']['observaciones'] ?: 'Mercancía despachada conforme. Favor revisar sus neumáticos antes de retirarse del establecimiento.' ?>
            </div>
        </div>
        <div class="col-5">
            <div class="table-responsive">
                <table class="table table-borderless text-end mb-0">
                    <tr>
                        <td class="text-muted">Subtotal:</td>
                        <td class="font-weight-bold">RD$ <?= number_format($data['header']['subtotal'], 2) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">ITBIS (18%):</td>
                        <td class="font-weight-bold">RD$ <?= number_format($data['header']['itbis'], 2) ?></td>
                    </tr>
                    <tr class="border-top border-2">
                        <td class="fs-5 font-weight-bold text-primary">TOTAL A PAGAR:</td>
                        <td class="fs-5 font-weight-bold text-primary">RD$ <?= number_format($data['header']['total'], 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Signature Footer -->
    <div class="row mt-5 pt-4 border-top text-center text-muted small">
        <div class="col-6">
            <div class="border-bottom mx-auto mb-1" style="width: 200px;"></div>
            Firma Entregado por (Almacén)
        </div>
        <div class="col-6">
            <div class="border-bottom mx-auto mb-1" style="width: 200px;"></div>
            Firma Recibido Conforme (Cliente)
        </div>
        <div class="col-12 mt-4">
            ¡Gracias por su compra en GomeraRD SRL! Conduzca con seguridad.
        </div>
    </div>
</div>

<script>
    // Imprimir automáticamente al abrir la vista si se desea
    window.onload = function() {
        // window.print();
    }
</script>
</body>
</html>
