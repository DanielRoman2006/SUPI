<?php
include '../../Conexion/conexioninter.php';

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

$grupo_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($grupo_id <= 0) {
    die("ID de grupo inválido.");
}

$resGrupo = $conexion->query("SELECT nombre_grupo FROM grupos WHERE id = $grupo_id LIMIT 1");
if (!$resGrupo || $resGrupo->num_rows == 0) {
    die("No se encontró el grupo.");
}
$grupo = $resGrupo->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Editar horario del grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></title>
<link rel="stylesheet" href="estiloadmi.css" />
<style>
input[type="text"] {
    text-transform: uppercase; /* Muestra en mayúsculas mientras se escribe */
}
</style>
</head>
<body>

<div class="encabezadoadmi">
  <h2>Horario grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></h2>
</div>

<div class="menu-lateral">
  <h2>SUPI</h2>
  <a href="../inicio.php">Inicio</a>
  <a href="../asignar.php">Docentes</a>
  <a href="#">Grupos</a>
  <a href="../Agregar_admin.php">Agregar administrador</a>
  <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
</div>

<div class="contenido">

<form action="guardar_horarios_grupo.php" method="POST">
    <input type="hidden" name="grupo_id" value="<?php echo $grupo_id; ?>" />

    <table>
        <thead>
            <tr>
                <th>Hora</th>
                <?php foreach ($dias as $dia): ?>
                    <th><?php echo htmlspecialchars($dia); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php
        for ($hora = 7; $hora <= 14; $hora++) {
            $hora_formato = sprintf('%02d:00:00', $hora);
            echo "<tr>";
            echo "<td>$hora:00 - " . ($hora + 1) . ":00</td>";

            foreach ($dias as $dia) {
              $sql = "SELECT 
    hg.aula, 
    m.nombre AS nombre_maestro, 
    mat.materia,
    hg.maestro_id,
    hg.materia_id
FROM horarios_grupos hg
LEFT JOIN maestros m ON hg.maestro_id = m.id
LEFT JOIN materias mat ON hg.materia_id = mat.id
WHERE hg.grupo_id = ? AND hg.dia = ? AND hg.hora = ? LIMIT 1";

                $stmt = $conexion->prepare($sql);
                if (!$stmt) {
                    die("Error en prepare: " . $conexion->error);
                }
                $stmt->bind_param("iss", $grupo_id, $dia, $hora_formato);
                $stmt->execute();
                $result = $stmt->get_result();

                $materia = '';
                $aula = '';
                $nombre_maestro = '';
                $maestro_id = '';
                $materia_id = '';

                if ($result && $result->num_rows > 0) {
                    $fila = $result->fetch_assoc();
                    $materia = $fila['materia'] ?? '';
                    $aula = $fila['aula'] ?? '';
                    $nombre_maestro = $fila['nombre_maestro'] ?? '';
                    $maestro_id = $fila['maestro_id'] ?? '';
                    $materia_id = $fila['materia_id'] ?? '';
                }
                $stmt->close();

                echo "<td>
                    <input type='text' name='horario[$dia][$hora][materia]' value='" . htmlspecialchars(strtoupper($materia)) . "' placeholder='Materia' /><br>
                    <input type='text' name='horario[$dia][$hora][aula]' value='" . htmlspecialchars(strtoupper($aula)) . "' placeholder='Aula' style='width:50px;' /><br>
                    <input type='text' name='horario[$dia][$hora][maestro]' value='" . htmlspecialchars(strtoupper($nombre_maestro)) . "' placeholder='Nombre maestro' />
                    <input type='hidden' name='horario[$dia][$hora][maestro_id]' value='" . htmlspecialchars($maestro_id) . "' />
                    <input type='hidden' name='horario[$dia][$hora][materia_id]' value='" . htmlspecialchars($materia_id) . "' />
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
<script>
function confirmarSalida() {
    return confirm("¿Estás seguro de que deseas cerrar sesión?");
}
</script>

</body>
</html>
