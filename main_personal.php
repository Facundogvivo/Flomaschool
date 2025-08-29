<?php

include("conexion.php");

$rut = $_POST["txt_rut"];
$nombre = $_POST["txt_nombre"];
$apellido = $_POST["txt_apellido"];
$telefono = $_POST["txt_telefono"];
$email = $_POST["txt_email"];
$cargo = $_POST["txt_cargo"];
$contrasenna = $_POST["txt_contrasenna"];

$sqlgrabar = "INSERT INTO flomaschool_usuarios (tipo, rut, nombre, apellido, email, telefono, cargo, curso, rut_Apoderado, Nombre_Apoderado, asignatura, contrasenna) values ('Personal','$rut','$nombre','$apellido','$email', '$telefono', '$cargo', '', '', '', '','$contrasenna')";

$sqlgrabar1 = "INSERT INTO flomaschool_personal (rut, nombre, apellido, telefono, email, cargo, contrasenna) values ('$rut','$nombre','$apellido','$telefono','$email', '$cargo','$contrasenna')";


if (mysqli_query($conn, $sqlgrabar1)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='personal.php' </script>";
}
if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='personal.php' </script>";
}
