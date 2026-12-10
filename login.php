
<?php
session_start();

require_once "cone.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $clave = $_POST["clave"] ?? "";

    $sql = "SELECT id, nombre, password FROM usuarios WHERE nombre = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $nombre);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {

        if (password_verify($clave, $usuario["password"])) {

            $_SESSION["id_usuario"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];

            header("Location: bienvenida.php");
            exit();

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "El usuario no existe.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="contenedor">
        <h1>Iniciar sesión</h1>

        <?php if ($mensaje != ""): ?>
            <p><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Contraseña:</label>
            <input type="password" name="clave" required>

            <button type="submit">Entrar</button>

        </form>

        <p>¿No tienes cuenta? <a href="registro.php">Registrarse</a></p>
    </div>

</body>
</html>

