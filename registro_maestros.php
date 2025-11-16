<?php
include_once "conexion.php";
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"] ?? '';
    $apellido = $_POST["apellido"] ?? '';
    $correo = $_POST["correo"] ?? '';
    $materia_id = $_POST["materia_id"] ?? '';

    if ($nombre && $apellido && $correo && $materia_id) {
        $stmt = $conn->prepare("INSERT INTO maestros (nombre, apellido, correo) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $nombre, $apellido, $correo);
            if ($stmt->execute()) {
                $id_maestro = $stmt->insert_id;
                $update = $conn->prepare("UPDATE materias SET id_maestro = ? WHERE id_materia = ?");
                if ($update) {
                    $update->bind_param("ii", $id_maestro, $materia_id);
                    $update->execute();
                    $update->close();
                }
                $mensaje = "✅ Maestro registrado correctamente.";
            } else {
                $mensaje = "❌ Error al guardar maestro: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = "❌ Error al preparar la consulta: " . $conn->error;
        }
    } else {
        $mensaje = "❌ Por favor complete todos los campos.";
    }
}

$materias = $conn->query("SELECT id_materia, nombre FROM materias");
if (!$materias) {
    die("Error al obtener materias: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Maestro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #eef1f5; }
        .container { margin-top: 100px; } /* espacio para navbar fijo */
        .card { padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<!-- Navbar (copiado de tu dashboard) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Sistema Escolar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
                <?= htmlspecialchars($_SESSION['usuario']) ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light">Cerrar sesión</a>
        </div>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <h3 class="text-center mb-4">Registrar Maestro</h3>

                <?php if ($mensaje): ?>
                    <div class="alert alert-info text-center"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required
                               value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required
                               value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required
                               value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Materia</label>
                        <select name="materia_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while ($fila = $materias->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($fila['id_materia']) ?>"
                                    <?= (isset($_POST['materia_id']) && $_POST['materia_id'] == $fila['id_materia']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fila['nombre']) ?>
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
