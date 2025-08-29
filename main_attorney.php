<?php

include("conexion.php");

$rut = $_POST["txt_rut"];
$nombre = $_POST["txt_nombre"];
$apellido = $_POST["txt_apellido"];
$telefono = $_POST["txt_telefono"];
$email = $_POST["txt_email"];
$contrasenna = $_POST["txt_contrasenna"];

$sqlgrabar = "INSERT INTO flomaschool_usuarios (tipo, rut, nombre, apellido, email, telefono, cargo, curso, rut_Apoderado, Nombre_Apoderado,  asignatura, contrasenna) values ('Attorney','$rut','$nombre','$apellido','$email', '$telefono', '', '', '', '', '','$contrasenna')";

$sqlgrabar1 = "INSERT INTO flomaschool_apoderados (rut, nombre, apellido, telefono, email, contrasenna) values ('$rut','$nombre','$apellido','$telefono','$email','$contrasenna')";



if (mysqli_query($conn, $sqlgrabar1)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='attorney.php' </script>";
}
if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Usuario registrado con exito: $nombre $apellido'); window.location='attorney.php' </script>";
}
