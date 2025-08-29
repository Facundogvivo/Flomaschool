<?php

include("conexion.php");

$alumno = $_POST["txt_alumno"];
$conducta = $_POST["txt_conducta"];
$fecha_conducta = $_POST["txt_fecha_conducta"];
$descripcion = $_POST["txt_descripcion"];

$sql = "SELECT * FROM flomaschool_estudiantes";
$resultado = mysqli_query($conexion, $sql);

while ($columna = mysqli_fetch_array($resultado)) {
	$rut = $columna[1];
	$nombre = $columna[2];
	$apellido = $columna[3];
	$curso = $columna[4];
	$positivas = $columna[9];
	$negativas = $columna[10];

	if ($alumno == $columna[2] . " " . $columna[3]) {

		if ($conducta == "positiva") {

			$sqlgrabar1 = "INSERT INTO flomaschool_conducta (Rut, Nombre, Apellido, Curso, Conducta, Fecha, Descripcion) values ( '$rut', '$nombre', '$apellido', '$curso', '$conducta','$fecha_conducta','$descripcion')";


			$positivas_updated = $positivas + 1;
			$sqlgrabar = "UPDATE flomaschool_estudiantes SET positivas='" . $positivas_updated . "'  WHERE Nombre='$nombre' AND Apellido= '$apellido'";


		} else {

			$sqlgrabar1 = "INSERT INTO flomaschool_conducta (Rut, Nombre, Apellido, Curso, Conducta, Fecha, Descripcion) values ( '$rut', '$nombre', '$apellido', '$curso', '$conducta','$fecha_conducta','$descripcion')";

			$negativas_updated = $negativas + 1;
			$sqlgrabar = "UPDATE flomaschool_estudiantes SET negativas='" . $negativas_updated . "'  WHERE Nombre='$nombre' AND Apellido= '$apellido'";


		}
		// Ejecutar la consulta
		if (mysqli_query($conexion, $sqlgrabar)) {
			echo "<script> alert('Conducta registrado con exito: $alumno'); window.location='conducta.php' </script>";
		} else {
			echo "Error al guardar los datos: " . mysqli_error($conexion);
		}
		// Ejecutar la consulta
		if (mysqli_query($conexion, $sqlgrabar1)) {
			echo "<script> alert('Conducta registrado con exito: $alumno'); window.location='conducta.php' </script>";
		} else {
			echo "Error al guardar los datos: " . mysqli_error($conexion);
		}
		// Cierra la conexión
		mysqli_close($conexion);
	}



}