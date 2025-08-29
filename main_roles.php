<?php

include("conexion.php");

$rol = $_POST["txt_rol"];

$sqlgrabar = "INSERT INTO flomaschool_roles (rol) values ('$rol')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Rol registrado con exito: $rol'); window.location='roles.php' </script>";
}
