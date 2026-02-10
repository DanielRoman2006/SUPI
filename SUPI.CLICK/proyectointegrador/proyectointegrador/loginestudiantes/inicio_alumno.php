<?php
session_start();
if (!isset($_SESSION['alumno_id'])) {
    header("Location: ../loginalumno/inicio.php");
    exit();
}
$nombre_alumno = $_SESSION['nombre_alumno'] ?? 'Alumno';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Panel Alumno</title>
  <link rel="stylesheet" href="estiloes.css" />
</head>
<body>

<!-- Encabezado fijo arriba -->
<div class="encabezadoadmi">
  <h1>Bienvenido, <?php echo htmlspecialchars($nombre_alumno); ?></h1>
</div>

<!-- Menú lateral fijo a la izquierda -->
<div class="menu-lateral">
  <h2>Alumno</h2>
  <a href="inicio_alumno.php">Inicio</a>
  <a href="horarios_alumnos.php">Mi Horario</a>
  <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
</div>

<!-- Contenido principal con margen para no tapar menú -->
<div class="contenido">
  <div class="tarjeta-maestro">
    <h3>Consulta tu horario</h3>
    <p>Revisa tus clases, horarios y aulas.</p>
    <a href="horarios_alumnos.php" class="btn-horario">Ver Horario</a>
  </div>
</div>

<script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>

</body>
</html>
