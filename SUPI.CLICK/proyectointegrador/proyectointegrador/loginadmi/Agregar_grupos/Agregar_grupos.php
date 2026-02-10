<?php
include '../../Conexion/conexioninter.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_grupo = $_POST['nombre_grupo'];

    // Puedes agregar validación aquí (no vacío, único, etc.)

    $sql = "INSERT INTO grupos (nombre_grupo) VALUES (?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $nombre_grupo);

    if ($stmt->execute()) {
        header("Location: grupos.php");
        exit;
    } else {
        echo "Error al agregar grupo: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Grupo</title>
  <link rel="stylesheet" href="../estiloadmi.css">
</head>
<body>
  <div class="encabezadoadmi">
    <h1>Sistema Universitario Privado Integral</h1>
  </div>

  <div class="menu-lateral">
    <h2>SUPI</h2>
    <a href="../inicio.php">Inicio</a>
    <a href="../asignar.php">Docentes</a>
    <a href="#">Grupos</a>
    <a href="../Agregar_admin.php">Agregar Administrador</a>
    <a href="#">Salir</a>
  </div>

  <div class="contenido">
    <h1>Agregar nuevo grupo</h1>

    <div class="formulario-agregar">
      <form method="POST" action="">
        <label for="nombre_grupo">Nombre del grupo:</label>
        <input type="text" id="nombre_grupo" name="nombre_grupo" required>

        <input type="submit" value="Agregar Grupo" class="btn-agregar-form">
      </form>
    </div>
  </div>
</body>
</html>
