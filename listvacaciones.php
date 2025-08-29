<?php session_start();
$rutActivo = $_SESSION['rutActivo'];
if ($rutActivo == null || $rutActivo == "") {
    header("Location: index.php");
} ?>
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
        /* Estilos para el calendario */
        #calendar {
            font-family: Arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #calendar th {
            background-color: #f2f2f2;
        }

        #calendar th,
        #calendar td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        #calendar td.vacation {
            background-color: #ccffcc;
            /* Color de fondo para los días de vacaciones */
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
                    <li><a href="home.php"><i class="zmdi">&#127968;</i>&nbsp;&nbsp; Inicio</a></li>
                    <li><a href="admin.php"><i class="zmdi"> &#128373;&#65039;</i>&nbsp;&nbsp; Administrador</a></li>
                    <li><a href="student.php"><i class="zmdi">&#127891;</i>&nbsp;&nbsp; Estudiante</a></li>
                    <li><a href="attorney.php"><i class="zmdi">&#129490;</i>&nbsp;&nbsp; Apoderado</a></li>
                    <li><a href="teacher.php"><i class="zmdi">&#128188;</i>&nbsp;&nbsp; Docente</a></li>
                    <li><a href="personal.php"><i class="zmdi">&#128224;</i>&nbsp;&nbsp; Personal
                            administrativo</a></li>
                    <li><a href="user.php"><i class="zmdi">&#128106;</i>&nbsp;&nbsp; Usuario</a></li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#127979;</i>&nbsp;&nbsp; Académico
                            <i class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i>
                        </div>
                        <ul class="list-unstyled">
                            <li><a href="cursos.php"><i class="zmdi">&#128196;</i>&nbsp;&nbsp; Cursos</a></li>
                            <li><a href="asignaturas.php"><i class="zmdi">&#128278;</i>&nbsp;&nbsp; Asignaturas</a>
                            </li>
                            <li><a href="horarios.php"><i class="zmdi">&#128197;</i>&nbsp;&nbsp; Horarios</a></li>
                            <li><a href="talleres.php"><i class="zmdi">&#128692;</i>&nbsp;&nbsp; Talleres</a></li>
                            <li><a href="casino.php"><i class="zmdi">&#127869;&#65039;</i>&nbsp;&nbsp; Casino</a></li>
                        </ul>
                    </li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#129336;</i>&nbsp;&nbsp;
                            Bienestar <i class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i></div>
                        <ul class="list-unstyled">
                            <li><a href="asistencia_estudiantes.php"><i class="zmdi">&#128467;&#65039;</i>&nbsp;&nbsp;
                                    Asistencia del estudiante</a></li>
                            <li><a href="asistencia_docentes.php"><i class="zmdi">&#128198;</i>&nbsp;&nbsp; Asistencia
                                    del
                                    docente</a>
                            </li>
                            <li><a href="conducta.php"><i class="zmdi">&#128330;&#65039;</i>&nbsp;&nbsp; Conducta</a>
                            </li>
                            <li><a href="nursing.php"><i class="zmdi">&#129657;</i>&nbsp;&nbsp; Enfermería</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#10002;&#65039;</i>&nbsp;&nbsp; Evaluaciones
                            <i class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i>
                        </div>
                        <ul class="list-unstyled">
                            <li><a href="examen.php"><i class="zmdi">&#9999;&#65039;</i>&nbsp;&nbsp; Examen</a></li>
                            <li><a href="calificacion.php"><i class="zmdi">&#127894;&#65039;</i>&nbsp;&nbsp;
                                    Calificación</a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="compartir.php"><i class="zmdi">&#128206;</i>&nbsp;&nbsp; Compartir</a></li>
                    <li><a href="correo.php"><i class="zmdi">&#9993;&#65039;</i>&nbsp;&nbsp; Correo</a></li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#128218;</i>&nbsp;&nbsp; Biblioteca <i
                                class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i></div>
                        <ul class="list-unstyled">
                            <li><a href="libros.php"><i class="zmdi">&#128211;</i>&nbsp;&nbsp; Libros</a></li>
                            <li><a href="prestamos.php"><i class="zmdi">&#128391;&#65039;</i>&nbsp;&nbsp; Préstamos</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#128227;</i>&nbsp;&nbsp; Anuncios <i
                                class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i></div>
                        <ul class="list-unstyled">
                            <li><a href="noticias.php"><i class="zmdi">&#128240;</i>&nbsp;&nbsp; Noticias</a>
                            </li>
                            <li><a href="eventos.php"><i class="zmdi">&#127881;</i>&nbsp;&nbsp; Eventos</a>
                            </li>
                            <li><a href="vacaciones.php"><i class="zmdi">&#128083;</i>&nbsp;&nbsp; Vacaciones</a>
                            </li>
                            <li><a href="licencias.php"><i class="zmdi">&#129658;</i>&nbsp;&nbsp; Licencias</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="dropdown-menu-button"><i class="zmdi">&#9881;&#65039;</i>&nbsp;&nbsp; Ajustes <i
                                class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i></div>
                        <ul class="list-unstyled">
                            <li><a href="roles.php"><i class="zmdi">&#9889;</i>&nbsp;&nbsp; Roles</a>
                            </li>
                        </ul>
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
                <li role="presentation"><a href="noticias.php">&#128240;&nbsp;&nbsp;Noticias</a></li>
                <li role="presentation"><a href="eventos.php">&#127881;&nbsp;&nbsp;Eventos</a></li>
                <li role="presentation" class="active"><a href="vacaciones.php">&#128083;&nbsp;&nbsp;Vacaciones</a></li>
                <li role="presentation"><a href="licencias.php">&#129658;&nbsp;&nbsp;Licencias</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li><a href="vacaciones.php">Nuevas vacaciones</a></li>
                        <li class="active">Listado de vacaciones</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="col-xs-12 col-sm-6">
                <h2 class="text-center all-tittles">Calendiario de vacaciones</h2>
                <div id="calendar"></div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var calendar = document.getElementById('calendar');
                        var today = new Date();
                        var year = today.getFullYear();
                        var month = today.getMonth() + 1; // Los meses en JavaScript van de 0 a 11

                        // Obtener datos de vacaciones usando PHP
                        var url = 'get_vacations.php';
                        var params = 'year=' + year + '&month=' + month;
                        var xhr = new XMLHttpRequest();
                        xhr.open('GET', url + '?' + params, true);
                        xhr.onreadystatechange = function () {
                            if (xhr.readyState == 4 && xhr.status == 200) {
                                var vacations = JSON.parse(xhr.responseText);

                                // Crear el calendario
                                var calendarHTML = '<table id="calendar">';
                                calendarHTML += '<tr><th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th><th>Dom</th></tr>';
                                var date = new Date(year, month - 1, 1);
                                var firstDayOfWeek = (date.getDay() + 6) % 7; // Ajuste para que el lunes sea el primer día
                                var daysInMonth = new Date(year, month, 0).getDate();
                                var dayOfWeek = firstDayOfWeek;

                                calendarHTML += '<tr>';
                                for (var i = 0; i < firstDayOfWeek; i++) {
                                    calendarHTML += '<td></td>';
                                }

                                for (var day = 1; day <= daysInMonth; day++) {
                                    var className = vacations.includes(day) ? 'vacation' : '';
                                    calendarHTML += '<td class="' + className + '">' + day + '</td>';
                                    if (dayOfWeek === 6 && day !== daysInMonth) { // Si es domingo y no es el último día del mes
                                        calendarHTML += '</tr><tr>';
                                        dayOfWeek = 0; // Reiniciar el conteo de los días de la semana
                                    } else {
                                        dayOfWeek++;
                                    }
                                }

                                calendarHTML += '</tr></table>';
                                calendar.innerHTML = calendarHTML;
                            }
                        };
                        xhr.send();
                    });

                </script>
            </div>
            <div class="col-xs-12 col-sm-6">
                <h2 class="text-center all-tittles">listado de docentes</h2>

                <div style="overflow-x: auto; overflow-y: auto; height: 300px;">
                    <table class="div-table">
                        <tr class="div-table-row div-table-head">
                            <td class="div-table-cell">Nombre</td>
                            <td class="div-table-cell">Fecha comienzo</td>
                            <td class="div-table-cell">Fecha término</td>
                        </tr>
                        <?php

                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_vacaciones ORDER BY fecha_comienzo ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                        while ($columna = mysqli_fetch_array($resultado)) {


                            ?>
                            <tr class="div-table-row">
                                <td class="div-table-cell"><?php echo $columna['nombre']; ?></td>
                                <td class="div-table-cell"><?php echo $columna['fecha_comienzo']; ?></td>
                                <td class="div-table-cell"><?php echo $columna['fecha_termino']; ?></td>
                            </tr>
                            <?php
                        }

                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>