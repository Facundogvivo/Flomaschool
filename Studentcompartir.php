<?php
session_start();
$rutActivo = $_SESSION['rutActivo'];
if ($rutActivo == null || $rutActivo == "") {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>Flomaschool</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="Shortcut Icon" type="image/x-icon" href="assets/icons/flomas.ico" />
    <script src="js/sweet-alert.min.js"></script>
    <link rel="stylesheet" href="css/sweet-alert.css">
    <link rel="stylesheet" href="css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <script>window.jQuery || document.write('<script src="js/jquery-1.11.2.min.js"><\/script>')</script>
    <script src="js/modernizr.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/main.js"></script>
    <style>
        .card {
            border: 2px solid #007bff;
            /* Borde azul */
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.3);
            /* Sombra */
            border-radius: 10px;
            margin-bottom: 20px;
            padding: 10px;
        }

        .card-title {
            display: flex;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            height: 50px;
        }

        .flex-container {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <div class="navbar-lateral full-reset">
        <div class="visible-xs font-movile-menu mobile-menu-button"></div>
        <div class="full-reset container-menu-movile nav-lateral-scroll">
            <div class="logo full-reset all-tittles">
                <i class="visible-xs zmdi zmdi-close pull-left mobile-menu-button"
                    style="line-height: 55px; cursor: pointer; padding: 0 10px; margin-left: 7px;"></i>
                Flomaschool
            </div>
            <div class="nav-lateral-divider full-reset"></div>
            <div class="full-reset" style="padding: 10px 0; color:#fff;">
                <figure>
                    <img src="assets/img/flomas.jpg" alt="Biblioteca" class="img-responsive center-box"
                        style="border-radius: 30%;">
                </figure>
                <span class="all-tittles">

                </span>
            </div>
            <div class="nav-lateral-divider full-reset"></div>
            <div class="full-reset nav-lateral-list-menu">
                <ul class="list-unstyled">
                    <li><a href="homeStudent.php"><i class="zmdi">&#127968;</i>&nbsp;&nbsp; Resumen</a></li>
                    <li><a href="Studentstudent.php"><i class="zmdi">&#127891;</i>&nbsp;&nbsp; Estudiantes</a></li>
                    <li><a href="Studenthorarios.php"><i class="zmdi">&#128197;</i>&nbsp;&nbsp; Horarios</a></li>
                    <li><a href="Studentcompartir.php"><i class="zmdi">&#128206;</i>&nbsp;&nbsp; Compartir</a></li>
                    <li><a href="Studentexamen.php"><i class="zmdi">&#9999;&#65039;</i>&nbsp;&nbsp; Examen</a></li>
                    <li><a href="Studentprestamos.php"><i class="zmdi">&#128391;&#65039;</i>&nbsp;&nbsp; Préstamos</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="content-page-container full-reset custom-scroll-containers">
        <nav class="navbar-user-top full-reset">
            <ul class="list-unstyled full-reset">

                <li class="tooltips-general exit-system-button" data-href="index.php" data-placement="bottom"
                    title="Salir del sistema">
                    <i class="zmdi">&#128682;</i>
                </li>
                <li class="mobile-menu-button visible-xs" style="float: left !important;">
                    <i class="zmdi zmdi-menu"></i>
                </li>
                <li class="desktop-menu-button hidden-xs" style="float: left !important;">
                    <i class="zmdi zmdi-swap"></i>
                </li>
                <li style="color:#fff; cursor:default;">
                    <span class="all-tittles">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios";
                        $resultado = mysqli_query($conexion, $sql);
                        while ($columna1 = mysqli_fetch_array($resultado)) {
                            if ($rutActivo == $columna1['Rut']) {
                                echo $columna1['Nombre'] . " " . $columna1['Apellido'] . " ";
                            }
                        }
                        ?>
                    </span>
                </li>
            </ul>
        </nav>
        <div class="container">
            <div class="page-header">
            </div>
        </div>
        <div class="container-fluid">
            <ul class="nav nav-tabs nav-justified" style="font-size: 17px;">
                <li role="presentation"><a href="homeStudent.php">&#127968;&nbsp;&nbsp; Resumen</a></li>
                <li role="presentation"><a href="Studentstudent.php">&#127891;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="Studenthorarios.php">&#128197;&nbsp;&nbsp; Horarios</a></li>
                <li role="presentation" class="active"><a href="Studentcompartir.php">&#128206;&nbsp;&nbsp;
                        Compartir</a></li>
                <li role="presentation"><a href="Studentexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Studentprestamos.php">&#128391;&#65039;&nbsp;&nbsp; Préstamos</a></li>
            </ul>
        </div>
        <div class="container">
            <div class="page-header">
            </div>
        </div>

        <div class="container-fluid">

            <?php

            include("conexion.php");
            $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Apellido ASC";
            $resultado = mysqli_query($conexion, $sql);

            while ($columna = mysqli_fetch_array($resultado)) {

                if ($rutActivo == $columna['Rut']) {
                    $curso = $columna['Curso'];

                    $resultado1 = mysqli_query($conexion, $sql);
                    include("conexion.php");
                    $sql = "SELECT * FROM flomaschool_compartir";
                    $resultado = mysqli_query($conexion, $sql);
                    $estudiantes = 0;
                    while ($columna = mysqli_fetch_array($resultado)) {
                        if ($columna[1] === $curso) {
                            // Crea una card por cada fila
                            echo '<div class="col-md-4">';
                            echo '<div class="card h-100">';
                            echo '<div class="card-body">';

                            echo '<p class="card-text">';
                            echo '<div class="flex-container">';
                            echo '<span>Asignatura:</span>';
                            echo '<span>' . $columna["asignatura"] . '</span>';
                            echo '</div>';
                            echo '</p>';
                            echo '<br>';
                            echo '<p class="card-text">';
                            echo '<div class="flex-container" style="text-align: center;">'; // Centrar el contenido del div
            
                            $archivo = $columna["subir"];

                            // Obtener el tipo MIME del archivo
                            $tipo_mime = mime_content_type($archivo);

                            if (substr($tipo_mime, 0, 5) === 'image') {
                                // Es una imagen
                                echo '<img src="' . $archivo . '" alt="Imagen" style="width: 80%; height: 20vw; display: block; margin: 0 auto;" />';
                            } elseif ($tipo_mime === 'application/pdf') {
                                // Es un PDF
                                echo '<embed src="' . $archivo . '" type="application/pdf" width: 80%; height: 50vw;" />';
                            } elseif (substr($tipo_mime, 0, 5) === 'video') {
                                // Es un video
                                echo '<video width: 80%; height: 50vw; controls>';
                                echo '<source src="' . $archivo . '" type="' . $tipo_mime . '">';
                                echo 'Tu navegador no soporta el elemento de video.';
                                echo '</video>';
                            } else {
                                // Otro tipo de archivo, podrías mostrar un mensaje de error o manejarlo según sea necesario
                                echo 'Tipo de archivo no soportado.';
                            }

                            echo '</div>';
                            echo '<br>';
                            echo '<a href="' . $columna["subir"] . '" download><button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;"><i class="zmdi">&#x1f4e5;</i> &nbsp;&nbsp; Descargar</button></a>';
                            echo '</p>';


                            // Añade más campos según los datos que quieras mostrar
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }

                    }
                }
            }
            ?>
            </table>
        </div>
    </div>
</body>

</html>