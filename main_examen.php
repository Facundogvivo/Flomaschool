<?php

include("conexion.php");

$curso = $_POST["txt_curso"];
$asignatura = $_POST["txt_asignatura"];
$fecha = $_POST["fecha_examen"];
$unidades = $_POST["txt_unidades"];


$sqlgrabar = "INSERT INTO flomaschool_examen (Curso, Asignatura, Fecha, Unidades) values ('$curso','$asignatura','$fecha','$unidades')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='examen.php' </script>";
}
