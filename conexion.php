<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "poliorigami";

$conexion = mysqli_connect($servername, $username, $password, $dbname);

if ($conexion) {
    // Conexión exitosa
} else {
    echo "Conexión fallida";
}
?>
