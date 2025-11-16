<?php
$conn = new mysqli("localhost", "root", "dIeg03101", "sistema_escolar");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];

$sql = "INSERT INTO maestros (nombre, apellido, correo) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $apellido, $correo);

if ($stmt->execute()) {
    echo "✅ Maestro registrado. <a href='agregar_maestro.php'>Agregar otro</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
