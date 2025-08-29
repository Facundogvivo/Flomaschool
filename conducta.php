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
                // Obtén la opción seleccionada del servidor (puede estar en una variable global, un campo oculto, etc.)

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
                <li role="presentation"><a href="asistencia_estudiantes.php">&#128467;&#65039;&nbsp;&nbsp;Asistencia
                        estudiantes</a></li>
                <li role="presentation"><a href="asistencia_docentes.php">&#128198;&nbsp;&nbsp;Asistencia docentes</a>
                </li>
                <li role="presentation" class="active"><a href="conducta.php">&#128330;&#65039;&nbsp;&nbsp;Conducta</a>
                </li>
                <li role="presentation"><a href="nursing.php">&#129657;&nbsp;&nbsp;Enfermería</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>

        <div class="container-fluid">

            <div class="col-xs-12">
                <form method="POST" action="">
                    <div class="group-material">

                        <span>Curso</span>
                        <select class="material-control tooltips-general" data-toggle="tooltip" data-placement="top"
                            title="Elige el curso" id="txt_curso" name="txt_curso" onclick="cambiar()" ;>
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
                </form>
            </div>

            <div class="container-fluid">
                <?php

                // Verifica si se ha enviado el formulario
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // Nombre de la tabla que deseas contar las filas
                    $nombreTabla = "cursos"; // Cambia esto por el nombre de tu tabla
                
                    // Consulta SQL para contar las filas en la tabla
                    $sql = "SELECT COUNT(*) AS total_filas FROM $nombreTabla";
                    $result = $conn->query($sql);

                    // Obtener el número de filas
                    $row = $result->fetch_assoc();
                    $total_filas = $row['total_filas'];

                    echo "<h2 class='text-center all-tittles'>Conducta de los estudiantes</h2>
                            <button type='button' class='btn btn-success btn-sm' id='agregar'><i class='fa fa-plus'
                                data-toggle='modal' data-target='#smallmodal'>&#128190;</i></button>
                                    <table class='div-table'>
                                    <tr class='div-table-row div-table-head'>
                                        <td class='div-table-cell' style='width: 15%'>Rut</td>
                                        <td class='div-table-cell' style='width: 17%'>Nombre</td>
                                        <td class='div-table-cell' style='width: 17%'>Apellido</td>
                                        <td class='div-table-cell' style='width: 17%'>Positivas</td>
                                        <td class='div-table-cell' style='width: 17%'>Negativas</td>
                                    </tr>";

                    include("conexion.php");
                    $sql = "SELECT * FROM flomaschool_cursos";
                    $resultado = mysqli_query($conexion, $sql);

                    $valor = isset($_POST['txt_curso']) ? (int) $_POST['txt_curso'] : null; // Por ejemplo, puedes cambiar esto para probar diferentes valores
                
                    if ($valor !== null) {
                        $indiceActual = 0;

                        while ($columna = mysqli_fetch_array($resultado)) {
                            $indiceActual++;

                            if ($indiceActual === $valor) {

                                $curso = $columna['nivel'] . " " . $columna['ciclo'] . " " . $columna['seccion'];


                                include("conexion.php");
                                $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Apellido ASC";
                                $resultado = mysqli_query($conexion, $sql);
                                $estudiantes = 0;
                                while ($columna = mysqli_fetch_array($resultado)) {

                                    if ($columna[4] === $curso) {
                                        // Procesa la fila obtenida en $columna
                                        echo "<tr class='div-table-row'>
                                                        <td class='div-table-cell'>{$columna['Rut']}</td>
                                                        <td class='div-table-cell'>{$columna['Nombre']}</td>
                                                        <td class='div-table-cell'>{$columna['Apellido']}</td>
                                                        <td class='div-table-cell'>{$columna['positivas']}</td>
                                                        <td class='div-table-cell'>{$columna['negativas']}</td>
                                                    </tr>";
                                    }
                                }


                            }

                        }
                    }

                }
                ?>
                </table>
            </div>
        </div>

        <div class="modal fade" id="smallmodal" tabindex="-1" role="dialog" aria-labelledby="smallmodalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="smallmodalLabel">Agregar conducta<button type="button" class="close"
                                data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button></h5>

                    </div>
                    <form action="main_conducta.php" method="POST">
                        <div class="modal-body">
                            <div class="card-body" style="text-align: center;">
                                <label for="txt_alumno" class="form-label">Alumno(a)</label>
                                <select class="form-control text-uppercase" id="txt_alumno" name="txt_alumno">
                                    <option value="0" style="display:none;">Seleccionar</option>
                                    <?php

                                    include("conexion.php");
                                    $sql = "SELECT * FROM flomaschool_estudiantes ORDER BY Apellido ASC";
                                    $resultado = mysqli_query($conexion, $sql);

                                    // Bucle while que recorre cada registro y muestra cada campo en la tabla.
                                    while ($columna = mysqli_fetch_array($resultado)) {

                                        if ($columna[4] === $curso) {
                                            ?>

                                            <option><?php echo $columna['Nombre'] . " " . $columna['Apellido']; ?></option>
                                            <?php
                                        }
                                    }

                                    ?>
                                </select>
                                </br>
                                <label for="txt_lugar" class="form-label">Conducta</label>
                                <select class="form-control text-uppercase" id="txt_conducta" name="txt_conducta">
                                    <option value="0" style="display:none;">Seleccionar</option>
                                    <option value="positiva">Positiva</option>
                                    <option value="negativa">Negativa</option>
                                </select>
                                </br>
                                <label for="txt_fecha_conducta" class="form-label">Fecha</label>
                                <input type="date" class="form-control text-uppercase" id="txt_fecha_conducta"
                                    name="txt_fecha_conducta">
                                </br>
                                <label for="txt_descripcion" class="form-label">Descripción</label>
                                </br>
                                <textarea name="txt_descripcion" id="txt_descripcion" rows="2" cols="40"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Agregar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>