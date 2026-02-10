<?php
include '../../Conexion/conexioninter.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Grupos</title>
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
    <a href="Crear_horario_grupo.php">Grupos</a> <!-- Aquí enlazas a esta página -->
    <a href="../Agregar_admin.php">Agregar Administrador</a>
     <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a> 
  </div>

  <div class="contenido">
    <h1>Lista de Grupos</h1>

    <div class="grid-maestros"><!-- Usamos la misma clase para diseño en grid -->
      <?php
      $sql = "SELECT * FROM grupos";
      $resultado = $conexion->query($sql);

      while($fila = $resultado->fetch_assoc()) {
        echo "
        <div class='tarjeta-maestro'>
          <h3>".$fila['nombre_grupo']."</h3>
          <a href='Editar_horario_grupo.php?id=".$fila['id']."' class='btn-horario'>Editar Horario</a>
          <a href='eliminar_grupo.php?id=".$fila['id']."' class='btn-horario' onclick=\"return confirm('¿Estás seguro de eliminar este grupo?');\">Eliminar</a>
        </div>";
      }
      ?>
    </div>
    <br>
    <a href='Agregar_grupos.php' class='btn-agregar'>+ Agregar nuevo grupo</a>
  </div>
  <script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>
</body>
</html>
