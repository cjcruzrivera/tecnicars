<?php
require_once "../../db/conexion.php";
require_once "../login/validation.php";

// Get venta details
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: index.php");
    exit();
}

$query = "SELECT v.*, 
                 s.nombre as servicio_nombre,
                 u.fullname as operario_nombre,
                 v.placa as cliente_nombre,
                 v.fecha_creacion as fecha,
                 v.estado as estado,
                 v.precio as monto
          FROM ventas v
          LEFT JOIN servicios s ON v.servicio = s.id
          LEFT JOIN usuarios u ON v.operario = u.id 
          WHERE v.id = $id";

$result = mysqli_query($conexion, $query);
$venta = mysqli_fetch_assoc($result);

if (!$venta) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<?php include "../partials/head.php"; ?>

<body>
    <div class="container mt-5">
        <div class="row mb-3 no-print">
            <div class="col-12 d-flex gap-2">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Ventas
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Imprimir Ticket
                </button>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card" id="ticket">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="../../assets/images/tecnicars.svg" alt="Logo" style="max-width: 200px;">
                        </div>

                        <div class="row ticket-header">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>DOCUMENTO</label>
                                    <div class="value">Factura simplificada</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>FECHA</label>
                                    <div class="value"><?php echo date('d/m/Y', strtotime($venta['fecha'])); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="row ticket-info">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>MATRÍCULA</label>
                                    <div class="value"><?php echo htmlspecialchars($venta['cliente_nombre']); ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>OPERARIO</label>
                                    <div class="value"><?php echo htmlspecialchars($venta['operario_nombre']); ?></div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-bordered mt-3">
                            <thead class="table-success">
                                <tr>
                                    <th class="w-33">CANTIDAD</th>
                                    <th class="w-33">SERVICIO</th>
                                    <th class="w-33">PRECIO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td><?php echo htmlspecialchars($venta['servicio_nombre']); ?></td>
                                    <td><?php echo number_format($venta['monto'], 2, ',', '.') . ' €'; ?></td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="row totals">
                            <table class="table table-bordered mt-3">
                                <thead class="table-success">
                                    <tr>
                                        <th class="w-33">DESCUENTO</th>
                                        <th class="w-33">BASE</th>
                                        <th class="w-33">I.V.A. 21%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>0,00 €</td>
                                        <td><?php echo number_format($venta['monto'] / 1.21, 2, ',', '.') . ' €'; ?></td>
                                        <td><?php echo number_format($venta['monto'] - ($venta['monto'] / 1.21), 2, ',', '.') . ' €'; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <p class="slogan">¡Expertos en la limpieza de tu vehículo!</p>
                            </div>
                            <div class="col-6">
                                <div class="total-section">
                                    <label>TOTAL:</label>
                                    <div class="total-value"><?php echo number_format($venta['monto'], 2, ',', '.') . ' €'; ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3 table-bordered border-success border-2 p-2">
                            <div class="col-8">
                                <label class="recogida">HORA DE RECOGIDA:</label>
                            </div>
                            <div class="col-4">
                                <label class="recogida hora"><?php echo date('H:i', strtotime($venta['hora_salida_prevista'])); ?></label>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <h4 class="thanks">¡GRACIAS POR TU VISITA!</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
                margin: 0;
            }

            .card {
                border: none !important;
            }
        }

        #ticket {
            font-family: Arial, sans-serif;
        }

        .ticket-header,
        .ticket-info {
            border: 1px solid #28a745;
            margin-bottom: 15px;
            padding: 10px;
        }

        .form-group label {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 0;
            font-size: 0.9em;
        }

        .form-group .value {
            border-bottom: 1px solid #ddd;
            padding: 3px 0;
        }

        .table thead {
            background-color: #28a745;
            color: white;
        }

        .totals {
            background-color: #f8f9fa;
            padding: 10px;
            margin-top: 15px;
        }

        .total-section {
            border: 2px solid #28a745;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-section label {
            font-weight: bold;
            margin: 0;
        }

        .total-value {
            font-size: 1.2em;
            font-weight: bold;
        }

        .slogan {
            font-style: italic;
            color: #28a745;
        }

        .thanks {
            color: #28a745;
            font-weight: bold;
        }

        .recogida {
            color: #28a745;
            font-weight: bold;
            font-size: 1.2em;
        }

        .recogida.hora {
            color: black;
        }

        .w-33 {
            width: 33.33%;
        }
    </style>

</body>

</html>