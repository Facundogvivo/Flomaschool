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
            var txtCurso = document.getElementById('txt_curso');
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
                <li role="presentation" class="active"><a href="Attorneyhorarios.php">&#128197;&nbsp;&nbsp; Horarios</a>
                </li>
                <li role="presentation"><a href="Attorneytalleres.php">&#128692;&nbsp;&nbsp; Talleres</a></li>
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
        <div class="col-xs-12">
            <form method="POST" action="">
                <div class="group-material">

                    <span>Curso</span>
                    <select class="material-control tooltips-general" data-toggle="tooltip" data-placement="top"
                        title="Elige el curso" id="txt_curso" name="txt_curso" onclick="cambiar()">
                        <option value="" style="display:none;">Seleccionar</option>
                        <?php

                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Curso ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                        while ($columna = mysqli_fetch_array($resultado)) {

                            if ($rutActivo == $columna['Rut_Apoderado']) {
                                ?>
                                <option value="<?php echo $columna['Curso'] ?>">
                                    <?php echo $columna['Curso']; ?>
                                </option>

                                <?php

                            }
                        }
                        ?>
                    </select>

                </div>
            </form>
        </div>

        <div class="container-fluid">


            <?php

            // Inicializa $inicio y $fin con valores predeterminados
            $inicio = null;
            $fin = null;
            // Verifica si se ha enviado el formulario
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Nombre de la tabla que deseas contar las filas
                $nombreTabla = "horarios"; // Cambia esto por el nombre de tu tabla
            
                // Consulta SQL para contar las filas en la tabla
                $sql = "SELECT COUNT(*) AS total_filas FROM $nombreTabla";
                $result = $conn->query($sql);

                // Obtener el número de filas
                $row = $result->fetch_assoc();
                $total_filas = $row['total_filas'];

                echo "<h2 class='text-center all-tittles' id='titulo'>Horario</h2>
                <table class='div-table'>
                <tr class='div-table-row div-table-head'>
                <td class='div-table-cell' style='width: 15%'>Horas</td>
                    <td class='div-table-cell' style='width: 17%'>Lunes</td>
                    <td class='div-table-cell' style='width: 17%'>Martes</td>
                    <td class='div-table-cell' style='width: 17%'>Miércoles</td>
                    <td class='div-table-cell' style='width: 17%'>Jueves</td>
                    <td class='div-table-cell' style='width: 17%'>Viernes</td>
                </tr>";
                // Definir el número de casos
                $numCasos = $total_filas / 13; // Ajustado a un número entero superior para manejar todos los registros
            

                // Definir la variable a comparar
                $valor = $_POST['txt_curso']; // Por ejemplo, puedes cambiar esto para probar diferentes valores
            

                if ($valor !== null) {

                    include("conexion.php");
                    $sql = "SELECT * FROM flomaschool_horarios ORDER BY curso ASC";
                    $resultado = mysqli_query($conexion, $sql);

                    while ($columna = mysqli_fetch_array($resultado)) {

                        if ($columna['curso'] === $valor) {

                            // Procesa la fila obtenida en $columna
                            echo "<tr class='div-table-row'>
                                <td class='div-table-cell'>{$columna['hora']}</td>
                                <td class='div-table-cell'>{$columna['lunes']}</td>
                                <td class='div-table-cell'>{$columna['martes']}</td>
                                <td class='div-table-cell'>{$columna['miercoles']}</td>
                                <td class='div-table-cell'>{$columna['jueves']}</td>
                                <td class='div-table-cell'>{$columna['viernes']}</td>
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