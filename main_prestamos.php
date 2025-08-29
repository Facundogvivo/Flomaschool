<?php

include("conexion.php");

$alumno = $_POST["txt_alumno"];
$libro = $_POST["txt_libro"];
$fecha_prestamo = $_POST["txt_fecha_prestamo"];
$fecha_devolusion = $_POST["txt_fecha_devolusion"];

$sqlgrabar = "INSERT INTO flomaschool_prestamos (alumno, libro, fecha_prestamo, fecha_devolusion) values ('$alumno','$libro','$fecha_prestamo','$fecha_devolusion')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Préstamo registrado con exito: $libro'); window.location='prestamos.php' </script>";
}
