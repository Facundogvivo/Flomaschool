<?php

include("conexion.php");

$asignatura = $_POST["txt_asignatura"];

$sqlgrabar = "INSERT INTO flomaschool_asignaturas (asignatura) values ('$asignatura')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Asignatura registrada con exito: $asignatura'); window.location='asignaturas.php' </script>";
}
