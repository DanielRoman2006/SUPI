<?php
include '../Conexion/conexioninter.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Maestros</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="sidebar">
  <h2>Administrador</h2>
  <a href="panel_admin.php">🏠 Inicio</a>
  <a href="admin_maestros.php">📄 Maestros</a>
  <a href="admin_horarios.php">🕒 Horarios</a>
  <a href="cerrar_sesion.php">🚪 Salir</a>
</div>

<div class="content">
  <h1>Maestros Registrados</h1>

  <form method="POST">
    Nombre: <input type="text" name="nombre" required>
    Usuario: <input type="text" name="usuario" required>
    Contraseña: <input type="password" name="contrasena" required>
    <input type="submit" value="Agregar">
  </form>

  <?php
include '../Conexion/conexioninter.php';

if ($conexion->connect_error) {
  die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST['nombre'];
  $usuario = $_POST['usuario'];
  $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

  $stmt = $conexion->prepare("INSERT INTO maestros (nombre, usuario, contrasena) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $nombre, $usuario, $contrasena);
  $stmt->execute();
  $stmt->close();

  header("Location: admin_maestros.php");
}

$result = $conexion->query("SELECT * FROM maestros");
while ($row = $result->fetch_assoc()) {
  echo "<p>".$row['Nombre']." ".$row['Usuario']."</p>";
}
?>

</div>

</body>
</html>
