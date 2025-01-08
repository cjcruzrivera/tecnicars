<?php
require_once "../../db/conexion.php";
require_once "../login/validation.php";

// Get all ventas
$filterDate = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
$query_ventas = "SELECT v.*, 
                        s.nombre as servicio_nombre, 
                        u.fullname as usuario_nombre,
                        v.placa as cliente_nombre,
                        v.fecha_creacion as fecha,
                        v.estado as estado,
                        v.precio as monto
                 FROM ventas v
                 LEFT JOIN servicios s ON v.servicio = s.id 
                 LEFT JOIN usuarios u ON v.operario = u.id
                 WHERE DATE(v.fecha_creacion) = '$filterDate'
                 ORDER BY v.fecha_creacion DESC";

$result_ventas = mysqli_query($conexion, $query_ventas);
if (!$result_ventas) {
    echo "Error en la consulta: " . mysqli_error($conexion);
}

$ventas = [];
if ($result_ventas) {
    while ($row = mysqli_fetch_assoc($result_ventas)) {
        $ventas[] = $row;
    }
}
?>

<!doctype html>
<html lang="es">

<?php include "../partials/head.php"; ?>

<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container pt-5" style="max-width: 1317px !important;">
        <div class="row pt-3">
            <div class="col-md-12">
                <div class="d-flex justify-content-between mb-3">
                    <h4>Lista de Ventas</h4>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <div class="d-flex align-items-center">
                        <div class="input-group me-3" style="width: 200px;">
                            <input type="text" class="form-control" id="dateFilter" placeholder="Filtrar por fecha">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <a href="./crear.php" class="btn btn-primary">Crear Venta</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped" id="ventasTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Servicio</th>
                                <th>Cliente</th>
                                <th>Vendedor</th>
                                <th>Monto</th>
                                <th hidden>Estado</th>
                                <th>Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventas as $venta): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($venta['id']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($venta['fecha'])); ?></td>
                                    <td><?php echo htmlspecialchars($venta['servicio_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($venta['cliente_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($venta['usuario_nombre']); ?></td>
                                    <td><?php echo number_format($venta['precio'], 2, ',', '.') . ' €'; ?></td>
                                    <td hidden>
                                        <span class="badge <?php echo $venta['estado'] === 'completada' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo ucfirst($venta['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a target="_blank" href="./ticket_image.php?id=<?php echo $venta['id']; ?>" class="btn btn-sm">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                        <button hidden onclick="confirmarEliminacion(<?php echo $venta['id']; ?>)" class="btn btn-sm btn-link text-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

    <script>

        function confirmarEliminacion(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar esta venta?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `./eliminar.php?id=${id}`;
                }
            });
        }

        $(document).ready(function() {
            // Initialize datepicker with today's date
            flatpickr("#dateFilter", {
                locale: "es",
                dateFormat: "Y-m-d",
                defaultDate: "<?php echo $filterDate; ?>",
                onChange: function(selectedDates, dateStr, instance) {
                    // Redirect to same page with date parameter
                    window.location.href = `?fecha=${dateStr}`;
                }
            });

            // Initialize DataTable
            var table = $('#ventasTable').DataTable({
                "language": {
                    "lengthMenu": "Mostrando _MENU_ registros por página",
                    "zeroRecords": "No se encuentran registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "No se encuentran registros",
                    "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                    "search": "Buscar:",
                    "paginate": {
                        "first": "Primera",
                        "last": "Última",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    },
                },
                "order": [[1, "desc"]],
                "pageLength": 10,
                "responsive": true
            });

            // Custom date filter
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var dateFilter = $('#dateFilter').val();
                if (!dateFilter) {
                    return true;
                }

                var filterDate = flatpickr.parseDate(dateFilter, "d/m/Y");
                var rowDate = flatpickr.parseDate(data[1], "d/m/Y");

                if (!filterDate || !rowDate) {
                    return true;
                }

                return filterDate.getTime() === rowDate.getTime();
            });
        });
    </script>
</body>

</html>


