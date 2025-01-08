<?php

require_once "../../db/conexion.php";
require_once "../login/validation.php";

// Get user ID from URL parameter
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: ./index.php');
    exit;
}

// Get user data
$query = "SELECT * FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: ./index.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $role = $_POST['role'];
    
    // Only update password if provided
    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) < 8) {
            $error = "La contraseña debe tener al menos 8 caracteres";
        } else {
            $password = md5($_POST['password']);
            $query = "UPDATE usuarios SET username = ?, password = ?, fullname = ?, role = ? WHERE id = ?";
            $stmt = mysqli_prepare($conexion, $query);
            mysqli_stmt_bind_param($stmt, "ssssi", $username, $password, $fullname, $role, $id);
        }
    } else {
        $query = "UPDATE usuarios SET username = ?, fullname = ?, role = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "sssi", $username, $fullname, $role, $id);
    }

    if (!isset($error)) {
        if (mysqli_stmt_execute($stmt)) {
            header('Location: ./index.php');
            exit;
        } else {
            $error = "Error al actualizar el usuario";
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
                        <h4>Editar Usuario</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="form-group">
                                <label for="username">Usuario</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       minlength="8" 
                                       title="La contraseña debe tener al menos 8 caracteres">
                                <small class="form-text text-muted">Dejar en blanco para mantener la contraseña actual</small>
                            </div>

                            <div class="form-group">
                                <label for="fullname">Nombre Completo</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" 
                                       value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="role">Rol</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="">Seleccione un rol</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
                                    <option value="operario" <?php echo $user['role'] === 'operario' ? 'selected' : ''; ?>>Operario</option>
                                </select>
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
