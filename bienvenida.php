
<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenida</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="contenedor">
        <h1>Bienvenido</h1>

        <p>
            Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.
            Has iniciado sesión correctamente.
        </p>

        <a href="logout.php">Cerrar sesión</a>
    </div>

</body>
</html>
