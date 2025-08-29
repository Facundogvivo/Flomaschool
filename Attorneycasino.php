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
    <script>
        function cambiar() {
            // Obtén una referencia al select y al formulario
            var txtCurso = document.getElementById('txt_mes');
            var form = document.querySelector('form'); // Obtiene el primer formulario en el documento

            // Agrega un evento `change` al select `txt_curso`
            txtCurso.addEventListener('change', function () {
                // Envía el formulario
                form.submit();
            });
        }

    </script>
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
                <li role="presentation" class="active"><a href="Attorneycasino.php">&#127869;&#65039;&nbsp;&nbsp;
                        Casino</a></li>
                <li role="presentation"><a href="Attorneyexamen.php">&#9999;&#65039;&nbsp;&nbsp; Examen</a></li>
                <li role="presentation"><a href="Attorneynoticias.php">&#128240;&nbsp;&nbsp; Noticias</a></li>
                <li role="presentation"><a href="Attorneyeventos.php">&#127881;&nbsp;&nbsp; Eventos</a></li>
            </ul>
        </div>
        <div class="container">
            <div class="page-header">
            </div>
        </div>
        <div class="col-xs-12">
            <form method="POST" action="">
                <div class="group-material">

                    <span>Curso</span>
                    <select class="material-control tooltips-general" data-toggle="tooltip" data-placement="top"
                        title="Elige el mes" id="txt_mes" name="txt_mes" onclick="cambiar()">
                        <option value="" style="display:none;">Seleccionar</option>
                        <option value="01">Enero</option>
                        <option value="02">Febrero</option>
                        <option value="03">Marzo</option>
                        <option value="04">Abril</option>
                        <option value="05">Mayo</option>
                        <option value="06">Junio</option>
                        <option value="07">Julio</option>
                        <option value="08">Agosto</option>
                        <option value="09">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>

                    </select>
                </div>
            </form>
        </div>

        <div class="container-fluid">
            <?php

            include("conexion.php");
            // Verifica si se ha enviado el formulario
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Nombre de la tabla que deseas contar las filas
                $nombreTabla = "casino"; // Cambia esto por el nombre de tu tabla
            
                // Consulta SQL para obtener los datos de la tabla
                $sql = "SELECT * FROM $nombreTabla ORDER BY fecha ASC";
                $result = $conn->query($sql);
                echo "<h2 class='text-center all-tittles' id='titulo'>Menú</h2>
                            <table class='div-table'>
                            <tr class='div-table-row div-table-head'>
                                <td class='div-table-cell' style='width: 15%'>Día</td>
                                <td class='div-table-cell' style='width: 17%'>Entrada</td>
                                <td class='div-table-cell' style='width: 17%'>Alternativo</td>
                                <td class='div-table-cell' style='width: 17%'>Hipocalórico</td>
                                <td class='div-table-cell' style='width: 17%'>Postre</td>
                            </tr>";
                $valor = isset($_POST['txt_mes']) ? (int) $_POST['txt_mes'] : null; // Por ejemplo, puedes cambiar esto para probar diferentes valores
            
                if ($valor !== null) {
                    while ($columna = mysqli_fetch_array($result)) {
                        // Extraer el mes de la fecha en formato YYYY-MM-DD
                        $parte_fecha_celda = date('m', strtotime($columna['fecha'])); // Extrae el mes de la fecha
            
                        if ((int) $parte_fecha_celda === $valor) {
                            // Procesa la fila obtenida en $columna
                            echo "<tr class='div-table-row'>
                                        <td class='div-table-cell'>{$columna['fecha']}</td>
                                        <td class='div-table-cell'>{$columna['entrada']}</td>
                                        <td class='div-table-cell'>{$columna['alternativo']}</td>
                                        <td class='div-table-cell'>{$columna['hipocalorico']}</td>
                                        <td class='div-table-cell'>{$columna['postre']}</td>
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