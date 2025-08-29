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
                    <li><a href="homeTeacher.php"><i class="zmdi">&#127894;&#65039;</i>&nbsp;&nbsp;
                            Calificación</a></li>
                    <li><a href="Teacherexamen.php"><i class="zmdi">&#9999;&#65039;</i>&nbsp;&nbsp; Examen</a></li>
                    <li><a href="Teachercompartir.php"><i class="zmdi">&#128206;</i>&nbsp;&nbsp; Compartir</a></li>
                    <li><a href="Teacherasistencia.php"><i class="zmdi">&#128467;&#65039;</i>&nbsp;&nbsp;Asistencia</a>
                    </li>
                    <li><a href="Teacherconducta.php"><i class="zmdi">&#128330;&#65039;</i>&nbsp;&nbsp; Conducta</a>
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
                <li role="presentation"><a href="homeTeacher.php">&#127894;&#65039;&nbsp;&nbsp; Calificación</a></li>
                <li role="presentation" class="active"><a href="Teacherexamen.php">&#9999;&#65039;&nbsp;&nbsp;
                        Examen</a></li>
                <li role="presentation"><a href="Teachercompartir.php">&#128206;&nbsp;&nbsp; Compartir</a></li>
                <li role="presentation"><a href="Teacherasistencia.php">&#128467;&#65039;&nbsp;&nbsp; Asistencia</a>
                </li>
                <li role="presentation"><a href="Teacherconducta.php">&#128330;&#65039;&nbsp;&nbsp; Conducta</a></li>
            </ul>
        </div>


        <div class="container-fluid" style="margin: 50px 0;">

        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nueva examen</li>
                        <li><a href="Teacherlistexamen.php">Listado de examenes</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar un nuevo examen</div>
                <form class="form-padding" action="main_examen.php" method="post">
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#9999;&#65039;</i> &nbsp; Datos del exámen</legend><br>
                        </div>
                        <div class="col-xs-12 col-sm-4">
                            <div class="group-material">
                                <span>Curso</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige el curso" id="txt_curso" name="txt_curso"
                                    onclick="cambiar()">
                                    <option value="" style="display:none;">Seleccionar</option>
                                    <?php
                                    include("conexion.php");
                                    $sql = "SELECT * FROM flomaschool_cursos";
                                    $resultado = mysqli_query($conexion, $sql);
                                    // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                    while ($columna = mysqli_fetch_array($resultado)) {
                                        ?>
                                        <option value="<?php echo $columna['id'] ?>">
                                            <?php echo $columna['nivel'] . " " . $columna['ciclo'] . " " . $columna['seccion']; ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-4">
                            <div class="group-material">
                                <span>Asignatura</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige la asignatura" id="txt_asignatura"
                                    name="txt_asignatura">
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
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-4">
                            <div class="group-material">
                                <span>Fecha</span>
                                <input type="date" class="form-control" id="fecha_examen" name="fecha_examen">
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12">
                            <div class="group-material">
                                <span>Unidades</span>
                                <textarea class="form-control" name="txt_unidades" id="txt_unidades" rows="10"
                                    cols="50"></textarea>
                            </div>
                        </div>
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