<?php
include("conexion.php");

$sql = "
SELECT
    a.nombre AS nombre_alumno,
    a.apellido AS apellido_alumno,
    m.nombre AS nombre_materia,
    ma.nombre AS nombre_maestro,
    ma.apellido AS apellido_maestro,
    c.calificacion,
    c.parcial
FROM calificaciones c
JOIN alumnos a ON c.id_alumno = a.id_alumno
JOIN materias m ON c.id_materia = m.id_materia
JOIN maestros ma ON m.id_maestro = ma.id_maestro
ORDER BY a.apellido, m.nombre;
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Lista de Calificaciones</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>Alumno</th>
            <th>Materia</th>
            <th>Maestro</th>
            <th>Calificación</th>
            <th>Parcial</th>
          </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['nombre_alumno'] . " " . $row['apellido_alumno']) . "</td>
                <td>" . htmlspecialchars($row['nombre_materia']) . "</td>
                <td>" . htmlspecialchars($row['nombre_maestro'] . " " . $row['apellido_maestro']) . "</td>
                <td>" . htmlspecialchars($row['calificacion']) . "</td>
                <td>" . htmlspecialchars($row['parcial']) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No se encontraron calificaciones.";
}

$conn->close();
?>
