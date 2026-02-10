<!--el inicio de la pagina despues del login-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aministrador</title>
    <link rel="stylesheet" href="estiloadmi.css">
</head>
<body>
     <div class="encabezadoadmi">
        <h1>Sistema Universitario Privado Integral</h1>
    </div>
      <div class="menu-lateral">
    <h2>SUPI</h2>
    <a href="../inicio.php">Inicio</a>
    <a href="asignar.php">Docentes</a>
     <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
    <a href="Agregar_admin.php">Agregar Administrador</a>
    <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a> 
  </div>
  <div class="contenido">
  <div class="tarjeta-maestro">
    <h3>Docentes</h3>
    <p>Editar horarios , eliminar docente.</p>
    <a href="asignar.php" class="btn-horario">Ver Horario</a>
  </div>

  <div class="tarjeta-maestro">
    <h3>editar horario grupos</h3>
    <p>edita horarios, guarda horario .</p>
    <a href="Agregar_grupos/Crear_horario_grupo.php" class="btn-horario">Ver Horario</a>
  </div>
    
  <div class="tarjeta-maestro">
    <h3>Agregar administrador</h3>
    <p>Agrega a un administrador nuevo .</p>
    <a href="agregar_admin.php" class="btn-horario">Agregar</a>
  </div>

</div>
  <script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>
</body>
</html>