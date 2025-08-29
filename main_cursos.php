<?php

include("conexion.php");

$nivel = $_POST["txt_nivel"];
$ciclo = $_POST["txt_ciclo"];
$seccion = $_POST["txt_seccion"];
$curso = $nivel . " " . $ciclo . " " . $seccion;

$sqlgrabar = "INSERT INTO flomaschool_cursos (nivel, ciclo, seccion) values ('$nivel','$ciclo','$seccion')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Curso registrado con exito: $curso'); window.location='cursos.php' </script>";
}

