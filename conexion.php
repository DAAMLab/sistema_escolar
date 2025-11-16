<?php
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "sistema_escolar";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
} //else {
    //echo "✅ Conexión exitosa a la base de datos.";
//} 


?>
