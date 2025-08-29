<?php

include("conexion.php");

$alumno = $_POST["txt_alumno"];
$fecha_conducta = $_POST["txt_fecha_conducta"];
$descripcion = $_POST["txt_descripcion"];


$sql = "SELECT * FROM estudiantes";
$resultado = mysqli_query($conexion, $sql);
while ($columna = mysqli_fetch_array($resultado)) {
	$rut = $columna[1];
	$nombre = $columna[2];
	$apellido = $columna[3];
	$curso = $columna[4];
	$enfermeria = $columna[14];

	echo "<script> alert('Ida a la enfermería registrada con exito: $enfermeria'); </script>";

	if ($alumno == $columna[2] . " " . $columna[3]) {

		$sqlgrabar1 = "INSERT INTO flomaschool_enfermeria ( Rut, Nombre, Apellido, Curso, Fecha, Motivo) values ( '$rut', '$nombre', '$apellido', '$curso','$fecha_conducta','$descripcion')";


		$enfermeria_updated = $enfermeria + 1;
		$sqlgrabar = "UPDATE flomaschool_estudiantes SET enfermeria='" . $enfermeria_updated . "'  WHERE Nombre='$nombre' AND Apellido= '$apellido'";

		echo "<script> alert('Ida a la enfermería registrada con exito: $alumno'); window.location='nursing.php' </script>";

		// Ejecutar la consulta
		if (mysqli_query($conexion, $sqlgrabar)) {
			echo "<script> alert('ida a la enfermería registrada con exito: $alumno'); window.location='nursing.php' </script>";
		} else {
			echo "Error al guardar los datos: " . mysqli_error($conexion);
		}
		// Ejecutar la consulta
		if (mysqli_query($conexion, $sqlgrabar1)) {
			echo "<script> alert('ida a la enfermería registrada con exito: $alumno'); window.location='nursing.php' </script>";
		} else {
			echo "Error al guardar los datos: " . mysqli_error($conexion);
		}
		// Cierra la conexión
		mysqli_close($conexion);

	}
}