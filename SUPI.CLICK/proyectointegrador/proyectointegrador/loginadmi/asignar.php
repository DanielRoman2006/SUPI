<?php
include '../Conexion/conexioninter.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Docentes</title>
  <link rel="stylesheet" href="estiloadmi.css">
</head>
<body>
  <div class="encabezadoadmi">
    <h1>Sistema Universitario Privado Integral</h1>
  </div>

  <div class="menu-lateral">
    <h2>SUPI</h2>
    <a href="inicio.php">Inicio</a>
    <a href="asignar.php">Docentes</a>
    <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
    <a href="Agregar_admin.php">Agregar Administrador</a>
     <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a> 
  </div>

  <div class="contenido">
    <h1>Lista de Docentes</h1>

<div class="grid-maestros">
  <?php
  $sql = "SELECT * FROM maestros";
  $resultado = $conexion->query($sql);

  while($fila = $resultado->fetch_assoc()) {
    echo "
    <div class='tarjeta-maestro'>
      <div class='icono-maestro'></div>
      <h3>".$fila['nombre']."</h3>
      <a href='editar_horarios.php?id=".$fila['id']."' class='btn-horario'>Editar Horario</a>
     
     <a href='eliminar_maestro.php?id=".$fila['id']."' class='btn-horario' onclick=\"return confirm('¿Estás seguro de eliminar este maestro?');\">Eliminar</a>

    </div>";
  }
  ?>
</div>
<br>
<a href='agregar_maestro.php' class="btn-agregar">+ Agregar nuevo docente</a>
    <br>
    
<script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>
</body>
</html>
