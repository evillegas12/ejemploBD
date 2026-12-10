
<?php
require_once "cone.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido_paterno = trim($_POST["apellido_paterno"] ?? "");
    $apellido_materno = trim($_POST["apellido_materno"] ?? "");
    $clave = $_POST["clave"] ?? "";

    if ($nombre != "" && $apellido_paterno != "" && $apellido_materno != "" && $clave != "") {

        $hash = password_hash($clave, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $apellido_paterno, $apellido_materno, $hash);

        if ($stmt->execute()) {
            $mensaje = "Usuario registrado correctamente.";
        } else {
            $mensaje = "Error al registrar: " . $stmt->error;
        }

        $stmt->close();

    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuarios</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="contenedor">
        <h1>Registro de usuarios</h1>
        <img src="logo.jpeg" alt="Logo de la universidad" class="logo">

        <?php if ($mensaje != ""): ?>
            <p><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form method="POST" action="registro.php">

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Apellido paterno:</label>
            <input type="text" name="apellido_paterno" required>

            <label>Apellido materno:</label>
            <input type="text" name="apellido_materno" required>

            <label>Contraseña:</label>
            <input type="password" name="clave" required>

            <button type="submit">Registrarse</button>

        </form>

        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </div>

</body>
</html>
