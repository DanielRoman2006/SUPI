<?php
include '../Conexion/conexioninter.php';

// Definimos días para reutilizar
$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

// Validar y obtener el ID del maestro
$maestro_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($maestro_id <= 0) {
    die("ID de maestro inválido.");
}

// Obtener nombre del maestro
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
  <title>Editar Horario de <?php echo htmlspecialchars($maestro['nombre']); ?></title>
  <link rel="stylesheet" href="estiloadmi.css" />
  <style>
    input[type="text"] {
      text-transform: uppercase; /* Mayúsculas visuales */
    }
    
    table, th, td {
     
      padding: 5px 8px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="encabezadoadmi">
  <h1>Horario de <?php echo htmlspecialchars($maestro['nombre']); ?></h1>
</div>

<div class="menu-lateral">
  <h2>SUPI</h2>
  <a href="inicio.php">Inicio</a>
  <a href="asignar.php">Docentes</a>
  <a href="#">Grupos</a>
  <a href="Agregar_admin.php">Agregar Administrador</a>
  <a href="#">Salir</a>
</div>

<div class="contenido">
  <form action="guardar_horarios.php" method="POST">
    <input type="hidden" name="maestro_id" value="<?php echo $maestro_id; ?>" />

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
              // Escapar valores para seguridad
              $dia_esc = $conexion->real_escape_string($dia);
              $hora_esc = $conexion->real_escape_string(sprintf('%02d:00:00', $hora));

              // Consultar horario para este maestro, día y hora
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

              // Campos con mayúsculas visuales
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

    <br>
    <input type="submit" value="Guardar horario" />
  </form>
</div>

</body>
</html>
