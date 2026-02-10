<?php
include '../Conexion/Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $sql = "INSERT INTO administrador (usuario, contrasena) VALUES ('$usuario', '$contrasena')";
    if ($conexion->query($sql)) {
        echo "<script>alert('Administrador agregado correctamente');</script>";
    } else {
        echo "<script>alert('Error al agregar');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Administrador</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      color: #0b3d2e;
    }

    .main-container {
      display: flex;
      min-height: 100vh;
    }

    /* ===== MENÚ LATERAL ===== */
    .menu-lateral {
      background-color: #0b3d2e;
      color: white;
      padding: 20px 10px;
      width: 220px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
      z-index: 1000;
      font-weight: 600;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .menu-lateral h2 {
      font-size: 22px;
      margin-bottom: 30px;
      margin-top: 10px;
      text-align: center;
      font-weight: 700;
      text-shadow: 1.5px 1.5px 3px rgba(0,0,0,0.6);
    }

    .menu-lateral a {
      display: block;
      width: 100%;
      padding: 10px 20px;
      margin: 8px 0;
      text-align: center;
      text-decoration: none;
      color: white;
      border-radius: 6px;
      background-color: transparent;
      transition: background 0.3s;
    }

    .menu-lateral a:hover {
      background-color: #136e4e;
    }

    /* ===== ENCABEZADO ===== */
    .encabezadoadmi {
      background-color: #0b3d2e;
      color: white;
      padding: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: fixed;
      top: 0;
      left: 220px;
      width: calc(100% - 220px);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
      z-index: 999;
      font-weight: 600;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .encabezadoadmi h1 {
      font-size: 22px;
      margin: 0;
      text-align: center;
      flex-grow: 1;
    }

    .menu-toggle {
      display: none;
      font-size: 24px;
      background: none;
      border: none;
      color: white;
      cursor: pointer;
      position: fixed;
      top: 15px;
      left: 15px;
      z-index: 1100;
    }

    /* ===== CONTENIDO PRINCIPAL ===== */
    .content-wrapper {
      flex-grow: 1;
      margin-left: 220px;
      padding-top: 100px;
    }

    .contenido {
      padding: 20px;
    }

    /* ===== FORMULARIO ===== */
    .formulario-agregar {
      background: linear-gradient(to bottom right, #e0f7f4, #c2e9e4);
      max-width: 500px;
      margin: 30px auto;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      text-align: center;
    }

    .formulario-agregar label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #062f22;
    }

    .formulario-agregar input {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .btn-agregar-form {
      background-color: #062f22;
      color: white;
      padding: 12px;
      margin-top: 20px;
      border: none;
      cursor: pointer;
      width: 100%;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .btn-agregar-form:hover {
      background-color: #054a33;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .menu-lateral {
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        height: 100vh;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        z-index: 998;
        padding-top: 60px;
      }

      .menu-lateral.show-menu {
        transform: translateX(0);
      }

      .menu-toggle {
        display: block;
      }

      .encabezadoadmi {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
      }

      .encabezadoadmi h1 {
        flex-grow: 1;
        text-align: center;
        font-size: 18px;
        margin: 0;
      }

      .content-wrapper {
        margin-left: 0;
        padding-top: 100px;
      }
    }
  </style>
</head>
<body>

  <button class="menu-toggle" onclick="toggleMenu()">☰</button>

  <div class="menu-lateral" id="menuLateral">
    <h2>SUPI</h2>
    <a href="inicio.php">Inicio</a>
    <a href="asignar.php">Docentes</a>
    <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
    <a href="Agregar_admin.php">Agregar Administrador</a>
    <a href="../index.php" onclick="return confirmarSalida()">Salir</a>
  </div>

  <div class="content-wrapper">
    <div class="encabezadoadmi">
      <h1>Agregar nuevo administrador</h1>
    </div>

    <div class="contenido">
      <div class="formulario-agregar">
        <form method="POST" action="">
          <label>Nombre de usuario:</label>
          <input type="text" name="usuario" required>

          <label>Contraseña:</label>
          <input type="password" name="contrasena" required>

          <button type="submit" class="btn-agregar-form">Agregar Administrador</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function toggleMenu() {
      const menu = document.getElementById("menuLateral");
      menu.classList.toggle("show-menu");
    }

    function confirmarSalida() {
      return confirm("¿Estás seguro de que deseas cerrar sesión?");
    }
  </script>

</body>
</html>
