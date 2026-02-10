<?php
session_start();
include '../Conexion/conexioninter.php';

if (!isset($_SESSION['maestro_id'])) {
    header("Location: docentesinicio.php");
    exit();
}

$maestro_id = (int) $_SESSION['maestro_id'];
$nombre = $_SESSION['nombre_docente'] ?? 'Docente';

$sql = "
    SELECT h.dia, h.hora, h.aula, h.grupo, m.materia
    FROM horarios h
    LEFT JOIN materias m ON h.materia_id = m.id
    WHERE h.maestro_id = $maestro_id
    ORDER BY FIELD(h.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), h.hora
";

$resultado = $conexion->query($sql);
$horario = [];
if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $hora = (int)date('G', strtotime($fila['hora']));
        $dia = $fila['dia'];
        $horario[$dia][$hora] = [
            'materia' => $fila['materia'] ?? 'Sin materia',
            'aula' => $fila['aula'],
            'grupo' => $fila['grupo']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mi Horario</title>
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
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3); /* sombra más marcada */
    z-index: 1000;
    font-weight: 600; /* texto un poco más negrita */
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5); /* sombra en texto para profundidad */
}

   .menu-lateral h2 {
    font-size: 22px;
    margin-bottom: 30px;
    text-align: center;
    font-weight: 700; /* negrita más fuerte */
    text-shadow: 1.5px 1.5px 3px rgba(0,0,0,0.6);
}
    .menu-lateral a {
    display: block;       /* hace que cada enlace ocupe toda la línea y se muestre uno debajo del otro */
    width: 100%;          /* opcional: que ocupe todo el ancho del menú */
    padding: 10px 20px;   /* para que tengan espacio dentro */
    margin: 8px 0;        /* separación vertical entre enlaces */
    text-align: center;   /* opcional, para centrar texto dentro del enlace */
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
    padding:  25px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: fixed;
    top: 0;
    left: 220px;
    width: calc(100% - 220px);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3); /* sombra más fuerte debajo */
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

    /* ========== CONTENIDO ========== */
    .content-wrapper {
      margin-left: 220px;
      margin-top: 60px;
      padding: 20px;
      width: calc(100% - 220px);
      overflow-x: visible;
    }

    .contenido {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      overflow-x: auto;
    }

    /* ========== TABLA ========== */
    table {
      width: 100%;
      border-collapse: collapse;
      max-width: 100%;
      min-width: 700px;
      margin-top: 50px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
      font-size: 14px;
    }

    th {
      background-color: #0b3d2e;
      color: white;
      white-space: nowrap;
    }

    .celda-horario {
      font-weight: bold;
      color: #0b3d2e;
    }

    .detalle-celda {
      font-size: 0.85em;
      color: #444;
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
        position: fixed;
        top: 10px;
        left: 10px;
        z-index: 1000;
        background: none;
        border: none;
        color: white;
        font-size: 25px;
        cursor: pointer;
      }

      .content-wrapper {
        margin-left: 0;
        padding-top: 60px;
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
      }

      .encabezadoadmi h1 {
        flex-grow: 1;
        text-align: center;
        font-size: 18px;
        margin: 0;
      }

      .contenido {
        margin-top: 10px;
        padding: 15px 10px;
      }

      table {
        min-width: 600px;
      }

      th, td {
        font-size: 13px;
        padding: 8px;
      }

      .menu-lateral a {
        font-size: 15px;
        padding: 8px 15px;
      }

      .menu-lateral h2 {
        font-size: 18px;
      }
    }
  </style>
</head>
<body>

  <button class="menu-toggle" onclick="toggleMenu()">☰</button>

  <nav class="menu-lateral" id="menuLateral">
    <h2>SUPI</h2>
    <a href="inicio.php">Inicio</a>
    <a href="horarios_docente.php">Mi Horario</a>
    <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
  </nav>

  <header class="encabezadoadmi">
    <h1>HORARIO</h1>
  </header>

  <div class="content-wrapper">
    <main class="contenido">
      <table>
        <thead>
          <tr>
            <th>Hora</th>
            <th>Lunes</th>
            <th>Martes</th>
            <th>Miércoles</th>
            <th>Jueves</th>
            <th>Viernes</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
          for ($hora = 7; $hora <= 14; $hora++) {
              echo "<tr><td>" . sprintf('%02d:00', $hora) . "</td>";
              foreach ($dias as $dia) {
                  if (isset($horario[$dia][$hora])) {
                      $dato = $horario[$dia][$hora];
                      echo "<td>
                              <div class='celda-horario'>" . htmlspecialchars($dato['materia']) . "</div>
                              <div class='detalle-celda'>" . htmlspecialchars($dato['aula']) . "</div>
                              <div class='detalle-celda'>" . htmlspecialchars($dato['grupo']) . "</div>
                            </td>";
                  } else {
                      echo "<td></td>";
                  }
              }
              echo "</tr>";
          }
          ?>
        </tbody>
      </table>

      <button id="btnEnviarCorreo" class="btn-horario">Enviar horario por correo</button>
    </main>
  </div>

  <script>
    function toggleMenu() {
      const menu = document.getElementById('menuLateral');
      menu.classList.toggle('show-menu');
    }

    function confirmarSalida() {
      return confirm("¿Estás seguro de que deseas cerrar sesión?");
    }

    document.getElementById('btnEnviarCorreo').addEventListener('click', () => {
      let correo = prompt("Por favor, ingresa tu correo electrónico:");
      if (correo) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(correo)) {
          alert("Correo inválido.");
          return;
        }

        fetch('enviar_horario.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ correo: correo })
        })
        .then(res => res.json())
        .then(data => {
          alert(data.success ? "Horario enviado exitosamente a " + correo : "Error: " + data.message);
        })
        .catch(() => alert("Error al enviar el correo."));
      }
    });
  </script>
</body>
</html>
