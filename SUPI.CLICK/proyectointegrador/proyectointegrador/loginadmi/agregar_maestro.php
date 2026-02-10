<?php
include '../Conexion/conexioninter.php';//conexion

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $sql = "INSERT INTO maestros (nombre, usuario, contrasena) VALUES ('$nombre', '$usuario', '$contrasena')";//agregar maestro a la tabla

    if ($conexion->query($sql) === TRUE) {
        header("Location: asignar.php"); // Redirecciona de regreso a la lista de docentes
    } else {
        echo "Error al agregar maestro: " . $conexion->error;
    }

    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Maestro</title>
    <link rel="stylesheet" href="estiloadmi.css">
</head>
<body>
    <div class="encabezadoadmi">
        <h1>Sistema Universitario Privado Integral</h1>
    </div>

    <div class="menu-lateral">
        <h2>SIE</h2>
        <a href="inicio.php">Inicio</a>
        <a href="asignar.php">Docentes</a>
        <a href="#">Grupos</a>
         <a href="Agregar_admin.php">Agregar Administrador</a>
        <a href="#">Salir</a>
    </div>

    <div class="contenido">
  <h1>Agregar nuevo maestro</h1>

  <div class="formulario-agregar">
    <form method="POST" action="">
      <label for="nombre">Nombre:</label>
      <input type="text" name="nombre" id="nombre" required>

      <label for="usuario">Usuario:</label>
      <input type="text" name="usuario" id="usuario" required>

      <label for="contrasena">Contraseña:</label>
      <input type="password" name="contrasena" id="contrasena" required>

      <input type="submit" value="Agregar Maestro" class="btn-agregar-form">
    </form>
  </div>
</div>

</body>
</html>
