<?php
session_start();
include '../Conexion/conexioninter.php';

if (!isset($_SESSION['maestro_id'])) {
  header("Location: ./logindocente/docentesinicio.php");
  exit();
}

$maestro_id = (int) $_SESSION['maestro_id'];

// Consulta con JOIN para obtener nombre de materia correcto
$sql = "
  SELECT h.dia, h.hora, h.aula, h.grupo, m.materia
  FROM horarios h
  LEFT JOIN materias m ON h.materia_id = m.id
  WHERE h.maestro_id = $maestro_id
  ORDER BY FIELD(h.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), h.hora
";

$resultado = $conexion->query($sql);

// Organizar resultados en un arreglo
$horario = [];
if ($resultado && $resultado->num_rows > 0) {
  while ($fila = $resultado->fetch_assoc()) {
    $hora = (int)date('G', strtotime($fila['hora'])); // 7,8,...14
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
  <meta charset="UTF-8">
  <title>Mi Horario</title>
  <link rel="stylesheet" href="estiloadmi.css">
</head>
<body>

  <div class="encabezadoadmi">
    <h1>Mi Horario</h1>
  </div>

  <div class="menu-lateral">
    <h2>Docente</h2>
    <a href="inicio.php">Inicio</a>
    <a href="horarios_docente.php">Mi Horario</a>
  <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
  </div>

  <div class="contenido">
    <table border="1">
      <tr>
        <th>Hora</th>
        <th>Lunes</th>
        <th>Martes</th>
        <th>Miércoles</th>
        <th>Jueves</th>
        <th>Viernes</th>
      </tr>

      <?php
      $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
      for ($hora = 7; $hora <= 14; $hora++) {
        echo "<tr>";
        echo "<td>" . sprintf('%02d:00', $hora) . "</td>";

        foreach ($dias as $dia) {
          if (isset($horario[$dia][$hora])) {
            $dato = $horario[$dia][$hora];
            echo "<td>
                    <div>" . htmlspecialchars($dato['materia']) . "</div>
                    <div style='font-size: 0.85em; color: #333;'>" . htmlspecialchars($dato['aula']) . "</div>
                    <div style='font-size: 0.85em; color: #555;'>" . htmlspecialchars($dato['grupo']) . "</div>
                  </td>";
          } else {
            echo "<td></td>";
          }
        }

        echo "</tr>";
      }
      ?>
    </table>
  </div>
  <script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>

</body>
</html>
