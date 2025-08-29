<?php
include("conexion.php");
// Verifica si se ha enviado un archivo

// Guarda los datos en la tabla compartir
$nombre = $_POST['txt_nombre'];
$fecha_comienzo = $_POST['txt_fecha_comienzo'];
$fecha_termino = $_POST['txt_fecha_termino'];

// Query para insertar los datos en la tabla
$sql = "INSERT INTO flomaschool_vacaciones (nombre, fecha_comienzo, fecha_termino) VALUES ('$nombre','$fecha_comienzo', '$fecha_termino')";

// Ejecutar la consulta
if (mysqli_query($conexion, $sql)) {
    echo "<script> alert('Vacaciones registradas con exito: $nombre'); window.location='vacaciones.php' </script>";
} else {
    echo "Error al guardar los datos: " . mysqli_error($conexion);
}

// Cierra la conexión
mysqli_close($conexion);
