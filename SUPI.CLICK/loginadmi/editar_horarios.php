<?php
include '../Conexion/conexioninter.php';

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

$maestro_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($maestro_id <= 0) {
    die("ID de maestro inválido.");
}

$result = $conexion->query("SELECT nombre FROM maestros WHERE id='$maestro_id'");
if (!$result) {
    die("Error en la consulta: " . $conexion->error);
}
$maestro = $result->fetch_assoc();
if (!$maestro) {
    die("No se encontró el maestro con ID $maestro_id");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Editar Horario</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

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
        height: 100vh; /* Ajustado a 100vh para que ocupe toda la altura */
        position: fixed;
        top: 0;
        left: 0;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        font-weight: 600;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        transition: transform 0.3s ease-in-out;
        overflow-y: auto;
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

    .menu-lateral a:hover { background-color: #136e4e; }

    .menu-lateral.show-menu {
        transform: translateX(0);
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
        margin: 0px;
        text-align: center;
        flex-grow: 1; /* Ajustado para que el título ocupe el espacio */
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
      padding-right: 20px;
      padding-left: 20px;
    }
    
    .contenido {
        padding: 20px;
    }
    
    .tabla-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
      background: linear-gradient(to bottom right, #e0f7f4, #c2e9e4);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
      margin-top: 20px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: center;
      font-size: 14px;
    }

    th {
      background-color: #0b3d2e;
      color: white;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    input[type="text"] {
      width: 90%;
      padding: 6px;
      margin: 3px 0;
      font-size: 12px;
      border: 1px solid #bbb;
      border-radius: 6px;
    }

    .form-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        margin-top: 25px;
    }

    input[type="submit"] {
        background-color: #062f22;
        color: white;
        padding: 12px 25px;
        border: none;
        font-size: 16px;
        cursor: pointer;
        border-radius: 8px;
        transition: background-color 0.3s ease;
        width: 200px;
    }

    input[type="submit"]:hover {
        background-color: #054a33;
    }

    .btn-regresar {
        padding: 12px 25px;
        border: none;
        cursor: pointer;
        width: 200px;
        border-radius: 8px;
        font-weight: bold;
        transition: background-color 0.3s ease;
        background-color: #0b3d2e;
        color: white;
        text-decoration: none;
        text-align: center;
        line-height: normal;
    }

    .btn-regresar:hover {
        background-color: #136e4e;
    }

    /* ===== RESPONSIVE ===== */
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
          z-index: 997;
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
          z-index: 1100;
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

      .content-wrapper {
          margin-left: 0;
          padding-top: 90px;
      }

      table {
          font-size: 11px;
          min-width: 600px;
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
    <h1>Horario de <?php echo htmlspecialchars($maestro['nombre']); ?></h1>
  </div>

  <div class="contenido">
    <form action="guardar_horarios.php" method="POST">
        <input type="hidden" name="maestro_id" value="<?php echo $maestro_id; ?>" />
        <div class="tabla-responsive">
            <table>
              <thead>
                <tr>
                  <th>Hora</th>
                  <?php foreach ($dias as $dia): ?>
                    <th><?php echo $dia; ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php
                for ($hora = 7; $hora <= 14; $hora++) {
                    $hora_inicio = sprintf('%02d:00', $hora);
                    $hora_fin = sprintf('%02d:00', $hora + 1);

                    echo "<tr>";
                    echo "<td>$hora_inicio - $hora_fin</td>";

                    foreach ($dias as $dia) {
                        $dia_esc = $conexion->real_escape_string($dia);
                        $hora_esc = $conexion->real_escape_string(sprintf('%02d:00:00', $hora));

                        $sql = "SELECT m.materia, h.aula, h.grupo 
                                FROM horarios h 
                                LEFT JOIN materias m ON h.materia_id = m.id 
                                WHERE h.maestro_id='$maestro_id' AND h.dia='$dia_esc' AND h.hora='$hora_esc'";

                        $res = $conexion->query($sql);

                        $materia = '';
                        $aula = '';
                        $grupo = '';

                        if ($res && $res->num_rows > 0) {
                            $datos = $res->fetch_assoc();
                            $materia = $datos['materia'];
                            $aula = $datos['aula'];
                            $grupo = $datos['grupo'];
                        }

                        echo "<td>
                                <input type='text' name='horario[$dia][$hora][materia]' value='" . htmlspecialchars($materia) . "' placeholder='Materia' /><br>
                                <input type='text' name='horario[$dia][$hora][aula]' value='" . htmlspecialchars($aula) . "' placeholder='Aula' style='width:45px;' /><br>
                                <input type='text' name='horario[$dia][$hora][grupo]' value='" . htmlspecialchars($grupo) . "' placeholder='Grupo' style='width:60px;' />
                              </td>";
                    }

                    echo "</tr>";
                }
                ?>
              </tbody>
            </table>
        </div>
        <div class="form-buttons">
            <input type="submit" value="Guardar horario" />
            <a href="asignar.php" class="btn-regresar">Regresar</a>
        </div>
    </form>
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
<?php if (isset($_GET['guardado']) && $_GET['guardado'] == 1): ?>
<script>
  alert('Horario guardado');
</script>
<?php endif; ?>
</body>
</html>