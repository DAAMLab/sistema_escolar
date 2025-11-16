<?php
$conn = new mysqli("localhost", "root", "dIeg03101", "sistema_escolar");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$id_maestro = $_POST['id_maestro'];

$sql = "INSERT INTO materias (nombre, id_maestro) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $nombre, $id_maestro);

if ($stmt->execute()) {
    echo "✅ Materia registrada. <a href='agregar_materia.php'>Agregar otra</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
