<?php
// Conexión a la base de datos
include_once("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $fecha = date("Y-m-d");

    // Verificar si el correo ya existe
    $sql_verifica = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $result = $conn->query($sql_verifica);

    if ($result->num_rows > 0) {
        $mensaje = "<div class='alert alert-warning'>⚠️ Este correo ya está registrado.</div>";
    } else {
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena, fecha_registro) 
                VALUES ('$nombre', '$correo', '$contrasena', '$fecha')";

        if ($conn->query($sql)) {
            $mensaje = "<div class='alert alert-success'>✅ Registro exitoso. Ya puedes iniciar sesión.</div>";
        } else {
            $mensaje = "<div class='alert alert-danger'>❌ Error al registrar usuario.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Registro de Usuario</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($mensaje)) echo $mensaje; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Correo electrónico</label>
                            <input type="email" name="correo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Contraseña</label>
                            <input type="password" name="contrasena" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Registrarme</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
