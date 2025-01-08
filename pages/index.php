<?php
session_start();

if (!$_SESSION['logged']) {
    header('location: ./login');
} else {
    $location = "./ventas";
    if ($_SESSION['role'] == "admin") {
        $location = "./admin";
    }
    header('location: ' . $location);
}