<!DOCTYPE html>
<html lang="es">

<head>
  <title>Flomaschool</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="Shortcut Icon" type="image/x-icon" href="assets/icons/flomas.ico" />
  <link rel="stylesheet" href="css/sweet-alert.css">
  <link rel="stylesheet" href="css/material-design-iconic-font.min.css">
  <link rel="stylesheet" href="css/normalize.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery.mCustomScrollbar.css">
  <link rel="stylesheet" href="css/style.css">
  <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script>window.jQuery || document.write('<script src="js/jquery-1.11.2.min.js"><\/script>')</script>
  <script src="js/sweet-alert.min.js"></script>
  <script src="js/modernizr.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="js/main.js"></script>
</head>

<body>
  <div class="login-container full-cover-background">
    <div class="form-container">
      <p class="text-center" style="margin-top: 17px;">
        <img src="assets/img/flomas.jpg" alt="Flomaschool" style="border-radius: 50%;">
      </p>
      <h4 class="text-center all-tittles" style="margin-bottom: 30px;">inicia sesión con tu cuenta</h4>
      <form action="main_login.php" method="POST">
        <div class="group-material-login">
          <input type="text" class="material-login-control" required maxlength="10" name="txt_rut" id="txt_rut" value="14645916-1">
          <span class="highlight-login"></span>
          <span class="bar-login"></span>
          <label><i class="zmdi">&#128273;</i> &nbsp; Rut</label>
        </div><br>
        <div class="group-material-login">
          <input type="password" class="material-login-control" required maxlength="70" name="txt_contrasenna"
            id="txt_contrasenna" value="123456">
          <span class="highlight-login"></span>
          <span class="bar-login"></span>
          <label><i class="zmdi">&#128274;</i> &nbsp; Contraseña</label>
        </div>
        <div class="group-material">
          <select class="material-control-login" name="txt_tipo" id="txt_tipo">
            <option value="" style="display: none;">Tipo de usuario</option>
            <option style="color: #000" value="Admin">Administrador</option>
            <option style="color: #000" value="Attorney">Apoderado</option>
            <option style="color: #000" value="Student">Estudiante</option>
            <option style="color: #000" value="Teacher">Docente</option>
            <option style="color: #000" value="Personal">Personal administrativo</option>
          </select>
        </div>
        <button class="btn-login" type="submit" name="btningresar">Ingresar al sistema &nbsp; <i
            class="zmdi">&#128073;</i></button>
      </form>
    </div>
  </div>
</body>

</html>