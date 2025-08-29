<?php

include("conexion.php");

$codigo = $_POST["txt_codigo"];
$nombre = $_POST["txt_nombre"];
$autor = $_POST["txt_autor"];
$editorial = $_POST["txt_editorial"];

$sqlgrabar = "INSERT INTO flomaschool_libros (codigo, nombre, autor, editorial) values ('$codigo','$nombre','$autor','$editorial')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Libro registrado con exito: $nombre'); window.location='libros.php' </script>";
}
