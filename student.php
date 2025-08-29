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
        function llenar_apoderado() {
            // Obtener el valor del campo select de Rut apoderado
            const selectedRut = document.getElementById('txt_rut_apoderado').value;

            // Buscar los datos correspondientes al rut seleccionado
            const selectedAttorney = attorneys.find(attorney => attorney.rut === selectedRut);

            if (selectedAttorney) {
                // Actualizar campos de nombre y teléfono
                document.getElementById('txt_nombre_apoderado').value = selectedAttorney.nombre;
            } else {
                // Si no se encuentra un apoderado correspondiente, limpiar los campos
                document.getElementById('txt_nombre_apoderado').value = '';
            }
        }

        function mostrarPalabra(palabra) {
            const miOracion = document.getElementById(palabra).value;
            const palabras = miOracion.split(" ");

            for (let i = 0; i < palabras.length; i++) {
                palabras[i] = palabras[i][0].toUpperCase() + palabras[i].substr(1);
            }

            document.getElementById(palabra).value = palabras.join(" ");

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
                <li role="presentation"><a href="user.php">&#128106;&nbsp;&nbsp; Usuarios</a></li>
                <li role="presentation"><a href="admin.php">&#128373;&#65039;&nbsp;&nbsp; Administradores</a></li>
                <li role="presentation"><a href="attorney.php">&#129490;&nbsp;&nbsp; Apoderados</a></li>
                <li role="presentation"><a href="teacher.php">&#128188;&nbsp;&nbsp; Docentes</a></li>
                <li role="presentation" class="active"><a href="student.php">&#127891;&nbsp;&nbsp; Estudiantes</a></li>
                <li role="presentation"><a href="personal.php">&#128224;&nbsp;&nbsp; Personal</a></li>
            </ul>
        </div>
        <div class="container-fluid" style="margin: 50px 0;">

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 lead">
                    <ol class="breadcrumb">
                        <li class="active">Nuevo estudiante</li>
                        <li><a href="liststudent.php">Listado de estudiantes</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="container-flat-form">
                <div class="title-flat-form title-flat-blue">Registrar un nuevo estudiante</div>
                <form class="form-padding" action="main_student.php" method="post">
                    <div class="row">
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#127891;</i> &nbsp; Datos del estudiante</legend><br>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="group-material">
                                <input type="text" class="material-control tooltips-general"
                                    placeholder="Escribir aquí el rut del estudiante" required maxlength="70"
                                    data-toggle="tooltip" data-placement="top" title="Rut del estudiante" id="txt_rut"
                                    name="txt_rut">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Rut</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="group-material">
                                <input type="email" class="material-control tooltips-general"
                                    placeholder="Escribir aquí el email del estudiante" required maxlength="50"
                                    data-toggle="tooltip" data-placement="top" title="Email del estudiante"
                                    id="txt_email" name="txt_email">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Email</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="group-material">
                                <input type="text" class="material-control tooltips-general"
                                    placeholder="Escribir aquí el nombre del estudiante" required maxlength="70"
                                    data-toggle="tooltip" data-placement="top" title="Nombre del estudiante"
                                    id="txt_nombre" name="txt_nombre" onchange="mostrarPalabra('txt_nombre');">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Nombre</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="group-material">
                                <input type="text" class="material-control tooltips-general"
                                    placeholder="Escribir aquí el apellido del estudiante" required maxlength="70"
                                    data-toggle="tooltip" data-placement="top" title="Apellido del estudiante"
                                    id="txt_apellido" name="txt_apellido" onchange="mostrarPalabra('txt_apellido');">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Apellido</label>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="group-material">
                                <span>Curso</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige el curso del estudiante" id="txt_curso"
                                    name="txt_curso">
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
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#129490;</i> &nbsp; Datos del apoderado</legend><br>
                        </div>
                        <div class="col-xs-12">
                            <div class="group-material">
                                <span>Rut apoderado</span>
                                <select class="material-control tooltips-general" data-toggle="tooltip"
                                    data-placement="top" title="Elige el rut del apoderado" id="txt_rut_apoderado"
                                    name="txt_rut_apoderado" onchange="llenar_apoderado()">
                                    <option value="" style="display:none;">Seleccionar</option>
                                    <?php

                                    $sql = "SELECT * FROM flomaschool_apoderados";
                                    $resultado = mysqli_query($conexion, $sql);
                                    while ($columna = mysqli_fetch_array($resultado)) {
                                        echo '<option value="' . $columna['Rut'] . '">' . $columna['Rut'] . '</option>';
                                    }
                                    include("conexion.php");
                                    $sql = "SELECT * FROM flomaschool_apoderados";
                                    $resultado = mysqli_query($conexion, $sql);

                                    $attorneys = [];
                                    while ($columna = mysqli_fetch_array($resultado)) {
                                        $attorneys[] = [
                                            'rut' => $columna['Rut'],
                                            'nombre' => $columna['Nombre'] . ' ' . $columna['Apellido']
                                        ];
                                    }
                                    $attorneysJson = json_encode($attorneys);
                                    ?>
                                    <script type="text/javascript">
                                        const attorneys = <?php echo $attorneysJson; ?>;
                                    </script>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div class="group-material">
                                <input type="text" class="material-control tooltips-general"
                                    placeholder="Escribir aquí el nombre del apoderado" required maxlength="70"
                                    data-toggle="tooltip" data-placement="top" title="Nombre del apoderado"
                                    id="txt_nombre_apoderado" name="txt_nombre_apoderado">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Nombre del apoderado</label>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <legend><i class="zmdi">&#128274;</i> &nbsp; Contraseña</legend><br>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="group-material">
                                <input type="password" class="material-control tooltips-general"
                                    placeholder="Escribir aquí la contraseña" required maxlength="200"
                                    data-toggle="tooltip" data-placement="top" title="Escribe una contraseña"
                                    id="txt_contrasenna" name="txt_contrasenna">
                                <span class="highlight"></span>
                                <span class="bar"></span>
                                <label>Contraseña</label>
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