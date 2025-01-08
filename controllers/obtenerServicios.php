<?php
require_once "../db/conexion.php";

$query = "SELECT * FROM servicios WHERE status = 1 ORDER BY nombre ASC";
$result = mysqli_query($conexion, $query);
$servicios = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $servicios[] = $row;
    }
}

echo json_encode($servicios);
?> 