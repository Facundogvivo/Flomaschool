<?php

include("conexion.php");

$desde = $_POST["txt_curso_desde"];
$hasta = $_POST["txt_curso_hasta"];
$dia = $_POST["txt_dia"];
$horas = $_POST["txt_horas"];
$docente1 = $_POST["txt_docente1"];
$docente2 = $_POST["txt_docente2"];
$nombre = $_POST["txt_taller"];
$precio = $_POST["txt_precio"];
$min = $_POST["txt_min"];
$max = $_POST["txt_max"];
$lugar = $_POST["txt_lugar"];

$sqlgrabar = "INSERT INTO flomaschool_talleres (nombre, precio, desde, hasta, dia, hora, profesor1, profesor2, min, max, lugar) values ('$nombre','$precio','$desde','$hasta','$dia','$horas','$docente1','$docente2','$min','$max','$lugar')";


if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Taller registrado con exito: $nombre'); window.location='talleres.php' </script>";
}
