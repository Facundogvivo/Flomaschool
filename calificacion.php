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
        function copiarAlumno() {
            var select = document.getElementById("txt_alumno");
            var input = document.getElementById("txt_alumno_1");
            var selectedText = select.options[select.selectedIndex].text;
            input.value = selectedText;
        }
        function copiarAsignatura() {
            var select = document.getElementById("txt_asignatura");
            var input = document.getElementById("txt_asignatura_1");
            var selectedText = select.options[select.selectedIndex].text;
            input.value = selectedText;
        }
        function copiarExamen() {
            var select = document.getElementById("txt_examen");
            var input = document.getElementById("txt_examen_1");
            var selectedText = select.options[select.selectedIndex].text;
            input.value = selectedText;
        }
        function copiarNota() {
            var select = document.getElementById("txt_nota");
            var input = document.getElementById("txt_nota_1");
            var selectedText = select.options[select.selectedIndex].text;
            input.value = selectedText;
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
                <li role="presentation" class="active"><a
                        href="calificacion.php">&#127894;&#65039;&nbsp;&nbsp;Calificaciones</a></li>
                <li role="presentation"><a href="examen.php">&#9999;&#65039;&nbsp;&nbsp;Examenes</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nueva calificación</li>
                        <li><a href="listcalificacion.php">Listado de calificaciones</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar una calificacion del estudiante</div>
                <div class="form-padding">
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#127894;&#65039;</i> &nbsp; Datos de la calificación</legend><br>
                        </div>
                        <form method="POST" action="">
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
                        </form>

                        <div class="col-xs-12 col-sm-8">
                            <div class="group-material">
                                <span>Alumno(a)</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige el estudiante" id="txt_alumno" name="txt_alumno"
                                    onchange="copiarAlumno()">

                                    <option value="" style="display:none;">Seleccionar</option>
                                    <?php
                                    // Verifica si se ha enviado el formulario
                                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                                        include("conexion.php");

                                        $sql = "SELECT * FROM flomaschool_cursos";
                                        $resultado = mysqli_query($conexion, $sql);
                                        $valor = isset($_POST['txt_curso']) ? (int) $_POST['txt_curso'] : null; // Por ejemplo, puedes cambiar esto para probar diferentes valores
                                        echo "<script>document.getElementById('txt_curso').value = " . $valor . ";</script>";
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
                                                            ?>
                                                            // Procesa la fila obtenida en $columna
                                                            <option value="<?php echo $columna['id'] ?>">
                                                                <?php echo $columna['Nombre'] . " " . $columna['Apellido']; ?>
                                                            </option>
                                                            <?php
                                                        }
                                                    }


                                                }

                                            }
                                        }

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
                                    name="txt_asignatura" onchange="copiarAsignatura()">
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
                                <span>Examen</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige el examen" id="txt_examen" name="txt_examen"
                                    onchange="copiarExamen()">
                                    <option value="" style="display:none;">Seleccionar</option>
                                    <option value="nota1">#1</option>
                                    <option value="nota2">#2</option>
                                    <option value="nota3">#3</option>
                                    <option value="nota4">#4</option>
                                    <option value="nota5">#5</option>
                                    <option value="nota6">#6</option>
                                    <option value="nota7">#7</option>
                                    <option value="nota8">#8</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-4">
                            <div class="group-material">
                                <span>Nota</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige la nota" id="txt_nota" name="txt_nota"
                                    onchange="copiarNota()">
                                    <option value="" style="display:none;">Seleccionar</option>
                                    <option value="7.0">7.0</option>
                                    <option value="6.9">6.9</option>
                                    <option value="6.8">6.8</option>
                                    <option value="6.7">6.7</option>
                                    <option value="6.6">6.6</option>
                                    <option value="6.5">6.5</option>
                                    <option value="6.4">6.4</option>
                                    <option value="6.3">6.3</option>
                                    <option value="6.2">6.2</option>
                                    <option value="6.1">6.1</option>
                                    <option value="6.0">6.0</option>
                                    <option value="5.9">5.9</option>
                                    <option value="5.8">5.8</option>
                                    <option value="5.7">5.7</option>
                                    <option value="5.6">5.6</option>
                                    <option value="5.5">5.5</option>
                                    <option value="5.4">5.4</option>
                                    <option value="5.3">5.3</option>
                                    <option value="5.2">5.2</option>
                                    <option value="5.1">5.1</option>
                                    <option value="5.0">5.0</option>
                                    <option value="4.9">4.9</option>
                                    <option value="4.8">4.8</option>
                                    <option value="4.7">4.7</option>
                                    <option value="4.6">4.6</option>
                                    <option value="4.5">4.5</option>
                                    <option value="4.4">4.4</option>
                                    <option value="4.3">4.3</option>
                                    <option value="4.2">4.2</option>
                                    <option value="4.1">4.1</option>
                                    <option value="4.0">4.0</option>
                                    <option value="3.9">3.9</option>
                                    <option value="3.8">3.8</option>
                                    <option value="3.7">3.7</option>
                                    <option value="3.6">3.6</option>
                                    <option value="3.5">3.5</option>
                                    <option value="3.4">3.4</option>
                                    <option value="3.3">3.3</option>
                                    <option value="3.2">3.2</option>
                                    <option value="3.1">3.1</option>
                                    <option value="3.0">3.0</option>
                                    <option value="2.9">2.9</option>
                                    <option value="2.8">2.8</option>
                                    <option value="2.7">2.7</option>
                                    <option value="2.6">2.6</option>
                                    <option value="2.5">2.5</option>
                                    <option value="2.4">2.4</option>
                                    <option value="2.3">2.3</option>
                                    <option value="2.2">2.2</option>
                                    <option value="2.1">2.1</option>
                                    <option value="2.0">2.0</option>
                                </select>
                            </div>
                        </div>
                        <form method="POST" action="main_calificacion.php">
                            <input type="hidden" name="txt_curso_1" id="txt_curso_1"
                                value="<?php echo isset($curso) ? $curso : ''; ?>">
                            <input type="hidden" name="txt_alumno_1" id="txt_alumno_1">
                            <input type="hidden" name="txt_asignatura_1" id="txt_asignatura_1">
                            <input type="hidden" name="txt_examen_1" id="txt_examen_1">
                            <input type="hidden" name="txt_nota_1" id="txt_nota_1">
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