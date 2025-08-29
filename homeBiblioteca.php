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
                <li role="presentation" class="active"><a href="homeBiblioteca.php">&#128211;&nbsp;&nbsp;Libros</a></li>
                <li role="presentation"><a href="Bibliotecaprestamos.php">&#128391;&#65039;&nbsp;&nbsp;Préstamos</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nuevo libro</li>
                        <li><a href="Bibliotecalistlibros.php">Listado de libros</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar un nuevo libro</div>
                <div class="form-padding">
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#128211;</i> &nbsp; Datos del libro</legend><br>
                        </div>
                        <form method="POST" action="main_libros.php">
                            <div class="col-xs-12 col-sm-3">
                                <div class="group-material">
                                    <input type="text" class="material-control tooltips-general"
                                        placeholder="Escribir aquí el código del libro" required maxlength="70"
                                        data-toggle="tooltip" data-placement="top" title="Código del libro"
                                        id="txt_codigo" name="txt_codigo">
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>Código</label>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-3">
                                <div class="group-material">
                                    <input type="text" class="material-control tooltips-general"
                                        placeholder="Escribir aquí el nombre del libro" required maxlength="70"
                                        data-toggle="tooltip" data-placement="top" title="Nombre del libro"
                                        id="txt_nombre" name="txt_nombre" onchange="mostrarPalabra('txt_nombre');">
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>Nombre</label>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-3">
                                <div class="group-material">
                                    <input type="text" class="material-control tooltips-general"
                                        placeholder="Escribir aquí el nombre del autor del libro" required
                                        maxlength="70" data-toggle="tooltip" data-placement="top"
                                        title="Nombre del autor del libro" id="txt_autor" name="txt_autor"
                                        onchange="mostrarPalabra('txt_autor');">
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>Autor</label>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-3">
                                <div class="group-material">
                                    <input type="text" class="material-control tooltips-general"
                                        placeholder="Escribir aquí el nombre de la editorial del libro" required
                                        maxlength="70" data-toggle="tooltip" data-placement="top"
                                        title="Nombre de la editorial del libro" id="txt_editorial" name="txt_editorial"
                                        onchange="mostrarPalabra('txt_editorial');">
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>Editorial</label>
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