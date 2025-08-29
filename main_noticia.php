<?php
include("conexion.php");
// Verifica si se ha enviado un archivo

// Guarda los datos en la tabla compartir
$titulo = $_POST['txt_titulo'];
$fecha = $_POST['txt_fecha_noticia'];
$noticia = $_POST['txt_noticia'];

// Query para insertar los datos en la tabla
$sql = "INSERT INTO flomaschool_noticia (titulo, fecha, noticia) VALUES ('$titulo', '$fecha', '$noticia')";

// Ejecutar la consulta
if (mysqli_query($conexion, $sql)) {
    echo "<script> alert('Noticia registrada con exito: $titulo'); window.location='noticias.php' </script>";
} else {
    echo "Error al guardar los datos: " . mysqli_error($conexion);
}

// Cierra la conexión
mysqli_close($conexion);
