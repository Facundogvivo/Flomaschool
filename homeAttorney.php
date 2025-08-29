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
                    <li><a href="homeAttorney.php"><i class="zmdi">&#127968;</i>&nbsp;&nbsp; Resumen</a></li>
                    <li><a href="Attorneystudent.php"><i class="zmdi">&#127891;</i>&nbsp;&nbsp; Estudiantes</a></li>
                    <li><a href="Attorneyhorarios.php"><i class="zmdi">&#128197;</i>&nbsp;&nbsp; Horarios</a></li>
                    <li><a href="Attorneytalleres.php"><i class="zmdi">&#128692;</i>&nbsp;&nbsp; Talleres</a></li>
                    <li><a href="Attorneycasino.php"><i class="zmdi">&#127869;&#65039;</i>&nbsp;&nbsp; Casino</a></li>
                    <li><a href="Attorneyexamen.php"><i class="zmdi">&#9999;&#65039;</i>&nbsp;&nbsp; Examen</a>
                    <li><a href="Attorneynoticias.php"><i class="zmdi">&#128240;</i>&nbsp;&nbsp; Noticias</a>
                    </li>
                    <li><a href="Attorneyeventos.php"><i class="zmdi">&#127881;</i>&nbsp;&nbsp; Eventos</a>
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
                <li role="presentation" class="active"><a href="homeAttorney.php">&#127968;&nbsp;&nbsp; Resumen</a></li>
                <li role="presentation"><a href="Attorneystudent.php">&#127891;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="Attorneyhorarios.php">&#128197;&nbsp;&nbsp; Horarios</a></li>
                <li role="presentation"><a href="Attorneytalleres.php">&#128692;&nbsp;&nbsp; Talleres</a></li>
                <li role="presentation"><a href="Attorneycasino.php">&#127869;&#65039;&nbsp;&nbsp; Casino</a></li>
                <li role="presentation"><a href="Attorneyexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Attorneynoticias.php">&#128240;&nbsp;&nbsp; Noticias</a></li>
                <li role="presentation"><a href="Attorneyeventos.php">&#127881;&nbsp;&nbsp; Eventos</a></li>
            </ul>
        </div>

        <div class="container-fluid">
            <div style="float: left; width: 65%;">
                <div class="page-header">
                    <h3 class="all-tittles">Información</h3>
                </div>
                <table class="div-table" id="tabla">
                    <thead>
                        <tr class="div-table-row div-table-head">
                            <th class="div-table-cell">Nombre</th>
                            <th class="div-table-cell">Apellido</th>
                            <th class="div-table-cell">Curso</th>
                            <th class="div-table-cell">Positivas</th>
                            <th class="div-table-cell">Negativas</th>
                            <th class="div-table-cell">Asistencias</th>
                            <th class="div-table-cell">Inasistencias</th>
                            <th class="div-table-cell">Atrasos</th>
                            <th class="div-table-cell">Enfermería</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                        while ($columna = mysqli_fetch_array($resultado)) {

                            if ($rutActivo == $columna['Rut_Apoderado']) {
                                ?>
                                <tr class="div-table-row">
                                    <td class="div-table-cell"><?php echo $columna['Nombre']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['Apellido']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['Curso']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['positivas']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['negativas']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['asistencias']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['inasistencias']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['atrasos']; ?></td>
                                    <td class="div-table-cell"><?php echo $columna['enfermeria']; ?></td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>

                <div class="page-header">
                    <h3 class="all-tittles">Calificaciones</h3>
                </div>
                <table class="div-table" id="tablaCalificaciones">
                    <thead>
                        <tr class="div-table-row div-table-head">
                            <th class="div-table-cell">Alumno</th>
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

                            if ($rutActivo == $columna['Rut_Apoderado']) {

                                $estudiante = $columna['Nombre'] . " " . $columna['Apellido'];

                                $sql = "SELECT * FROM flomaschool_calificacion ORDER BY Asignatura ASC";
                                $resultado1 = mysqli_query($conexion, $sql);
                                // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                while ($columna = mysqli_fetch_array($resultado1)) {

                                    if ($estudiante == $columna['alumno']) {
                                        ?>
                                        <tr class="div-table-row">
                                            <td class="div-table-cell"><?php echo $columna['alumno']; ?></td>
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
                <table class="div-table" id="tablaConducta">
                    <thead>
                        <tr class="div-table-row div-table-head">
                            <th class="div-table-cell">Nombre</th>
                            <th class="div-table-cell">Conducta</th>
                            <th class="div-table-cell">Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                        while ($columna = mysqli_fetch_array($resultado)) {

                            if ($rutActivo == $columna['Rut_Apoderado']) {

                                $estudiante = $columna['Nombre'] . " " . $columna['Apellido'];

                                $sql = "SELECT * FROM flomaschool_conducta";
                                $resultado1 = mysqli_query($conexion, $sql);
                                // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                while ($columna = mysqli_fetch_array($resultado1)) {

                                    if ($estudiante == $columna['Nombre'] . " " . $columna['Apellido']) {
                                        ?>
                                        <tr class="div-table-row">
                                            <td class="div-table-cell"><?php echo $columna['Nombre']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['Conducta']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['Descripcion']; ?></td>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <div class="page-header">
                    <h3 class="all-tittles">Enfermería</h3>
                </div>
                <table class="div-table" id="tablaEnfermeria">
                    <thead>
                        <tr class="div-table-row div-table-head">
                            <th class="div-table-cell">Nombre</th>
                            <th class="div-table-cell">Motivo</th>
                        </tr>
                    </thead>
                    <tbody><?php

                    include("conexion.php");
                    $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                    $resultado = mysqli_query($conexion, $sql);
                    // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                    while ($columna = mysqli_fetch_array($resultado)) {

                        if ($rutActivo == $columna['Rut_Apoderado']) {

                            $estudiante = $columna['Nombre'] . " " . $columna['Apellido'];

                            $sql = "SELECT * FROM flomaschool_enfermeria";
                            $resultado1 = mysqli_query($conexion, $sql);
                            // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                            while ($columna = mysqli_fetch_array($resultado1)) {

                                if ($estudiante == $columna['Nombre'] . " " . $columna['Apellido']) {
                                    ?>
                                        <tr class="div-table-row">
                                            <td class="div-table-cell"><?php echo $columna['Nombre']; ?></td>
                                            <td class="div-table-cell"><?php echo $columna['Motivo']; ?></td>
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
        </div>
    </div>
    <script>
        function sortTable(tableId) {
            var table = document.getElementById(tableId);
            var tbody = table.tBodies[0];
            var rows = Array.from(tbody.getElementsByTagName("tr"));

            // Separar los encabezados de las filas de datos
            var headers = rows.shift();

            // Ordenar las filas de datos basándose en la segunda columna (índice 1)
            rows.sort(function (a, b) {
                var nameA = a.getElementsByTagName("td")[1].textContent.toUpperCase();
                var nameB = b.getElementsByTagName("td")[1].textContent.toUpperCase();
                if (nameA < nameB) {
                    return -1;
                } else if (nameA > nameB) {
                    return 1;
                }
                return 0;
            });

            // Volver a agregar los encabezados a la tabla
            table.tHead.appendChild(headers);

            // Volver a agregar las filas de datos ordenadas a la tabla
            for (var i = 0; i < rows.length; i++) {
                tbody.appendChild(rows[i]);
            }
        }

    </script>
</body>

</html>