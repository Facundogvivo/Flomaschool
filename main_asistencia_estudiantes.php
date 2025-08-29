<?php

include("conexion.php");

$alumno = $_POST["txt_alumno"];
$conducta = $_POST["txt_asistencia"];
$fecha_asistencia = $_POST["fecha_asistencia"];


while ($columna = mysqli_fetch_array($resultadoStudent)) {
	$nombre = $columna[2];
	$apellido = $columna[3];
	$asistencia = $columna[12];
	$inasistenica = $columna[13];
	$atrasos = $columna[14];

	if ($alumno == $columna[2] . " " . $columna[3]) {


		$sqlgrabar = "INSERT INTO flomaschool_asistencia_estudiantes (Alumno, Conducta, Fecha) values ('$alumno','$conducta','$fecha_asistencia')";

		if (mysqli_query($conn, $sqlgrabar)) {
			echo "<script> alert('Asistencia registrada con exito: $nombre $apellido'); window.location='asistencia_estudiantes.php' </script>";
		}

		switch ($conducta) {
			case "asistencia":

				$sqlgrabar1 = "UPDATE flomaschool_estudiantes SET asistencias=' . $asistencia . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Asistencia registrada con exito: $conducta'); window.location='asistencia_estudiantes.php' </script>";
				}
				break;
			case "inasistencia":

				$sqlgrabar1 = "UPDATE flomaschool_estudiantes SET inasistencias=' . $inasistencia . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Inasistencia registrada con exito: $conducta'); window.location='asistencia_estudiantes.php' </script>";
				}
				break;
			case "atraso":

				$sqlgrabar1 = "UPDATE flomaschool_estudiantes SET atrasos=' . $atrasos . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Atraso registrado con exito: $conducta'); window.location='asistencia_estudiantes.php' </script>";
				}
				break;
		}

	}

}
