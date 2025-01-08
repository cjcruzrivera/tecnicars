<?php
require_once "../db/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = array();
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $query = "INSERT INTO servicios (nombre, descripcion) VALUES (?, ?)";
    
    $stmt = mysqli_prepare($conexion, $query);
    
    if ($stmt === false) {
        $response['success'] = false;
        $response['error'] = 'Error en prepare: ' . mysqli_error($conexion);
        echo json_encode($response);
        exit();
    }
    
    if (!mysqli_stmt_bind_param($stmt, "ss", $nombre, $descripcion)) {
        $response['success'] = false;
        $response['error'] = 'Error en bind_param: ' . mysqli_stmt_error($stmt);
        echo json_encode($response);
        exit();
    }
    
    if (!mysqli_stmt_execute($stmt)) {
        $response['success'] = false;
        $response['error'] = 'Error en execute: ' . mysqli_stmt_error($stmt);
        echo json_encode($response);
        exit();
    } else {
        $response['success'] = true;
        $response['message'] = 'Servicio guardado exitosamente';
        echo json_encode($response);
        exit();
    }
}





?>
