<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dailyfocus";

//Conexion
$conn = new mysqli($servername, $username, $password, $dbname);

//Comprobar error de conexion
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
