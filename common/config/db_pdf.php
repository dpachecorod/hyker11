<?php
$servername = "localhost";
$username = "usuario_bd";
$password = "*******";
$dbname = "nombre_bd";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function dateDifference($startDate, $endDate)
{
	$datetime1 = new DateTime($startDate);
	$datetime2 = new DateTime($endDate);
	$interval = $datetime1->diff($datetime2);

    $anios=$interval->format('%Y%');
    if ($anios[0]=="0") {
    	$anios=substr_replace($anios,"",0,1);
    }
    $meses=$interval->format('%m%');
    $dias=$interval->format('%d%');
    $horas=$interval->format('%h%');
    $minutos=$interval->format('%i%');
    $segundos=$interval->format('%s%');
    
    return array($anios, $meses, $dias, $horas, $minutos, $segundos);
}

?>