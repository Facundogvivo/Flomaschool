<?php
session_start();
$rutActivo = $_SESSION['rutActivo'];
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
</head>
<body>
    <div class="navbar-lateral full-reset">
        <div class="visible-xs font-movile-menu mobile-menu-button"></div>
        <div class="full-reset container-menu-movile nav-lateral-scroll">
            <div class="logo full-reset all-tittles">
                <i class="visible-xs zmdi zmdi-close pull-left mobile-menu-button" style="line-height: 55px; cursor: pointer; padding: 0 10px; margin-left: 7px;"></i> 
                sistema educacional
            </div>
            <div class="nav-lateral-divider full-reset"></div>
            <div class="full-reset" style="padding: 10px 0; color:#fff;">
                <figure>
                    <img src="assets/img/flomas.jpg" alt="Biblioteca" class="img-responsive center-box" style="border-radius: 50%;">
                </figure>
                <p class="text-center" style="padding-top: 15px;">Flomaschool</p>
            </div>
            <div class="nav-lateral-divider full-reset"></div>
            <div class="full-reset nav-lateral-list-menu">
                <ul class="list-unstyled">
                    <li><a href="home.php"><i class="zmdi zmdi-hc-fw">&#127960;&#65039;</i>&nbsp;&nbsp; Inicio</a></li>
                    <li>
                        <div class="dropdown-menu-button" id="usuarios"><i class="zmdi">&#128187;</i>&nbsp;&nbsp; Registro de usuarios <i class="zmdi zmdi-chevron-down pull-right zmdi-hc-fw icon-sub-menu"></i></div>
                        <ul class="list-unstyled">
                            <li><a href="admin.php"><i class="zmdi zmdi-hc-fw">&#128104;</i>&nbsp;&nbsp; Nuevo administrador</a></li>
                            <li><a href="attorney.php"><i class="zmdi zmdi-hc-fw">&#128107;</i>&nbsp;&nbsp; Nuevo apoderado</a></li>
                            <li><a href="teacher.php"><i class="zmdi zmdi-hc-fw">&#128188;</i>&nbsp;&nbsp; Nuevo docente</a></li>
                            <li><a href="student.php"><i class="zmdi zmdi-hc-fw">&#127890;</i>&nbsp;&nbsp; Nuevo estudiante</a></li>
                            <li><a href="personal.php"><i class="zmdi zmdi-hc-fw">&#128224;</i>&nbsp;&nbsp; Nuevo personal administrativo</a></li>
                        </ul>
                    </li>
                    <li><a href="casino.php"><i class="zmdi zmdi-hc-fw">&#127857;</i>&nbsp;&nbsp; Casino</a></li>
                    <li><a href="workshops.php"><i class="zmdi zmdi-hc-fw">&#129336;</i>&nbsp;&nbsp; Talleres</a></li>
                    <li><a href="schedules.php"><i class="zmdi zmdi-hc-fw">&#128337;</i>&nbsp;&nbsp; Horarios</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="content-page-container full-reset custom-scroll-containers">
        <nav class="navbar-user-top full-reset">
            <ul class="list-unstyled full-reset">
                <li style="color:#fff; cursor:default;">
                <span class="all-tittles">
                        <?php
                            include("conexion.php");
                            
                            while ($columna1 = mysqli_fetch_array( $resultado ))
                            {
                                if($rutActivo == $columna1['Rut']){
                                    echo $columna1['Nombre'] . " " . $columna1['Apellido'] . " ";
                                }
                            }
                        ?>
                    </span>
                </li>
                <li  class="tooltips-general exit-system-button" data-href="index.php" data-placement="bottom" title="Salir del sistema">
                    <i class="zmdi zmdi-power"></i>
                </li>
                <li class="mobile-menu-button visible-xs" style="float: left !important;">
                    <i class="zmdi zmdi-menu"></i>
                </li>
                <li class="desktop-menu-button hidden-xs" style="float: left !important;">
                    <i class="zmdi zmdi-swap"></i>
                </li>
            </ul>
        </nav>
        <div class="container">
            <div class="page-header">
              <h1 class="all-tittles">Sistema eduacional <small>Inicio</small></h1>
            </div>
        </div>
        <section class="full-reset text-center" style="padding: 40px 0;">
            <article class="tile">
                <div class="tile-icon full-reset"><i class="zmdi">&#128106;</i></div>
                <div class="tile-name all-tittles">usuarios</div>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $usuario = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if(is_numeric($columna[0])){
                                                                $usuario = $usuario + 1; 
                                                            }
                                                        }
                                                        echo $usuario;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="admin.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#128104;</i></div>
                <div class="tile-name all-tittles">administradores</div></a>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $administrador = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if($columna[1] == 'Admin'){
                                                                $administrador = $administrador + 1; 
                                                            }
                                                        }
                                                        echo $administrador;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="attorney.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#128107;</i></div>
                <div class="tile-name all-tittles">apoderados</div></a>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $apoderado = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if($columna[1] == 'Attorney'){
                                                                $apoderado = $apoderado + 1; 
                                                            }
                                                        }
                                                        echo $apoderado;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="student.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#127890;</i></div>
                <div class="tile-name all-tittles">estudiantes</div></a>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $estudiante = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if($columna[1] == 'Student'){
                                                                $estudiante = $estudiante + 1; 
                                                            }
                                                        }
                                                        echo $estudiante;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="teacher.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#128188;</i></div>
                <div class="tile-name all-tittles">docentes</div></a>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $docente = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if($columna[1] == 'Teacher'){
                                                                $docente = $docente + 1; 
                                                            }
                                                        }
                                                        echo $docente;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="personal.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#128224;</i></div>
                <div class="tile-name all-tittles">personal administrativo</div></a>
                <div class="tile-num full-reset">
                <?php
                                                        include("conexion.php");
                                                        $funcionario = 0;
                                                        while ($columna = mysqli_fetch_array( $resultado ))
                                                        { 
                                                            if($columna[1] == 'Personal'){
                                                                $funcionario = $funcionario + 1; 
                                                            }
                                                        }
                                                        echo $funcionario;
                                                    ?>
                </div>
            </article>
            <article class="tile"><a href="casino.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#127857;</i></div>
                <div class="tile-name all-tittles">Casino</div></a>
                <div class="tile-num full-reset">&nbsp;</div>
            </article>
            <article class="tile"><a href="workshops.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#129336;</i></div>
                <div class="tile-name all-tittles">Talleres</div></a>
                <div class="tile-num full-reset">&nbsp;</div>
            </article>
            <article class="tile"><a href="schedules.php">
                <div class="tile-icon full-reset"><i class="zmdi">&#128337;</i></div>
                <div class="tile-name all-tittles">Horarios</div></a>
                <div class="tile-num full-reset">&nbsp;</div>
            </article>
        </section>
        <footer class="footer full-reset">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <h4 class="all-tittles">Acerca de Flomaschool</h4>
                        <p>
                            Flomaschool es una plataforma digital en donde la comunidad escolar, docente y apoderados puedan tener a la mano información de calificaciones, listas de alumnos, asistencias, horarios, etc. También cuenta con la incorporación de CUEDIS, cuaderno de ejercicios digitales, en donde el alumno puede resolver ejercicios matemáticos (por el momento) de forma indefinida, ya que el cuedis va generando los distintos tipos de ejercicios.
                        </p>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <h4 class="all-tittles">Desarrollador</h4>
                        <ul class="list-unstyled">
                            <li><i class="zmdi zmdi-check zmdi-hc-fw"></i>&nbsp; Facundo Gonzalez Vivo <i class="zmdi zmdi-facebook zmdi-hc-fw footer-social"></i><i class="zmdi zmdi-twitter zmdi-hc-fw footer-social"></i></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-copyright full-reset all-tittles">© 2023 FLOMAS</div>
        </footer>
    </div>
</body>
</html>