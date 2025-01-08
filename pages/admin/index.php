<?php

require_once "../../db/conexion.php";
require_once "../login/validation.php";

// Get daily sales
$today = date('Y-m-d');
$query_day = "SELECT COUNT(*) as total_sales, SUM(precio) as total_amount 
             FROM ventas 
             WHERE DATE(fecha_creacion) = '$today'";
$result_day = mysqli_query($conexion, $query_day);
$day_data = $result_day ? mysqli_fetch_assoc($result_day) : ['total_sales' => 0, 'total_amount' => 0];
// $day_data = mysqli_fetch_assoc($result_day);

// Get monthly sales
$first_day = date('Y-m-01');
$last_day = date('Y-m-t');
$query_month = "SELECT COUNT(*) as total_sales, SUM(precio) as total_amount 
              FROM ventas 
              WHERE fecha_creacion BETWEEN '$first_day' AND '$last_day'";
$result_month = mysqli_query($conexion, $query_month);
$month_data = $result_month ? mysqli_fetch_assoc($result_month) : ['total_sales' => 0, 'total_amount' => 0];

// Get total services
$query_services = "SELECT COUNT(*) as total_services FROM servicios WHERE status = 1";
$result_services = mysqli_query($conexion, $query_services);
$services_data = $result_services ? mysqli_fetch_assoc($result_services) : ['total_services' => 0];


//TO DO: SUGGEST CLIENT: ACTIVE USERS
?>

<!doctype html>

<html lang="es">

<?php include "../partials/head.php"; ?>

<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container pt-5" style="max-width: 1317px !important;">
        <div class="row pt-3">
            <div class="col-md-12">
                <div class="row">
                    <!-- Daily Sales Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Ventas del Día</h5>
                                <p class="card-text">
                                    <strong>Total Ventas:</strong> <?php echo $day_data['total_sales']; ?><br>
                                    <strong>Importe Total:</strong> <?php echo number_format($day_data['total_amount'], 2, ',', '.') . ' €'; ?>
                                </p>
                                <a href="../ventas" class="btn btn-primary">Ver Ventas</a>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Sales Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Ventas del Mes</h5>
                                <p class="card-text">
                                    <strong>Total Ventas:</strong> <?php echo $month_data['total_sales']; ?><br>
                                    <strong>Importe Total:</strong> <?php echo number_format($month_data['total_amount'], 2, ',', '.') . ' €'; ?>
                                </p>
                                <a href="../reportes" class="btn btn-primary">Ver Reportes</a>
                            </div>
                        </div>
                    </div>

                    <!-- Services Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Servicios Ofertados</h5>
                                <p class="card-text">
                                    <strong>Total Servicios:</strong> <?php echo $services_data['total_services']; ?>
                                </p>
                                <a href="../servicios" class="btn btn-primary">Ver Servicios</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
