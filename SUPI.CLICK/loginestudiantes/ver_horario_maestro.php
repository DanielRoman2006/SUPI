<?php
session_start();
include '../Conexion/conexioninter.php';

if (!isset($_SESSION['alumno_id'])) {
    header("Location: ../loginalumno/inicio.php");
    exit();
}

$nombre_alumno = $_SESSION['nombre_alumno'] ?? 'Alumno';

$busqueda = $_GET['busqueda'] ?? '';
$maestro_id = (int)($_GET['id'] ?? 0);
$maestro = null;
$horario = [];

// Buscar maestros por nombre
$sql_busqueda = "SELECT * FROM maestros WHERE nombre LIKE '%" . $conexion->real_escape_string($busqueda) . "%' ORDER BY nombre";
$resultado_busqueda = $conexion->query($sql_busqueda);

// Si hay ID, consultar el horario de ese maestro
if ($maestro_id > 0) {
    $sql_maestro = "SELECT nombre FROM maestros WHERE id = $maestro_id";
    $resultado_maestro = $conexion->query($sql_maestro);
    if ($resultado_maestro && $resultado_maestro->num_rows > 0) {
        $maestro = $resultado_maestro->fetch_assoc();

        $sql_horario = "
            SELECT h.dia, h.hora, h.aula, h.grupo, m.materia
            FROM horarios h
            LEFT JOIN materias m ON h.materia_id = m.id
            WHERE h.maestro_id = $maestro_id
            ORDER BY FIELD(h.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), h.hora
        ";

        $resultado_horario = $conexion->query($sql_horario);
        if ($resultado_horario && $resultado_horario->num_rows > 0) {
            while ($fila = $resultado_horario->fetch_assoc()) {
                $hora = (int)date('G', strtotime($fila['hora']));
                $dia = $fila['dia'];
                $horario[$dia][$hora] = [
                    'materia' => $fila['materia'] ?? 'Sin materia',
                    'aula' => $fila['aula'],
                    'grupo' => $fila['grupo']
                ];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Búsqueda de Maestro</title>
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
      }
      
      /* ========== FORMULARIO DE BÚSQUEDA ========== */
      .form-busqueda {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        align-items: center;
      }
      
      .form-busqueda input[type="text"] {
        flex-grow: 1;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        max-width: 400px;
      }

      .form-busqueda .btn-horario {
        padding: 9px 15px;
        margin: 0;
        align-self: stretch;
        background-color: #0b3d2e;
        color: white;
        border: none;
        border-radius: 6px;
      }

      /* ========== TABLAS ========== */
      .table-responsive {
        overflow-x: auto;
        margin-top: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      }

      table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px; /* Para que la tabla de horario no se comprima demasiado */
      }
      
      table.lista-maestros {
          min-width: unset;
      }

      th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
        font-size: 14px;
      }

      th {
        background-color: #0b3d2e;
        color: white;
        font-weight: bold;
        white-space: nowrap;
      }
      
      .btn-horario {
          background-color: #0b3d2e;
          color: white;
          padding: 12px 20px;
          text-decoration: none;
          border-radius: 6px;
          font-weight: bold;
          font-size: 16px;
          display: inline-block;
      }

      .btn-horario:hover {
          background-color: #09412e;
      }
      
      .table-responsive td div {
          font-size: 12px;
          line-height: 1.2;
      }

      /* ========== RESPONSIVE PARA MÓVIL ========== */
      @media (max-width: 768px) {
          .menu-lateral {
              transform: translateX(-100%);
              transition: transform 0.3s ease-in-out;
              width: 220px;
              padding-top: 60px;
          }

          .menu-lateral.show-menu {
              transform: translateX(0);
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
              left: 0;
              width: 100%;
              display: flex;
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
          
          .form-busqueda {
            flex-direction: column;
            align-items: stretch;
          }
          
          .form-busqueda .btn-horario {
            width: 100%;
          }
          
          .form-busqueda input[type="text"] {
            max-width: 100%;
          }
      }
    </style>
</head>
<body>

  <div class="encabezadoadmi">
    <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    <h1>Búsqueda de Maestro</h1>
  </div>

  <div class="menu-lateral" id="menuLateral">
    <h2>Alumno</h2>
    <a href="inicio_alumno.php">Inicio</a>
    <a href="horarios_alumnos.php">Mi Horario</a>
    <a href="buscar_maestro.php">Búsqueda</a>
    <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
  </div>

  <div class="content-wrapper">
    <form class="form-busqueda" method="GET" action="">
      <input type="text" name="busqueda" placeholder="Nombre del maestro" value="<?php echo htmlspecialchars($busqueda); ?>" >
      <button type="submit" class="btn-horario">Buscar</button>
    </form>

    <?php if ($maestro_id === 0 && $resultado_busqueda && $resultado_busqueda->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="lista-maestros">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php while($fila = $resultado_busqueda->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                <td><a href="?id=<?php echo $fila['id']; ?>&busqueda=<?php echo urlencode($busqueda); ?>" class="btn-horario">Ver Horario</a></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php elseif ($maestro_id === 0 && $busqueda !== ''): ?>
      <p>No se encontraron maestros con ese nombre.</p>
    <?php endif; ?>

    <?php if ($maestro): ?>
      <h2 style="margin-top: 40px;">Horario de <?php echo htmlspecialchars($maestro['nombre']); ?></h2>
      <div class="table-responsive">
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
            for ($hora = 7; $hora <= 13; $hora++) {
                echo "<tr>";
                echo "<td>" . sprintf('%02d:00', $hora) . "</td>";
                foreach ($dias as $dia) {
                    if (isset($horario[$dia][$hora])) {
                        $dato = $horario[$dia][$hora];
                        echo "<td>
                                <div>" . htmlspecialchars($dato['materia']) . "</div>
                                <div>" . htmlspecialchars($dato['aula']) . "</div>
                                <div>" . htmlspecialchars($dato['grupo']) . "</div>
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
      </div>
    <?php endif; ?>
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