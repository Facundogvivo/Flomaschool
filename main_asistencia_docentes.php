<?php

include("conexion.php");

$docente = $_POST["txt_docente"];
$conducta = $_POST["txt_asistencia"];
$fecha_asistencia = $_POST["fecha_asistencia"];


while ($columna = mysqli_fetch_array($resultadoTeacher)) {
	$nombre = $columna[2];
	$apellido = $columna[3];
	$asistencia = $columna[12];
	$inasistenica = $columna[13];
	$atrasos = $columna[14];

	if ($docente == $columna[2] . " " . $columna[3]) {

		switch ($conducta) {
			case "asistencia":

				$sqlgrabar1 = "UPDATE flomaschool_docentes SET asistencias=' . $asistencia . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Asistencia registrada con exito: $docente'); window.location='asistencia_docentes.php' </script>";
				}
				break;
			case "inasistencia":

				$sqlgrabar1 = "UPDATE flomaschool_docentes SET inasistencias=' . $inasistencia . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Inasistencia registrada con exito: $docente'); window.location='asistencia_docentes.php' </script>";
				}
				break;
			case "atraso":

				$sqlgrabar1 = "UPDATE flomaschool_docentes SET atrasos=' . $atrasos . '+ 1    WHERE Nombre='$nombre' AND Apellido= '$apellido'";

				if (mysqli_query($conn, $sqlgrabar1)) {
					echo "<script> alert('Atraso registrado con exito: $docente'); window.location='asistencia_docentes.php' </script>";
				}
				break;
		}

	}

}
