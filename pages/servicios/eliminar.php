<?php
require_once "../../db/conexion.php";
require_once "../login/validation.php";

$status_delete = [
    'type' => 'error',
    'title' => 'Error',
    'message' => ''
];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Check if the service exists
    $check_query = "SELECT id FROM servicios WHERE id = ?";
    $check_stmt = mysqli_prepare($conexion, $check_query);
    mysqli_stmt_bind_param($check_stmt, "i", $id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        // Service exists, proceed with logical deletion
        $delete_query = "UPDATE servicios SET status = 0 WHERE id = ?";
        $delete_stmt = mysqli_prepare($conexion, $delete_query);
        mysqli_stmt_bind_param($delete_stmt, "i", $id);
        
        if (mysqli_stmt_execute($delete_stmt)) {
            $status_delete = [
                'type' => 'success',
                'title' => '¡Éxito!',
                'message' => 'El servicio ha sido desactivado correctamente'
            ];
        } else {
            $status_delete['message'] = 'No se pudo desactivar el servicio'; 
        }
    } else {
        $status_delete['message'] = 'El servicio no existe'; 
    }
} else {
    $status_delete['message'] = 'ID no proporcionado'; 
}
$_SESSION['status_delete'] = $status_delete;

header('Location: ./index.php');
exit;