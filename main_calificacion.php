<?php
// Aquí deberías tener la conexión a la base de datos establecida
include("conexion.php");

// Obtener datos del formulario
$alumno = $_POST['txt_alumno_1'];
$curso = $_POST['txt_curso_1'];
$asignatura = $_POST['txt_asignatura_1'];
$examen = $_POST['txt_examen_1'];
$nota = $_POST['txt_nota_1'];

// Verificar si el alumno ya existe en la tabla
$sql_buscar_alumno = "SELECT COUNT(*) as count FROM flomaschool_calificacion WHERE alumno = '$alumno' AND asignatura = '$asignatura'";
$result_buscar_alumno = mysqli_query($conn, $sql_buscar_alumno);
$row = mysqli_fetch_assoc($result_buscar_alumno);
$count = $row['count'];

// Si el alumno no existe, insertar una nueva fila
if ($count == 0) {
    $sql_insert_alumno = "INSERT INTO flomaschool_calificacion (alumno, curso, asignatura) VALUES ('$alumno', '$curso', '$asignatura')";
    mysqli_query($conn, $sql_insert_alumno);
}

// Insertar la nota en la tabla
switch ($examen) {
    case "#1":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota1 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#2":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota2 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#3":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota3 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#4":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota4 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#5":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota5 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#6":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota6 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#7":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota7 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
    case "#8":
        $sqlgrabar = "UPDATE flomaschool_calificacion SET nota8 = '$nota' WHERE alumno = '$alumno' AND curso = '$curso' AND asignatura = '$asignatura'";
        break;
}

// Ejecutar la consulta SQL
if (mysqli_query($conn, $sqlgrabar)) {
    echo "<script> alert('Calificación registrada con éxito: $alumno'); window.location='calificacion.php' </script>";
} else {
    echo "Error: " . $sqlgrabar . "<br>" . mysqli_error($conn);
}

// Cerrar la conexión a la base de datos
mysqli_close($conn);
