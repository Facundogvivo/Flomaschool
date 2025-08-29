<?php

include("conexion.php");

$curso = $_POST["txt_curso"];

$lunes1 = $_POST["txt_lunes1"];
$lunes2 = $_POST["txt_lunes2"];
$lunes3 = $_POST["txt_lunes3"];
$lunes4 = $_POST["txt_lunes4"];
$lunes5 = $_POST["txt_lunes5"];
$lunes6 = $_POST["txt_lunes6"];
$lunes7 = $_POST["txt_lunes7"];
$lunes8 = $_POST["txt_lunes8"];
$lunes9 = $_POST["txt_lunes9"];
$lunes10 = $_POST["txt_lunes10"];
$lunes11 = $_POST["txt_lunes11"];
$lunes12 = $_POST["txt_lunes12"];
$lunes13 = $_POST["txt_lunes13"];

$martes1 = $_POST["txt_martes1"];
$martes2 = $_POST["txt_martes2"];
$martes3 = $_POST["txt_martes3"];
$martes4 = $_POST["txt_martes4"];
$martes5 = $_POST["txt_martes5"];
$martes6 = $_POST["txt_martes6"];
$martes7 = $_POST["txt_martes7"];
$martes8 = $_POST["txt_martes8"];
$martes9 = $_POST["txt_martes9"];
$martes10 = $_POST["txt_martes10"];
$martes11 = $_POST["txt_martes11"];
$martes12 = $_POST["txt_martes12"];
$martes13 = $_POST["txt_martes13"];

$miercoles1 = $_POST["txt_miercoles1"];
$miercoles2 = $_POST["txt_miercoles2"];
$miercoles3 = $_POST["txt_miercoles3"];
$miercoles4 = $_POST["txt_miercoles4"];
$miercoles5 = $_POST["txt_miercoles5"];
$miercoles6 = $_POST["txt_miercoles6"];
$miercoles7 = $_POST["txt_miercoles7"];
$miercoles8 = $_POST["txt_miercoles8"];
$miercoles9 = $_POST["txt_miercoles9"];
$miercoles10 = $_POST["txt_miercoles10"];
$miercoles11 = $_POST["txt_miercoles11"];
$miercoles12 = $_POST["txt_miercoles12"];
$miercoles13 = $_POST["txt_miercoles13"];

$jueves1 = $_POST["txt_jueves1"];
$jueves2 = $_POST["txt_jueves2"];
$jueves3 = $_POST["txt_jueves3"];
$jueves4 = $_POST["txt_jueves4"];
$jueves5 = $_POST["txt_jueves5"];
$jueves6 = $_POST["txt_jueves6"];
$jueves7 = $_POST["txt_jueves7"];
$jueves8 = $_POST["txt_jueves8"];
$jueves9 = $_POST["txt_jueves9"];
$jueves10 = $_POST["txt_jueves10"];
$jueves11 = $_POST["txt_jueves11"];
$jueves12 = $_POST["txt_jueves12"];
$jueves13 = $_POST["txt_jueves13"];

$viernes1 = $_POST["txt_viernes1"];
$viernes2 = $_POST["txt_viernes2"];
$viernes3 = $_POST["txt_viernes3"];
$viernes4 = $_POST["txt_viernes4"];
$viernes5 = $_POST["txt_viernes5"];
$viernes6 = $_POST["txt_viernes6"];
$viernes7 = $_POST["txt_viernes7"];
$viernes8 = $_POST["txt_viernes8"];
$viernes9 = $_POST["txt_viernes9"];
$viernes10 = $_POST["txt_viernes10"];
$viernes11 = $_POST["txt_viernes11"];
$viernes12 = $_POST["txt_viernes12"];
$viernes13 = $_POST["txt_viernes13"];

$sqlgrabar = "INSERT INTO flomaschool_horarios (curso, hora, lunes, martes, miercoles, jueves, viernes) values ('$curso','08:15 - 08:30','$lunes1','$martes1','$miercoles1','$jueves1','$viernes1'),
('$curso','08:30 - 09:10','$lunes2','$martes2','$miercoles2','$jueves2','$viernes2'),
('$curso','09:10 - 09:50','$lunes3','$martes3','$miercoles3','$jueves3','$viernes3'),
('$curso','09:50 - 10:10','$lunes4','$martes4','$miercoles4','$jueves4','$viernes4'),
('$curso','10:10 - 10:50','$lunes5','$martes5','$miercoles5','$jueves5','$viernes5'),
('$curso','10:50 - 11:30','$lunes6','$martes6','$miercoles6','$jueves6','$viernes6'),
('$curso','11:30 - 11:50','$lunes7','$martes7','$miercoles7','$jueves7','$viernes7'),
('$curso','11:50 - 12:30','$lunes8','$martes8','$miercoles8','$jueves8','$viernes8'),
('$curso','12:30 - 13:10','$lunes9','$martes9','$miercoles9','$jueves9','$viernes9'),
('$curso','13:10 - 13:50','$lunes10','$martes10','$miercoles10','$jueves10','$viernes10'),
('$curso','13:50 - 14:30','$lunes11','$martes11','$miercoles11','$jueves11','$viernes11'),
('$curso','14:30 - 15:10','$lunes12','$martes12','$miercoles12','$jueves12','$viernes12'),
('$curso','15:10 - 15:50','$lunes13','$martes13','$miercoles13','$jueves13','$viernes13')";

if (mysqli_query($conn, $sqlgrabar)) {
	echo "<script> alert('Horario registrado con exito: $curso'); window.location='horarios.php' </script>";
}
