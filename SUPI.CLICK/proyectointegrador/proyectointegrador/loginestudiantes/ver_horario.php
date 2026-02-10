<?php
session_start();
include '../Conexion/conexioninter.php';

// Verificar sesión
if (!isset($_SESSION['alumno_id'])) {
    header("Location: login.php");
    exit;
}

// Obtener info alumno y grupo
$alumno_id = (int) $_SESSION['alumno_id'];
$result = $conexion->query("SELECT nombre, grupo FROM alumnos WHERE id='$alumno_id' LIMIT 1");
if (!$result || $result->num_rows === 0) {
    echo "Alumno no encontrado.";
    exit;
}
$alumno = $result->fetch_assoc();
$grupo = $conexion->real_escape_string($alumno['grupo']);

// Días y horas para mostrar
$dias = ['Lunes','Martes','Miércoles','Jueves','Viernes'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Horario de <?php echo htmlspecialchars($alumno['nombre']); ?></title>
  <link rel="stylesheet" href="../estiloadmi.css" />
</head>
<body>

<div class="encabezadoadmi">
  <h1>Horario del Grupo <?php echo htmlspecialchars($grupo); ?></h1>
  <p>Alumno: <?php echo htmlspecialchars($alumno['nombre']); ?></p>
  <a href="logout.php" style="color:red;">Cerrar sesión</a>
</div>

<table border="1" style="width: 100%; max-width: 700px; margin: auto;">
  <tr>
    <th>Hora</th>
    <?php foreach ($dias as $dia): ?>
      <th><?php echo $dia; ?></th>
    <?php endforeach; ?>
  </tr>

  <?php
  for ($hora = 7; $hora <= 14; $hora++) {
      $hora_inicio = sprintf('%02d:00', $hora);
      $hora_fin = sprintf('%02d:00', $hora + 1);
      echo "<tr>";
      echo "<td>$hora_inicio - $hora_fin</td>";

      foreach ($dias as $dia) {
          $dia_esc = $conexion->real_escape_string($dia);
          $hora_esc = $conexion->real_escape_string(sprintf('%02d:00:00', $hora));

          // Obtener materia y aula para el grupo y día/hora dado
          $sql = "SELECT m.materia, h.aula FROM horarios h 
                  LEFT JOIN materias m ON h.materia_id = m.id
                  WHERE h.grupo='$grupo' AND h.dia='$dia_esc' AND h.hora='$hora_esc' LIMIT 1";

          $res = $conexion->query($sql);
          $materia = $aula = "";

          if ($res && $res->num_rows > 0) {
              $datos = $res->fetch_assoc();
              $materia = $datos['materia'];
              $aula = $datos['aula'];
          }

          echo "<td>" . htmlspecialchars($materia) . "<br><small>" . htmlspecialchars($aula) . "</small></td>";
      }

      echo "</tr>";
  }
  ?>
</table>

</body>
</html>
