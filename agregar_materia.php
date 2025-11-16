<?php
$conn = new mysqli("localhost", "root", "dIeg03101", "sistema_escolar");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener maestros
$maestros = $conn->query("SELECT id_maestro, nombre, apellido FROM maestros");
?>

<h2>Agregar Materia</h2>
<form method="POST" action="guardar_materia.php">
    <label>Nombre de la Materia:</label>
    <input type="text" name="nombre" required><br><br>

    <label>Maestro:</label>
    <select name="id_maestro" required>
        <?php while($m = $maestros->fetch_assoc()): ?>
            <option value="<?= $m['id_maestro'] ?>">
                <?= htmlspecialchars($m['nombre'] . " " . $m['apellido']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>
