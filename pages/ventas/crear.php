<?php
require_once "../../db/conexion.php";
require_once "../login/validation.php";

// At the top of the file, after the requires
$current_datetime = date('Y-m-d\TH:i');
$one_hour_later = date('Y-m-d\TH:i', strtotime('+1 hour'));

// Get all servicios for dropdown
$query_servicios = "SELECT * FROM servicios ORDER BY nombre ASC";
$result_servicios = mysqli_query($conexion, $query_servicios);
$servicios = [];
if ($result_servicios) {
    while ($row = mysqli_fetch_assoc($result_servicios)) {
        $servicios[] = $row;
    }
}

// Get all operarios for dropdown
$query_operarios = "SELECT * FROM usuarios WHERE role='operario' ORDER BY fullname ASC";
$result_operarios = mysqli_query($conexion, $query_operarios);
$operarios = [];
if ($result_operarios) {
    while ($row = mysqli_fetch_assoc($result_operarios)) {
        $operarios[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $placa = $_POST['placa'];
    $servicio = $_POST['servicio'];
    $precio = $_POST['precio'];
    $hora_entrada = $_POST['hora_entrada'];
    $hora_salida_prevista = $_POST['hora_salida_prevista'];
    $estado = $_POST['estado'];
    $operario = $_POST['operario'];

    $query = "INSERT INTO ventas (placa, servicio, precio, hora_entrada, hora_salida_prevista, estado, operario) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conexion, $query);
    
    if ($stmt === false) {
        die('Error en prepare: ' . mysqli_error($conexion));
    }
    
    if (!mysqli_stmt_bind_param($stmt, "siisssi", $placa, $servicio, $precio, $hora_entrada, $hora_salida_prevista, $estado, $operario)) {
        die('Error en bind_param: ' . mysqli_stmt_error($stmt));
    }
    
    if (!mysqli_stmt_execute($stmt)) {
        die('Error en execute: ' . mysqli_stmt_error($stmt));
    } else {
        // Obtener el ID de la venta recién creada
        $id_venta = mysqli_insert_id($conexion);
        header("Location: ticket_image.php?id=" . $id_venta);
        exit();
    }
}
?>

<!doctype html>
<html lang="es">

<?php include "../partials/head.php"; ?>

<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container pt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>Crear Nueva Venta</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="form-group mb-3">
                                <label for="placa">Matrícula del Vehículo</label>
                                <input type="text" class="form-control" id="placa" name="placa" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="servicio">Servicio</label>
                                <div class="input-group">
                                    <select class="form-select" id="servicio" name="servicio" required>
                                        <option value="">Seleccione un servicio</option>
                                        <?php foreach ($servicios as $servicio): ?>
                                            <option value="<?php echo $servicio['id']; ?>">
                                                <?php echo htmlspecialchars($servicio['nombre']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#servicioModal">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="precio">Precio</label>
                                <input type="number" class="form-control" id="precio" name="precio" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="hora_entrada">Hora de Entrada</label>
                                <input type="datetime-local" class="form-control" id="hora_entrada" 
                                       name="hora_entrada" value="<?php echo $current_datetime; ?>" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="hora_salida_prevista">Hora de Salida Prevista</label>
                                <input type="datetime-local" class="form-control" id="hora_salida_prevista" 
                                       name="hora_salida_prevista" value="<?php echo $one_hour_later; ?>" required>
                            </div>

                            <!-- Hidden estado input with default value -->
                            <input type="hidden" name="estado" value="Recibido">

                            <?php if ($_SESSION['role'] !== 'operario'): ?>
                            <div class="form-group mb-3">
                                <label for="operario">Operario Asignado</label>
                                <select class="form-control" id="operario" name="operario" required>
                                    <option value="">Seleccione un operario</option>
                                    <?php foreach ($operarios as $operario): ?>
                                        <option value="<?php echo $operario['id']; ?>">
                                            <?php echo htmlspecialchars($operario['fullname']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php else: ?>
                                <!-- Hidden operario input with logged user id -->
                                <input type="hidden" name="operario" value="<?php echo $_SESSION['id']; ?>">
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Guardar Venta</button>
                                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Modal -->
    <div class="modal fade" id="servicioModal" tabindex="-1" role="dialog" aria-labelledby="servicioModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="servicioModalLabel">Crear Nuevo Servicio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="servicioForm">
                        <div class="form-group mb-3">
                            <label for="nombre">Nombre del Servicio</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="guardarServicio">Guardar</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#servicio').select2({
                theme: 'bootstrap-5',
                language: 'es',
                placeholder: 'Seleccione un servicio',
                allowClear: true,
                width: '80%'
            });

            $('#guardarServicio').click(function() {
                var formData = {
                    nombre: $('#nombre').val(),
                    descripcion: $('#descripcion').val()
                };

                $.ajax({
                    url: '../../controllers/guardarServicio.php',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.success) {
                            // Actualizar el select de servicios
                            $.ajax({
                                url: '../../controllers/obtenerServicios.php',
                                type: 'GET',
                                success: function(servicios) {
                                    var services = JSON.parse(servicios);
                                    var select = $('#servicio');
                                    select.empty();
                                    select.append('<option value="">Seleccione un servicio</option>');
                                    services.forEach(function(servicio) {
                                        select.append('<option value="' + servicio.id + '">' + servicio.nombre + '</option>');
                                    });
                                    
                                    // Cerrar el modal y limpiar el formulario
                                    $('#servicioModal').modal('hide');
                                    $('#servicioForm')[0].reset();
                                    
                                    // Mostrar mensaje de éxito con SweetAlert2
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Éxito!',
                                        text: 'Servicio creado exitosamente',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.error
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error al guardar el servicio'
                        });
                    }
                });
            });
        });
    </script>

    <!-- Asegúrate de que los estilos estén en el head en este orden -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <!-- Y este estilo personalizado -->
    <style>
    .select2-container {
        z-index: 100;
    }
    .select2-container--bootstrap-5 {
        width: 80% !important;
    }
    </style>
</body>
</html>
