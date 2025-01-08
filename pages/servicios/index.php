<?php

require_once "../../db/conexion.php";
require_once "../login/validation.php";

// Get all servicios
$query_servicios = "SELECT * FROM servicios WHERE status = 1 ORDER BY id ASC";
$result_servicios = mysqli_query($conexion, $query_servicios);
$servicios = [];
if ($result_servicios) {
    while ($row = mysqli_fetch_assoc($result_servicios)) {
        $servicios[] = $row;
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
                <div class="d-flex justify-content-end mb-3">
                    <a href="./crear.php" class="btn btn-primary">Crear Servicio</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped" id="serviciosTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($servicios as $servicio): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($servicio['id']); ?></td>
                                    <td><?php echo htmlspecialchars($servicio['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($servicio['descripcion']); ?></td>
                                    <td>
                                        <a href="./editar.php?id=<?php echo $servicio['id']; ?>" class="btn btn-sm btn-link">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <button onclick="confirmarEliminacion(<?php echo $servicio['id']; ?>)" class="btn btn-sm btn-link text-danger">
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <?php include '../partials/alert.php'; ?>
    <script>
    
        function confirmarEliminacion(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar este servicio?",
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
            $('#serviciosTable').DataTable({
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
                "order": [[0, "asc"]],
                "pageLength": 10,
                "responsive": true
            });
        });
    </script>

</body>

</html>
