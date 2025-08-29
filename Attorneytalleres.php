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
                <li role="presentation"><a href="Attorneystudent.php">&#127968;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="Attorneyhorarios.php">&#128197;&nbsp;&nbsp; Horarios</a></li>
                <li role="presentation" class="active"><a href="Attorneytalleres.php">&#128692;&nbsp;&nbsp; Talleres</a>
                </li>
                <li role="presentation"><a href="Attorneycasino.php">&#127869;&#65039;&nbsp;&nbsp; Casino</a></li>
                <li role="presentation"><a href="Attorneyexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Attorneynoticias.php">&#128240;&nbsp;&nbsp; Noticias</a></li>
                <li role="presentation"><a href="Attorneyeventos.php">&#127881;&nbsp;&nbsp; Eventos</a></li>
            </ul>
        </div>
        <div class="container">
            <div class="page-header">
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Taller</li>
                        <li><a href="listtalleresAttorney.php">Talleres inscritos</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <?php

            include("conexion.php");
            // Consulta a la base de datos
            $sql = "SELECT * FROM flomaschool_talleres";
            $result = $conn->query($sql);

            // Verificar si hay resultados
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
                    // Crea una card por cada fila
                    echo '<div class="col-md-4">';
                    echo '<div class="card h-100">';
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title">' . $row["nombre"] . '</h5>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container" style="text-align: center;">'; // Centrar el contenido del div
                    echo '<img src="' . $row["imagen"] . '" alt="Taller" style="width: 50%; display: block; margin: 0 auto;" />';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Nivel:</span>';
                    echo '<span>' . $row["desde"] . ' a ' . $row["hasta"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Docentes 1:</span>';
                    echo '<span>' . $row["profesor1"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Docentes 2:</span>';
                    echo '<span>' . $row["profesor2"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Horario:</span>';
                    echo '<span>' . $row["dia"] . ' de ' . $row["hora"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Valor semestral:</span>';
                    echo '<span>$' . $row["precio"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Lugar:</span>';
                    echo '<span>' . $row["lugar"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Mínimo de alumnos/as:</span>';
                    echo '<span>' . $row["min"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<p class="card-text">';
                    echo '<div class="flex-container">';
                    echo '<span>Cupo máximo:</span>';
                    echo '<span>' . $row["max"] . '</span>';
                    echo '</div>';
                    echo '</p>';

                    echo '<a href="" download><button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;"><i class="zmdi">&#9997;&#65039;</i> &nbsp;&nbsp; Inscribir</button></a>';


                    // Añade más campos según los datos que quieras mostrar
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }

            } else {
                echo "No hay talleres agregados.";
            }
            ?>
        </div>
    </div>
</body>

</html>