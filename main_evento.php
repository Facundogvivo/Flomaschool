<?php
include("conexion.php");
// Verifica si se ha enviado un archivo

// Guarda los datos en la tabla compartir
$nombre = $_POST['txt_nombre'];
$lugar = $_POST['txt_lugar'];
$fecha_comienzo = $_POST['txt_fecha_comienzo'];
$hora_comienzo = $_POST['txt_hora_comienzo'];
$fecha_termino = $_POST['txt_fecha_termino'];
$hora_termino = $_POST['txt_hora_termino'];
$descripcion = $_POST['txt_descripcion'];

// Query para insertar los datos en la tabla
$sql = "INSERT INTO flomaschool_eventos (nombre, lugar, fecha_comienzo, hora_comienzo, fecha_termino, hora_termino, descripcion) VALUES ('$nombre','$lugar','$fecha_comienzo','$hora_comienzo', '$fecha_termino','$hora_termino', '$descripcion')";

// Ejecutar la consulta
if (mysqli_query($conexion, $sql)) {
    echo "<script> alert('Evento registrado con exito: $nombre'); window.location='eventos.php' </script>";
} else {
    echo "Error al guardar los datos: " . mysqli_error($conexion);
}

// Cierra la conexión
mysqli_close($conexion);
