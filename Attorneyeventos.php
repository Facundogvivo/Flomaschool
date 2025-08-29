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
                    <li><a href="homeAttorney.php"><i class="zmdi">&#127968;</i>&nbsp;&nbsp; Resumen</a></li>
                    <li><a href="Attorneystudent.php"><i class="zmdi">&#127891;</i>&nbsp;&nbsp; Estudiante</a></li>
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
                <li role="presentation"><a href="homeAttorney.php">&#127968;&nbsp;&nbsp; Resumen</a></li>
                <li role="presentation"><a href="Attorneystudent.php">&#127891;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="Attorneyhorarios.php">&#128197;&nbsp;&nbsp; Horarios</a></li>
                <li role="presentation"><a href="Attorneytalleres.php">&#128692;&nbsp;&nbsp; Talleres</a></li>
                <li role="presentation"><a href="Attorneycasino.php">&#127869;&#65039;&nbsp;&nbsp; Casino</a></li>
                <li role="presentation"><a href="Attorneyexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Attorneynoticias.php">&#128240;&nbsp;&nbsp; Noticias</a></li>
                <li role="presentation" class="active"><a href="Attorneyeventos.php">&#127881;&nbsp;&nbsp; Eventos</a>
                </li>
            </ul>
        </div>
        <div class="container">
            <div class="page-header">
            </div>
        </div>

        <div class="container-fluid">


            <?php
            include("conexion.php");
            $sql = "SELECT * FROM flomaschool_eventos ORDER BY fecha_comienzo ASC";
            $resultado = mysqli_query($conexion, $sql);
            while ($columna = mysqli_fetch_array($resultado)) {

                // Crea una card por cada fila
                echo '<div class="col-md-4">';
                echo '<div class="card h-100">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">' . $columna["nombre"] . '</h5>';

                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>Lugar:</span>';
                echo '<span>' . $columna["lugar"] . '</span>';
                echo '</div>';
                echo '</p>';

                echo '<br>';

                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>Fecha comienzo:</span>';
                echo '<span>' . $columna["fecha_comienzo"] . '</span>';
                echo '</div>';
                echo '</p>';
                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>Hora comienzo:</span>';
                echo '<span>' . $columna["hora_comienzo"] . '</span>';
                echo '</div>';
                echo '</p>';

                echo '<br>';
                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>Fecha término:</span>';
                echo '<span>' . $columna["fecha_termino"] . '</span>';
                echo '</div>';
                echo '</p>';
                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>Hora término:</span>';
                echo '<span>' . $columna["hora_termino"] . '</span>';
                echo '</div>';
                echo '</p>';

                echo '<br>';

                echo '<p class="card-text">';
                echo '<div class="flex-container">';
                echo '<span>' . $columna["descripcion"] . '</span>';
                echo '</div>';
                echo '</p>';

                echo '<br>';
                // Añade más campos según los datos que quieras mostrar
                echo '</div>';
                echo '</div>';
                echo '</div>';


            }

            ?>
        </div>
    </div>
</body>

</html>