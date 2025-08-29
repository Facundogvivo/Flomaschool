<?php

include("conexion.php");

$rut = $_POST["txt_rut"];
$nombre = $_POST["txt_nombre"];
$apellido = $_POST["txt_apellido"];
$telefono = $_POST["txt_telefono"];
$email = $_POST["txt_email"];
$curso = $_POST["txt_curso"];
$asignatura = $_POST["txt_asignatura"];
$contrasenna = $_POST["txt_contrasenna"];

$sqlgrabar = "INSERT INTO flomaschool_usuarios (tipo, rut, nombre, apellido, email, telefono, cargo, curso, rut_Apoderado, Nombre_Apoderado, asignatura, contrasenna) values ('Teacher','$rut','$nombre','$apellido','$email', '$telefono', '', '$curso', '', '', '$asignatura','$contrasenna')";

$sqlgrabar1 = "INSERT INTO flomaschool_docentes (rut, nombre, apellido, telefono, email, curso, Asignatura, contrasenna) values ('$rut','$nombre','$apellido','$telefono','$email','$curso','$asignatura','$contrasenna')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='teacher.php' </script>";
}
if (mysqli_query($conn, $sqlgrabar1)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='teacher.php' </script>";
}
