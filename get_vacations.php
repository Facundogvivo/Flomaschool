<?php
include("conexion.php");
// Verifica si se ha enviado un archivo


$year = $_GET['year'];
$month = $_GET['month'];

// Consulta para obtener los días de vacaciones del mes y año dados
$sql = "SELECT DAY(fecha_comienzo) AS inicio, DAY(fecha_termino) AS fin FROM flomaschool_vacaciones WHERE YEAR(fecha_comienzo) = $year AND MONTH(fecha_comienzo) = $month";
$result = $conn->query($sql);

$vacations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        for ($i = $row['inicio'] + 0; $i <= $row['fin']; $i++) {
            $vacations[] = $i;
        }
    }
}

echo json_encode($vacations);

$conn->close();
