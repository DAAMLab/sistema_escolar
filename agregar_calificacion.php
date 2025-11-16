<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Calificación</title>
</head>
<body>
    <h2>Formulario para agregar calificación</h2>
    <form action="guardar_calificacion.php" method="post">
        <label for="id_alumno">Alumno:</label>
        <select name="id_alumno" required>
            <?php
            $res = $conn->query("SELECT id_alumno, nombre, apellido FROM alumnos");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id_alumno']}'>{$row['nombre']} {$row['apellido']}</option>";
            }
            ?>
        </select><br><br>

        <label for="id_materia">Materia:</label>
        <select name="id_materia" required>
            <?php
            $res = $conn->query("SELECT id_materia, nombre FROM materias");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id_materia']}'>{$row['nombre']}</option>";
            }
            ?>
        </select><br><br>

        <label for="calificacion">Calificación:</label>
        <input type="number" step="0.01" name="calificacion" required><br><br>

        <label for="parcial">Parcial:</label>
        <select name="parcial" required>
            <option value="1">Parcial 1</option>
            <option value="2">Parcial 2</option>
            <option value="3">Parcial 3</option>
        </select><br><br>

        <input type="submit" value="Guardar Calificación">
    </form>
</body>
</html>
