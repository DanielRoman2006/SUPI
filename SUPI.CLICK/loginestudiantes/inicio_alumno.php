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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    /* ========== AJUSTES GENERALES ========== */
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

    /* ========== MENÚ LATERAL ========== */
    .menu-lateral {
        background-color: #0b3d2e;
        color: white;
        padding: 20px 10px;
        width: 220px;
        height: 100%;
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

    /* ========== ENCABEZADO ========== */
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
        margin: 0px;
        text-align: center;
        flex-grow: 1px;
    }

    /* ========== BOTÓN TOGGLE ========== */
    .menu-toggle {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        font-size: 28px;
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        z-index: 1100;
    }

    /* ========== CONTENIDO PRINCIPAL ========== */
    .content-wrapper {
        margin-left: 240px;
        padding: 100px 20px 20px;
        min-height: 100vh;
        background-color: #ffffff;
        box-sizing: border-box;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    /* ========== TARJETAS (MANTENIENDO TU DISEÑO) ========== */
    .tarjeta-maestro {
        background-color: #b6e2d3;
        max-width: 400px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        text-align: center;
        flex-grow: 1;
    }

    .tarjeta-maestro h3 {
        margin-top: 0;
        font-size: 24px;
        color: #0b3d2e;
    }

    /* ========== BOTÓN ========== */
    .btn-horario {
        background-color: #0b3d2e;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        font-size: 16px;
        display: inline-block;
        margin-top: 20px;
    }

    .btn-horario:hover {
        background-color: #09412e;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .menu-lateral {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background-color: #0b3d2e;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            z-index: 998;
            padding-top: 60px;
        }

        .menu-lateral.show-menu {
            transform: translateX(0);
        }

        .menu-lateral h2 {
            margin-top: 40px;
        }

        .menu-toggle {
            display: block;
        }

        .content-wrapper {
            margin-left: 0;
            padding: 100px 20px 20px;
            width: 100%;
        }

        .encabezadoadmi {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 50px;
            padding: 20px;
        }
        
        .encabezadoadmi h1 {
            flex-grow: 1;
            text-align: center;
            font-size: 18px;
            margin: 0;
        }
    }
  </style>
</head>
<body>

  <div class="encabezadoadmi">
    <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre_alumno); ?></h1>
  </div>

  <div class="menu-lateral" id="menuLateral">
    <h2>Alumno</h2>
    <a href="inicio_alumno.php">Inicio</a>
    <a href="horarios_alumnos.php">Mi Horario</a>
    <a href="buscar_maestro.php">Búsqueda</a>
    <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
  </div>

  <div class="content-wrapper">
    <div class="tarjeta-maestro">
      <h3>Consulta tu horario</h3>
      <p>Revisa tus clases, horarios y aulas.</p>
      <a href="horarios_alumnos.php" class="btn-horario">Ver Horario</a>
    </div>

    <div class="tarjeta-maestro">
      <h3>Búsqueda de Maestro</h3>
      <p>Busca a cualquier maestro y consulta su horario.</p>
      <a href="buscar_maestro.php" class="btn-horario">Buscar Maestro</a>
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