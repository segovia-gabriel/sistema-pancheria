<?php
include("bd/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $id_provincia = $_POST['id_provincia'];
    $id_localidad = $_POST['id_localidad'];
    $codigo_postal = $_POST['codigo_postal'];
    $id_genero = $_POST['id_genero'];

    $sql = "INSERT INTO clientes (nombre, apellido, dni, telefono, direccion, id_provincia, id_localidad, codigo_postal, id_genero)
            VALUES ('$nombre', '$apellido', '$dni', '$telefono', '$direccion', '$id_provincia', '$id_localidad', '$codigo_postal', '$id_genero')";

    if ($conn->query($sql) === TRUE) {
        header("Location: alta.php?success=1");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>