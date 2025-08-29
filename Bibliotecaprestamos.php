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
        .borde {
            border-radius: 50px 50px 0 0;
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
                    <li><a href="homeBiblioteca.php"><i class="zmdi">&#128211;</i>&nbsp;&nbsp; Libros</a></li>
                    <li><a href="Bibliotecaprestamos.php"><i class="zmdi">&#128391;&#65039;</i>&nbsp;&nbsp;
                            Préstamos</a>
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
                <li role="presentation"><a href="homeBiblioteca.php">&#128211;&nbsp;&nbsp;Libros</a></li>
                <li role="presentation" class="active"><a
                        href="Bibliotecaprestamos.php">&#128391;&#65039;&nbsp;&nbsp;Préstamos</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nuevo préstamo</li>
                        <li><a href="Bibliotecalistprestamos.php">Listado de préstamos</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar un nuevo préstamo</div>
                <div class="form-padding">
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#128391;&#65039;</i> &nbsp; Datos del préstamo</legend><br>
                        </div>
                        <form method="POST" action="main_prestamos.php">
                            <div class="col-xs-12 col-sm-6">
                                <div class="group-material">
                                    <span>Alumno</span>
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige el alumno" id="txt_alumno" name="txt_alumno">
                                        <option value="" style="display:none;">Seleccionar</option>


                                        <?php

                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Apellido ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>

                                            <option><?php echo $columna['Nombre'] . " " . $columna['Apellido']; ?></option>
                                            <?php
                                        }

                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="group-material">
                                    <span>Libro</span>
                                    <select class="material-control tooltips-general" data-toggle="tooltip"
                                        data-placement="top" title="Elige el libro" id="txt_libro" name="txt_libro">
                                        <option value="" style="display:none;">Seleccionar</option>


                                        <?php

                                        include("conexion.php");
                                        $sql = "SELECT * FROM flomaschool_libros ORDER BY codigo ASC";
                                        $resultado = mysqli_query($conexion, $sql);
                                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                        while ($columna = mysqli_fetch_array($resultado)) {
                                            ?>

                                            <option><?php echo $columna['nombre']; ?></option>
                                            <?php
                                        }

                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="group-material">
                                    <span>Fecha préstamo</span>
                                    <input type="date" class="form-control" id="fecha_prestamo"
                                        name="txt_fecha_prestamo">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="group-material">
                                    <span>Fecha devolusión</span>
                                    <input type="date" class="form-control" id="fecha_devolusion"
                                        name="txt_fecha_devolusion">
                                </div>
                            </div>
                            <div class="col-xs-12">
                                <p class="text-center">
                                    <button type="submit" class="btn btn-primary"><i class="zmdi">&#128190;</i>
                                        &nbsp;&nbsp; Guardar</button>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>