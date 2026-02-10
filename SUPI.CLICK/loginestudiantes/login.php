<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login Alumno</title>
  <link rel="stylesheet" href="estilo.css">

</head>
<body>

<div class="encabezadoadmi">
  <h1>Sistema Universitario Privado Integral</h1>
</div>


  <div class="login-container">
    <h2>Iniciar Sesión Alumno</h2>
    <form action="validar_alumno.php" method="POST">
        <?php
            if (isset($_GET['error'])) 
            {
                echo "<p style='color: red; font-weight: bold; text-align:center;'>" . htmlspecialchars($_GET['error']) . "</p>";
            }
        ?>
      <label for="matricula">Matrícula:</label>
      <input type="text" name="matricula" id="matricula" required>

      <label for="contraseña">Contraseña:</label>
      <input type="password" name="contraseña" id="contraseña" required>

      <button type="submit">Ingresar</button>
    </form>
  </div>
</div>

</body>
</html>
