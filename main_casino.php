<?php

include("conexion.php");

$entrada = $_POST["txt_entrada"];
$alternativo = $_POST["txt_alternativa"];
$hipocalorico = $_POST["txt_hipocalorico"];
$postre = $_POST["txt_postre"];
$fecha = $_POST["txt_fecha"];



// Query para insertar los datos en la tabla
$sql = "INSERT INTO flomaschool_casino (fecha, entrada, alternativo, hipocalorico, postre) VALUES ('$fecha','$entrada','$alternativo', '$hipocalorico', '$postre')";

// Ejecutar la consulta
if (mysqli_query($conexion, $sql)) {
    echo "<script> alert('Menu registrado con exito'); window.location='casino.php' </script>";
} else {
    echo "Error al guardar los datos: " . mysqli_error($conexion);
}

// Cierra la conexión
mysqli_close($conexion);


