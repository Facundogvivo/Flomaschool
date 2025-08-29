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
    <title>Flomaschoool</title>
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
                            <li><a href="flomaschool_asignaturas.php"><i class="zmdi">&#128278;</i>&nbsp;&nbsp;
                                    flomaschool_asignaturas</a>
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
                <li role="presentation"><a href="cursos.php">&#128196;&nbsp;&nbsp;Cursos</a></li>
                <li role="presentation"><a href="flomaschool_asignaturas.php">&#128278;&nbsp;&nbsp;Asignaturas</a></li>
                <li role="presentation" class="active"><a href="horarios.php">&#128197;&nbsp;&nbsp;Horarios</a></li>
                <li role="presentation"><a href="talleres.php">&#128692;&nbsp;&nbsp;Talleres</a></li>
                <li role="presentation"><a href="casino.php">&#127869;&#65039;&nbsp;&nbsp;Casino</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nuevo horario</li>
                        <li><a href="listhorarios.php">Horarios de cada curso</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar un nuevo horario</div>
                <form class="form-padding" action="main_horarios.php" method="post">

                    <div class="col-xs-12 col-sm-6">
                        <div class="group-material">
                            <span>Curso</span>
                            <select class="material-control tooltips-general" data-toggle="tooltip" data-placement="top"
                                title="Elige el curso" id="txt_curso" name="txt_curso">
                                <option value="" style="display:none;">Seleccionar</option>


                                <?php

                                include("conexion.php");
                                $sql = "SELECT * FROM flomaschool_cursos";
                                $resultado = mysqli_query($conexion, $sql);

                                // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                while ($columna = mysqli_fetch_array($resultado)) {
                                    ?>

                                    <option>
                                        <?php echo $columna['nivel'] . " " . $columna['ciclo'] . " " . $columna['seccion']; ?>
                                    </option>
                                    <?php
                                }

                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#128197;</i> &nbsp; Datos del horario</legend><br>
                        </div>
                        <table class="div-table">
                            <tr class="div-table-row div-table-head">
                                <td class="div-table-cell" style="width: 15%">Horas</td>
                                <td class="div-table-cell" style="width: 14%">Lunes</td>
                                <td class="div-table-cell" style="width: 14%">Martes</td>
                                <td class="div-table-cell" style="width: 14%">Miércoles</td>
                                <td class="div-table-cell" style="width: 14%">Jueves</td>
                                <td class="div-table-cell" style="width: 14%">Viernes</td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">08:15 - 08:30</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes1"
                                        name="txt_lunes1">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes1"
                                        name="txt_martes1">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles1"
                                        name="txt_miercoles1">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves1"
                                        name="txt_jueves1">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes1"
                                        name="txt_viernes1">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">08:30 - 09:10</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes2"
                                        name="txt_lunes2">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes2"
                                        name="txt_martes2">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles2"
                                        name="txt_miercoles2">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves2"
                                        name="txt_jueves2">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes2"
                                        name="txt_viernes2">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">09:10 - 09:50</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes3"
                                        name="txt_lunes3">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes3"
                                        name="txt_martes3">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles3"
                                        name="txt_miercoles3">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves3"
                                        name="txt_jueves3">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes3"
                                        name="txt_viernes3">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">09:50 - 10:10</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes4"
                                        name="txt_lunes4">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes4"
                                        name="txt_martes4">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles4"
                                        name="txt_miercoles4">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves4"
                                        name="txt_jueves4">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes4"
                                        name="txt_viernes4">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">10:10 - 10:50</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes5"
                                        name="txt_lunes5">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes5"
                                        name="txt_martes5">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles5"
                                        name="txt_miercoles5">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves5"
                                        name="txt_jueves5">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes5"
                                        name="txt_viernes5">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">10:50 - 11:30</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes6"
                                        name="txt_lunes6">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes6"
                                        name="txt_martes6">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles6"
                                        name="txt_miercoles6">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves6"
                                        name="txt_jueves6">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes6"
                                        name="txt_viernes6">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">11:30 - 11:50</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes7"
                                        name="txt_lunes7">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes7"
                                        name="txt_martes7">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles7"
                                        name="txt_miercoles7">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves7"
                                        name="txt_jueves7">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes7"
                                        name="txt_viernes7">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">11:50 - 12:30</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes8"
                                        name="txt_lunes8">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes8"
                                        name="txt_martes8">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles8"
                                        name="txt_miercoles8">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves8"
                                        name="txt_jueves8">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes8"
                                        name="txt_viernes8">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">12:30 - 13:10</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes9"
                                        name="txt_lunes9">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes9"
                                        name="txt_martes9">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles9"
                                        name="txt_miercoles9">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves9"
                                        name="txt_jueves9">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes9"
                                        name="txt_viernes9">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">13:10 - 13:50</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes10"
                                        name="txt_lunes10">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes10"
                                        name="txt_martes10">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles10"
                                        name="txt_miercoles10">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves10"
                                        name="txt_jueves10">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes10"
                                        name="txt_viernes10">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">13:50 - 14:30</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes11"
                                        name="txt_lunes11">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes11"
                                        name="txt_martes11">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles11"
                                        name="txt_miercoles11">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves11"
                                        name="txt_jueves11">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes11"
                                        name="txt_viernes11">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">14:30 - 15:10</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes12"
                                        name="txt_lunes12">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes12"
                                        name="txt_martes12">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles12"
                                        name="txt_miercoles12">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves12"
                                        name="txt_jueves12">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes12"
                                        name="txt_viernes12">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr class="div-table-row">
                                <td class="div-table-cell">15:10 - 15:50</td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_lunes13"
                                        name="txt_lunes13">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_martes13"
                                        name="txt_martes13">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_miercoles13"
                                        name="txt_miercoles13">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_jueves13"
                                        name="txt_jueves13">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="div-table-cell">
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige la asignatura" id="txt_viernes13"
                                        name="txt_viernes13">
                                        <option value="" style="display:none;">Seleccionar</option>
                                        <?php
                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_asignaturas ORDER BY asignatura ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>
                                            <option><?php echo $columna['asignatura']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                        </table>
                        <div class="col-xs-12">
                            <p class="text-center">
                                <button type="submit" class="btn btn-primary"><i class="zmdi">&#128190;</i> &nbsp;&nbsp;
                                    Guardar</button>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>