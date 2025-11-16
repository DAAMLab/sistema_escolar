<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "conexion.php";

session_start(); // Asegúrate de iniciar sesión si usas $_SESSION

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_alumno = $_POST["id_alumno"] ?? null;
    $id_materia = $_POST["id_materia"] ?? null;
    $calificacion = $_POST["calificacion"] ?? null;

    if ($id_alumno && $id_materia && $calificacion !== null) {
        $stmt = $conn->prepare("INSERT INTO calificaciones (id_alumno, id_materia, calificacion) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iid", $id_alumno, $id_materia, $calificacion);
            if ($stmt->execute()) {
                $mensaje = "✅ Calificación registrada correctamente.";
            } else {
                $mensaje = "❌ Error al guardar calificación: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = "❌ Error al preparar la consulta: " . $conn->error;
        }
    } else {
        $mensaje = "❌ Por favor llena todos los campos.";
    }
}

$alumnos = $conn->query("SELECT id_alumno AS id, nombre, apellido FROM alumnos");
$materias = $conn->query("SELECT id_materia AS id, nombre FROM materias");

$sql = "
    SELECT c.id_calificacion, a.nombre AS alumno_nombre, a.apellido AS alumno_apellido,
           m.nombre AS materia_nombre, c.calificacion
    FROM calificaciones c
    INNER JOIN alumnos a ON c.id_alumno = a.id_alumno
    INNER JOIN materias m ON c.id_materia = m.id_materia
    ORDER BY c.id_calificacion DESC
";
$calificaciones = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Calificación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #eef1f5; }
        .container { margin-top: 100px; } /* espacio para navbar fijo */
        .card { padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;}
        table { background: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Sistema Escolar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index2.php">Alumnos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="registro_materia.php">Materias</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="registro_calificacion.php">Calificaciones</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="registro_maestros.php">Maestros</a>
        </li>
      </ul>

      <span class="navbar-text text-white me-3">
        <?= htmlspecialchars($_SESSION['usuario'] ?? 'Usuario') ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container">

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <h3 class="text-center mb-4">Registrar Calificación</h3>

                <?php if ($mensaje): ?>
                    <div class="alert alert-info text-center"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Alumno</label>
                        <select name="id_alumno" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while ($alumno = $alumnos->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($alumno['id']) ?>"
                                    <?= (isset($_POST['id_alumno']) && $_POST['id_alumno'] == $alumno['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Materia</label>
                        <select name="id_materia" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while ($materia = $materias->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($materia['id']) ?>"
                                    <?= (isset($_POST['id_materia']) && $_POST['id_materia'] == $materia['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($materia['nombre']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Calificación</label>
                        <input type="number" step="0.1" min="0" max="10" name="calificacion" class="form-control"
                            value="<?= htmlspecialchars($_POST['calificacion'] ?? '') ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </form>
            </div>
        </div>
    </div>

    <?php if ($calificaciones && $calificaciones->num_rows > 0): ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <h4 class="mb-4 text-center">Calificaciones Registradas</h4>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Alumno</th>
                            <th>Materia</th>
                            <th>Calificación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = $calificaciones->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['id_calificacion']) ?></td>
                            <td><?= htmlspecialchars($fila['alumno_nombre'] . ' ' . $fila['alumno_apellido']) ?></td>
                            <td><?= htmlspecialchars($fila['materia_nombre']) ?></td>
                            <td><?= htmlspecialchars($fila['calificacion']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
