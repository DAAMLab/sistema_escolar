<?php
// Conexión a la base de datos
include_once("conexion.php");

// Validamos que los datos vengan por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos los valores del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $matricula = $_POST['matricula'];

    // Preparamos la consulta de inserción
    $sql = "INSERT INTO alumnos (nombre, apellido, matricula) 
            VALUES ('$nombre', '$apellido', '$matricula')";

    // Ejecutamos la consulta
    if (mysqli_query($conn, $sql)) {
        echo "✅ Registro insertado correctamente.";
    } else {
        echo "❌ Error al insertar: " . mysqli_error($conn);
    }

    // Cerramos la conexión
    $conn->close();
} else {
    echo "⚠️ Método de solicitud no permitido.";
}
?>
