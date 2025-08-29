<?php

$destinatario_correo = $_POST['destinatario'];
$asunto_correo = $_POST['asunto'];
$mensaje_correo = $_POST['mensaje'];


$header = $asunto_correo;

$mensaje = "Su e-mail es: " . $destinatario_correo . ".\n";
$mensaje .= "Mensaje: " . $mensaje_correo . ".\n\n";
$mensaje .= "Enviado el " . date('d/m/Y', time());


mail($destinatario_correo, $asunto_correo, utf8_decode($mensaje), $header);

echo "
<br><br><br><br><br><br><br>
<p align='center'><img src='assets/img/flomas.jpg' width='100px'>
<br><br>
<font size='5px'>Su correo se ha enviado correctamente<br>Te responder&eacute; lo m&aacutes pronto posible<br>Gracias por confiar en nosotros<br><a href='correo.php'>VOLVER</a></font></p>";
