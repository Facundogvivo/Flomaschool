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
                <li role="presentation" class="active"><a href="Studenthorarios.php">&#128197;&nbsp;&nbsp; Horarios</a>
                </li>
                <li role="presentation"><a href="Studentcompartir.php">&#128206;&nbsp;&nbsp; Compartir</a></li>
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

            echo "<h2 class='text-center all-tittles' id='titulo'>Horario</h2>
                <table class='div-table'>
                <tr class='div-table-row div-table-head'>
                <td class='div-table-cell' style='width: 15%'>Horas</td>
                    <td class='div-table-cell' style='width: 17%'>Lunes</td>
                    <td class='div-table-cell' style='width: 17%'>Martes</td>
                    <td class='div-table-cell' style='width: 17%'>Miércoles</td>
                    <td class='div-table-cell' style='width: 17%'>Jueves</td>
                    <td class='div-table-cell' style='width: 17%'>Viernes</td>
                </tr>";


            include("conexion.php");
            $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Apellido ASC";
            $resultado = mysqli_query($conexion, $sql);

            while ($columna = mysqli_fetch_array($resultado)) {

                if ($rutActivo == $columna['Rut']) {
                    $curso = $columna['Curso'];

                    $sql1 = "SELECT * FROM flomaschool_horarios";

                    $resultado1 = mysqli_query($conexion, $sql1);

                    while ($columna1 = mysqli_fetch_array($resultado1)) {

                        if ($columna1['curso'] == $curso) {

                            // Procesa la fila obtenida en $columna
                            echo "<tr class='div-table-row'>
                                <td class='div-table-cell'>{$columna1['hora']}</td>
                                <td class='div-table-cell'>{$columna1['lunes']}</td>
                                <td class='div-table-cell'>{$columna1['martes']}</td>
                                <td class='div-table-cell'>{$columna1['miercoles']}</td>
                                <td class='div-table-cell'>{$columna1['jueves']}</td>
                                <td class='div-table-cell'>{$columna1['viernes']}</td>
                            </tr>";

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