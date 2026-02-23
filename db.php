<?php
$conexion = mysqli_connect("localhost", "autoescuela", "1234", "autoescuela");
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>

