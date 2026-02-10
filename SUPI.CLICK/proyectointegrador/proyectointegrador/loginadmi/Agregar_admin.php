<?php
include '../Conexion/Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena']; // sin encriptar

    $sql = "INSERT INTO administrador (usuario, contrasena) VALUES ('$usuario', '$contrasena')";
    if ($conexion->query($sql)) {
        echo "<script>alert('Administrador agregado correctamente');</script>";
    } else {
        echo "<script>alert('Error al agregar');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Administrador</title>
    <link rel="stylesheet" href="estiloadmi.css">
</head>
<body>
    <div class="encabezadoadmi">
        <h1>Agregar nuevo administrador</h1>
    </div>

    <div class="menu-lateral">
        <h2>SUPI</h2>
        <a href="inicio.php">Inicio</a>
        <a href="asignar.php">Docentes</a>
        <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
        <a href="agregar_admin.php">Agregar Administrador</a>
        <a href="../index.php" onclick="return confirmarSalida()">Salir</a>
    </div>

    <div class="contenido">
        <div class="formulario-agregar">
            <form method="POST" action="">
                <label>Nombre de usuario:</label>
                <input type="text" name="usuario" required>

                <label>Contraseña:</label>
                <input type="password" name="contrasena" required>

                <button type="submit" class="btn-agregar-form">Agregar Administrador</button>
            </form>
        </div>
    </div>
</body>
</html>
