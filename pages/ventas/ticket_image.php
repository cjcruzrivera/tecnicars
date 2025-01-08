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
                 v.precio as monto,
                 v.hora_salida_prevista as hora_entrega
          FROM ventas v
          LEFT JOIN servicios s ON v.servicio = s.id
          LEFT JOIN usuarios u ON v.operario = u.id 
          WHERE v.id = $id";

$result = mysqli_query($conexion, $query);
$venta = mysqli_fetch_assoc($result);

// Calcular base e IVA
$base = $venta['monto'] / 1.21; // Dividir el total entre 1.21 para obtener la base
$iva = $venta['monto'] - $base; // La diferencia entre el total y la base es el IVA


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
            <div class="ticket-background">
                <img src="../../assets/images/ticket.jpg" alt="Ticket Background">
                <div class="matricula"><?php echo $venta['placa']; ?></div>
                <div class="operario"><?php echo $venta['operario_nombre']; ?></div>
                <div class="fecha"><?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?></div>
                
                <div class="detalle-row">
                    <div class="detalle-col">1</div>
                    <div class="detalle-col"><?php echo $venta['servicio_nombre']; ?></div>
                    <div class="detalle-col"><?php echo number_format($venta['monto'], 2); ?> &euro;</div>
                </div>

                <div class="detalle-row totales">
                    <div class="detalle-col">0.00 &euro;</div>
                    <div class="detalle-col"><?php echo number_format($base, 2); ?> &euro;</div>
                    <div class="detalle-col"><?php echo number_format($iva, 2); ?> &euro;</div>
                </div>

                <div class="total">
                    <?php echo number_format($venta['monto'], 2); ?> &euro;
                </div>

                <div class="hora-entrega">
                    <?php echo date('H:i', strtotime($venta['hora_entrega'])); ?>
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
        }

        .ticket-background {
            width: 100%;
            max-width: 30%;
            margin: 0 auto;
            position: relative;
        }

        .ticket-background img {
            width: 100%;
            height: auto;
            display: block;
        }

        .matricula {
            position: absolute;
            top: 31%;
            left: 18%;
            transform: translateX(-50%);
            font-size: 12px;
            color: black;
        }

        .operario {
            position: absolute;
            top: 31%;
            left: 80%;
            transform: translateX(-50%);
            font-size: 12px;
            color: black;
            white-space: nowrap;
            min-width: 120px;
            text-align: center;
        }

        .fecha {
            position: absolute;
            top: 22%;
            left: 80%;
            transform: translateX(-50%);
            font-size: 12px;
            color: black;
            white-space: nowrap;
            min-width: 120px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .ticket-background {
                max-width: 80%;
            }

            .matricula, .operario {
                top: 30.5%;
            }

            .fecha {
                top: 21.5%;
            }
        }

        .detalle-row {
            position: absolute;
            top: 40%;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 10%;
        }

        .detalle-col {
            width: 33%;
            font-size: 12px;
            color: black;
            text-align: center;
        }

        .detalle-col:nth-child(1) {
            transform: translateX(-15%);
            width: 20%;
        }

        .detalle-col:nth-child(2) {
            transform: translateX(9%);
            width: 45%;
            text-align: center;
            padding-right: 10px;
        }

        .detalle-col:nth-child(3) {
            width: 32%;
        }

        .detalle-row.totales {
            top: 76%;
        }

        .total {
            position: absolute;
            top: 84%;
            right: 10%;
            font-size: 12px;
            color: black;
            text-align: center;
        }

        .hora-entrega {
            position: absolute;
            top: 88.5%;
            right: 16%;
            font-size: 14px;
            font-weight: bold;
            color: black;
            text-align: center;
        }
    </style>



