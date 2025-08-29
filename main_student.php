<?php

include("conexion.php");

$rut = $_POST["txt_rut"];
$nombre = $_POST["txt_nombre"];
$apellido = $_POST["txt_apellido"];
$curso = $_POST["txt_curso"];
$rutApoderado = $_POST["txt_rut_apoderado"];
$nombreApoderado = $_POST["txt_nombre_apoderado"];
$email = $_POST["txt_email"];
$contrasenna = $_POST["txt_contrasenna"];

$sqlgrabar = "INSERT INTO flomaschool_usuarios (Tipo, Rut, Nombre, Apellido, Email, Telefono, Cargo, Curso, Rut_Apoderado, Nombre_Apoderado, Asignatura, Contrasenna) values ('Student','$rut','$nombre','$apellido','$email', '', '', '$curso', '$rutApoderado', '$nombreApoderado', '','$contrasenna')";

$sqlgrabar1 = "INSERT INTO flomaschool_estudiantes (Rut, Nombre, Apellido, Curso, Rut_Apoderado, Nombre_Apoderado, Email, Contrasenna) values ('$rut','$nombre','$apellido','$curso','$rutApoderado','$nombreApoderado','$email','$contrasenna')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='student.php' </script>";
}
if (mysqli_query($conn, $sqlgrabar1)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='student.php' </script>";
}