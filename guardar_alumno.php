<?php
// Conexión
$conn = new mysqli("localhost", "root", "dIeg03101", "sistema_escolar");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recoger los datos del formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$matricula = $_POST['matricula'];

// Insertar en la tabla alumnos
$sql = "INSERT INTO alumnos (nombre, apellido, matricula) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $apellido, $matricula);

if ($stmt->execute()) {
    echo "✅ Alumno registrado. <a href='agregar_alumno.php'>Agregar otro</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
