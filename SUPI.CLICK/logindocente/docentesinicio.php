<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión Docente</title>
    <link rel="stylesheet" href="../loginadmi/estilo.css">
</head>
<body>
    <div class="encabezado">
        <h1>Sistema Universitario Privado Integral</h1>
    </div>

    <div class="contenedor-principal">
        <h2>Iniciar Sesión Docente</h2>
        

        <?php
        if (isset($_GET['error'])) {
            echo "<p style='color: red; font-weight: bold; text-align:center;'>".$_GET['error']."</p>";
        }
        ?>

       
            <form action="../Conexion/validar_docente.php" method="POST" class="formulario">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>

            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
