<?php
session_start();
if (!isset($_SESSION['maestro_id'])) {
    header("Location: ../logindocente/inicio.php");
    exit();
}
$nombre_docente = $_SESSION['nombre_docente'] ?? 'Docente';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Panel Docente</title>
  <link rel="stylesheet" href="estiloadmi.css" />
</head>
<body>

<!-- Encabezado igual -->
<div class="encabezadoadmi">
  <h1>Bienvenido, <?php echo htmlspecialchars($nombre_docente); ?></h1>
</div>

<!-- Menú lateral igual -->
<div class="menu-lateral">
  <h2>SIE</h2>
  <a href="#">Inicio</a>
  <a href="horarios_docente.php">Mi Horario</a>
 <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
</div>

<!-- Contenido con margen para no tapar menu lateral -->
<div class="contenido">
  <div class="tarjeta-maestro">
    <h3>Consulta tu horario</h3>
    <p>Visualiza tus clases asignadas y horarios.</p>
    <a href="horarios_docente.php" class="btn-horario">Ver Horario</a>
  </div>


<script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>

</body>
</html>
