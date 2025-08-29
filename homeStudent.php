<?php
session_start();
$rutActivo = $_SESSION['rutActivo'];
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
        .over {
            text-decoration: overline;
        }

        .contenedor {
            width: 100px;
            margin: 0 auto;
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
                <li role="presentation" class="active"><a href="homeStudent.php">&#127968;&nbsp;&nbsp; Resumen</a></li>
                <li role="presentation"><a href="Studentstudent.php">&#127891;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="Studenthorarios.php">&#128197;&nbsp;&nbsp; Horarios</a></li>
                <li role="presentation"><a href="Studentcompartir.php">&#128206;&nbsp;&nbsp; Compartir</a></li>
                <li role="presentation"><a href="Studentexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Studentprestamos.php">&#128391;&#65039;&nbsp;&nbsp; Préstamos</a></li>
            </ul>
        </div>
        <div class="container-fluid">
            <div style="float: left; width: 65%;">
                <div class="page-header">
                    <h3 class="all-tittles">Calificaciones</h3>
                </div>
                <table class="div-table" id="tablaCalificaciones">
                    <thead>
                        <tr class="div-table-row div-table-head">
                            <th class="div-table-cell">Asignatura</th>
                            <th class="div-table-cell">#1</th>
                            <th class="div-table-cell">#2</th>
                            <th class="div-table-cell">#3</th>
                            <th class="div-table-cell">#4</th>
                            <th class="div-table-cell"><span class="over">X</span><sub>1</sub></th>
                            <th class="div-table-cell">#5</th>
                            <th class="div-table-cell">#6</th>
                            <th class="div-table-cell">#7</th>
                            <th class="div-table-cell">#8</th>
                            <th class="div-table-cell"><span class="over">X</span><sub>2</sub></th>
                            <th class="div-table-cell"><span class="over">X</span><sub>total</sub>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                        while ($columna = mysqli_fetch_array($resultado)) {

                            if ($rutActivo == $columna['Rut']) {

                                $estudiante = $columna['Nombre'] . " " . $columna['Apellido'];

                                $sql = "SELECT * FROM flomaschool_calificacion ORDER BY Asignatura ASC";
                                $resultado1 = mysqli_query($conexion, $sql);
                                // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                while ($columna = mysqli_fetch_array($resultado1)) {

                                    if ($estudiante == $columna['alumno']) {
                                        ?>
                                        <tr class="div-table-row">
                                            <td class="div-table-cell"><?php echo $columna['asignatura']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota1']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota2']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota3']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota4']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['prom1']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota5']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota6']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota7']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['nota8']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['prom2']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['promfinal']; ?></td>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                        }
                        ?>

                    </tbody>
                </table>
            </div>
            <div style="float: right; width: 33%;">
                <div class="page-header">
                    <h3 class="all-tittles">Conducta</h3>
                </div>
                <table class="div-table">
                    <tr class="div-table-row div-table-head">
                        <td class="div-table-cell" style="width: 50%;">Positivas</td>
                        <td class="div-table-cell" style="width: 50%;">Negativas</td>
                    </tr>
                    <?php

                    include("conexion.php");

                    $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                    $resultado = mysqli_query($conexion, $sql);
                    // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                    while ($columna = mysqli_fetch_array($resultado)) {


                        if ($rutActivo == $columna['Rut']) {

                            ?>
                            <tr class="div-table-row">
                                <td class="div-table-cell"><?php echo $columna['positivas']; ?></td>
                                <td class="div-table-cell"><?php echo $columna['negativas']; ?></td>
                            </tr>
                            <?php
                        }
                    }

                    ?>
                </table>
                <div class="page-header">
                    <h3 class="all-tittles">Asistencia</h3>
                </div>
                <table class="div-table">
                    <tr class="div-table-row div-table-head">
                        <td class="div-table-cell" style="width: 25%;">Asistencias</td>
                        <td class="div-table-cell" style="width: 25%;">Inaisitencias</td>
                        <td class="div-table-cell" style="width: 25%;">Atrasos</td>
                    </tr>
                    <?php

                    include("conexion.php");

                    $sql = "SELECT * FROM flomaschool_estudiantes";
                    $resultado = mysqli_query($conexion, $sql);
                    // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                    while ($columna = mysqli_fetch_array($resultado)) {


                        if ($rutActivo == $columna['Rut']) {

                            ?>
                            <tr class="div-table-row">
                                <td class="div-table-cell"><?php echo $columna['asistencias']; ?></td>
                                <td class="div-table-cell"><?php echo $columna['inasistencias']; ?></td>
                                <td class="div-table-cell"><?php echo $columna['atrasos']; ?></td>
                            </tr>
                            <?php
                        }
                    }

                    ?>
                </table>
            </div>
        </div>
    </div>
</body>

</html>