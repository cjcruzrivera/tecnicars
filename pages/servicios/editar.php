<?php
require_once '../../db/conexion.php';

// Verificar si se proporcionó un ID
if (!isset($_GET['id'])) {
    header('Location: ./index.php');
    exit;
}

$id = $_GET['id'];

// Obtener el servicio existente
$query = "SELECT * FROM servicios WHERE id = ?";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$servicio = mysqli_fetch_assoc($result);

if (!$servicio) {
    header('Location: ./index.php');
    exit;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    
    // Validar campos
    if (empty($nombre) || empty($descripcion)) {
        $error = "Todos los campos son requeridos";
    } else {
        // Actualizar el servicio
        $query = "UPDATE servicios SET nombre = ?, descripcion = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "ssi", $nombre, $descripcion, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: ./index.php');
            exit;
        } else {
            $error = "Error al actualizar el servicio";
        }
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
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Editar Servicio</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       value="<?php echo htmlspecialchars($servicio['nombre']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="descripcion">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" 
                                          rows="3" required><?php echo htmlspecialchars($servicio['descripcion']); ?></textarea>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">Guardar</button>
                                <a href="./index.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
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
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
