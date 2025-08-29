<?php

include("conexion.php");

$rut = $_POST["txt_rut"];
$contrasenna = $_POST["txt_contrasenna"];
$tipo = $_POST["txt_tipo"];

session_start();
$_SESSION['rutActivo'] = $rut;

$query = mysqli_query($conn, "SELECT * FROM flomaschool_usuarios WHERE rut = '$rut' AND contrasenna='$contrasenna' AND tipo='$tipo'");

$nr = mysqli_num_rows($query);
if ($nr == 1) {
	while ($usuarios = mysqli_fetch_array($query)) {
		$nombre = $usuarios['Nombre'];
		$apellido = $usuarios['Apellido'];
		$rut = $usuarios['Rut'];
		$email = $usuarios['Email'];
		$curso = $usuarios['Curso'];
		$cargo = $usuarios['Cargo'];

		echo "<script>
			switch ('" . $tipo . "') {
				case 'Admin':
					window.location='home.php';
				  break;
				case 'Attorney':
					window.location='homeAttorney.php';
					break;
				case 'Teacher':
					window.location='homeTeacher.php';
					break;
				case 'Student':
					window.location='homeStudent.php';
					break;
				case 'Personal':
					switch ('" . $cargo . "') {
						case 'Secretaria':
							window.location='homeSecretaria.php';
						  break;
						case 'Enfermeria':
							window.location='homeEnfermeria.php';
							break;
						case 'Bibliotecaria':
							window.location='homeBiblioteca.php';
							break;
						
						default:
							  alert('Algo salio mal sobre el personal');
							  break;
					}
					break;
				default:
				  	alert('Algo salio mal');
				  	break;
			}
			
			</script>";

	}

} else {
	echo "<script> alert('Usuario no existe');window.location='index.php'; </script>";
}
