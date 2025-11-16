<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "conexion.php";
session_start();

$mensaje = "";

// Obtener la lista de maestros desde la tabla `maestros`
$profesores = $conn->query("SELECT id_maestro, nombre, apellido FROM maestros");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"] ?? '';
    $id_maestro = $_POST["id_maestro"] ?? null;

    if ($nombre && $id_maestro) {
        $stmt = $conn->prepare("INSERT INTO materias (nombre, id_maestro) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("si", $nombre, $id_maestro);
            if ($stmt->execute()) {
                $mensaje = "✅ Materia registrada correctamente.";
            } else {
                $mensaje = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = "❌ Error al preparar la consulta: " . $conn->error;
        }
    } else {
        $mensaje = "❌ Por favor llena todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Materia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #eef1f5; }
        .container { margin-top: 100px; } /* espacio para navbar fijo */
        .card { padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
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
        <li class="nav-item"><a class="nav-link" href="index2.php">Alumnos</a></li>
        <li class="nav-item"><a class="nav-link" href="registro_materia.php">Materias</a></li>
        <li class="nav-item"><a class="nav-link" href="registro_calificacion.php">Calificaciones</a></li>
        <li class="nav-item"><a class="nav-link" href="registro_maestros.php">Maestros</a></li>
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
                <h3 class="text-center mb-4">Registrar Materia</h3>
                <?php if ($mensaje): ?>
                    <div class="alert alert-info text-center"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>
                <form method="post" action="">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la materia</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profesor que la imparte</label>
                        <select name="id_maestro" class="form-select" required>
                            <option value="">Selecciona un profesor</option>
                            <?php while ($row = $profesores->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($row['id_maestro']) ?>">
                                    <?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
