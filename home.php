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
        <section class="full-reset text-center" style="padding: 40px 0;">
            <article class="tile borde"><a href="user.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#128106;</i></div>
                    <div class="tile-name all-tittles">usuarios</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $usuario = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if (is_numeric($columna[0])) {
                                $usuario = $usuario + 1;
                            }
                        }
                        echo $usuario;
                        ?>
                    </div>
                </a>
            </article>
            <article class="tile borde"><a href="admin.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#128373;&#65039;</i></div>
                    <div class="tile-name all-tittles">administradores</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $admin = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if ($columna[1] == 'Admin') {
                                $admin = $admin + 1;
                            }
                        }
                        echo $admin;
                        ?>
                    </div>
                </a>
            </article>
            <article class="tile borde"><a href="attorney.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#129490;</i></div>
                    <div class="tile-name all-tittles">apoderados</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $apoderado = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if ($columna[1] == 'Attorney') {
                                $apoderado = $apoderado + 1;
                            }
                        }
                        echo $apoderado;
                        ?>
                    </div>
                </a>
            </article>
            <article class="tile borde"><a href="student.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#127891;</i></div>
                    <div class="tile-name all-tittles">estudiantes</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $estudiante = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if ($columna[1] == 'Student') {
                                $estudiante = $estudiante + 1;
                            }
                        }
                        echo $estudiante;
                        ?>
                    </div>
                </a>
            </article>
            <article class="tile borde"><a href="teacher.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#128188;</i></div>
                    <div class="tile-name all-tittles">docentes</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $docente = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if ($columna[1] == 'Teacher') {
                                $docente = $docente + 1;
                            }
                        }
                        echo $docente;
                        ?>
                    </div>
                </a>
            </article>
            <article class="tile borde"><a href="personal.php">
                    <div class="tile-icon full-reset"><i class="zmdi">&#128224;</i></div>
                    <div class="tile-name all-tittles">Personal</div>
                    <div class="tile-num full-reset">
                        <?php
                        include("conexion.php");
                        $sql = "SELECT * FROM flomaschool_usuarios ORDER BY Rut ASC";
                        $resultado = mysqli_query($conexion, $sql);
                        $personal = 0;
                        while ($columna = mysqli_fetch_array($resultado)) {
                            if ($columna[1] == 'Personal') {
                                $personal = $personal + 1;
                            }
                        }
                        echo $personal;
                        ?>
                    </div>
                </a>
            </article>
        </section>
    </div>
</body>

</html>