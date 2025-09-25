<?php
$host = "localhost";
$user = "root";   // usuario por defecto en XAMPP
$pass = "";       // contraseña vacía por defecto
$db   = "pancheria";

$conn = new mysqli($host, $user, $pass, $db);

// Verificamos conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>