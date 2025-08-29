<?php
include("conexion.php");
// Verifica si se ha enviado un archivo
if (isset($_FILES['txt_subir_archivo'])) {
    $file_name = $_FILES['txt_subir_archivo']['name'];
    $file_tmp = $_FILES['txt_subir_archivo']['tmp_name'];
    $file_type = $_FILES['txt_subir_archivo']['type'];

    // Mueve el archivo a una ubicación permanente
    $uploads_dir = 'archivos';
    move_uploaded_file($file_tmp, "$uploads_dir/$file_name");

    // Guarda la ruta del archivo en una variable
    $archivo_ruta = "$uploads_dir/$file_name";


    // Guarda los datos en la tabla compartir
    $curso = $_POST['txt_curso_1'];
    $asignatura = $_POST['txt_asignatura_1'];

    // Conexión a la base de datos
    include("conexion.php");

    // Query para insertar los datos en la tabla
    $sql = "INSERT INTO flomaschool_compartir (curso, asignatura, subir) VALUES ('$curso', '$asignatura', '$archivo_ruta')";

    // Ejecutar la consulta
    if (mysqli_query($conexion, $sql)) {
        echo "<script> alert('Archivo registrado con exito: $file_name'); window.location='compartir.php' </script>";
    } else {
        echo "Error al guardar los datos: " . mysqli_error($conexion);
    }

    // Cierra la conexión
    mysqli_close($conexion);

}
