<?php
include("conexion.php");

$id_alumno = $_POST['id_alumno'];
$id_materia = $_POST['id_materia'];
$calificacion = $_POST['calificacion'];
$parcial = $_POST['parcial'];

$sql = "INSERT INTO calificaciones (id_alumno, id_materia, calificacion, parcial)
        VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iidi", $id_alumno, $id_materia, $calificacion, $parcial);

if ($stmt->execute()) {
    echo "✅ Calificación registrada correctamente.";
} else {
    echo "❌ Error al registrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
