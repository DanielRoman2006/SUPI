<?php
session_start();
include '../Conexion/conexioninter.php';

// Validar sesión alumno
if (!isset($_SESSION['alumno_id'])) {
    header("Location: ../loginalumno/inicio.php");
    exit();
}

$alumno_id = (int) $_SESSION['alumno_id'];
$nombre_alumno = $_SESSION['nombre_alumno'] ?? 'Alumno';

// Obtener grupo del alumno
$sqlGrupo = "SELECT grupo_id FROM alumnos WHERE id = ?";
$stmtGrupo = $conexion->prepare($sqlGrupo);
if (!$stmtGrupo) {
    die("Error preparando consulta de grupo: " . $conexion->error);
}
$stmtGrupo->bind_param("i", $alumno_id);
$stmtGrupo->execute();
$resultGrupo = $stmtGrupo->get_result();
if ($resultGrupo->num_rows === 0) {
    die("No se encontró grupo para el alumno.");
}
$grupoData = $resultGrupo->fetch_assoc();
$grupo_id = (int) $grupoData['grupo_id'];
$stmtGrupo->close();

// Obtener nombre del grupo
$sqlNombreGrupo = "SELECT nombre_grupo FROM grupos WHERE id = ?";
$stmtNombreGrupo = $conexion->prepare($sqlNombreGrupo);
if (!$stmtNombreGrupo) {
    die("Error preparando consulta nombre grupo: " . $conexion->error);
}
$stmtNombreGrupo->bind_param("i", $grupo_id);
$stmtNombreGrupo->execute();
$resultNombreGrupo = $stmtNombreGrupo->get_result();
if ($resultNombreGrupo->num_rows === 0) {
    die("No se encontró el grupo.");
}
$grupo = $resultNombreGrupo->fetch_assoc();
$stmtNombreGrupo->close();

// Obtener horarios del grupo
$queryHorario = "
    SELECT hg.dia, hg.hora, hg.aula, m.nombre AS nombre_maestro, mat.materia
    FROM horarios_grupos hg
    LEFT JOIN maestros m ON hg.maestro_id = m.id
    LEFT JOIN materias mat ON hg.materia_id = mat.id
    WHERE hg.grupo_id = ?
    ORDER BY FIELD(hg.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), hg.hora
";

$stmtHorario = $conexion->prepare($queryHorario);
if (!$stmtHorario) {
    die("Error en la consulta de horarios: " . $conexion->error);
}
$stmtHorario->bind_param("i", $grupo_id);
$stmtHorario->execute();
$resultHorario = $stmtHorario->get_result();

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
$horario = [];
if ($resultHorario && $resultHorario->num_rows > 0) {
    while ($fila = $resultHorario->fetch_assoc()) {
        $hora = (int)date('G', strtotime($fila['hora']));
        $dia = $fila['dia'];
        $horario[$dia][$hora] = [
            'materia' => $fila['materia'] ?? 'Sin materia',
            'aula' => $fila['aula'],
            'maestro' => $fila['nombre_maestro']
        ];
    }
}
$stmtHorario->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Horario del grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></title>
    <link rel="stylesheet" href="estiloes.css" />
</head>
<body>

<div class="encabezadoadmi">
    <h1>Horario del grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></h1>
</div>

<div class="menu-lateral">
    <h2>Alumno</h2>
    <a href="inicio_alumno.php">Inicio</a>
    <a href="horarios_alumnos.php">Mi Horario</a>
    <a href="../index.php" onclick="return confirmarSalida()">Salir</a>
</div>

<div class="contenido">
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
                echo "<tr>";
                echo "<td>" . sprintf('%02d:00', $hora) . "</td>";

                foreach ($dias as $dia) {
                    if (isset($horario[$dia][$hora])) {
                        $clase = $horario[$dia][$hora];
                        echo "<td>
                            <div>" . htmlspecialchars($clase['materia']) . "</div>
                            <div style='font-size: 0.85em; color: #333;'>Aula: " . htmlspecialchars($clase['aula']) . "</div>
                            <div style='font-size: 0.85em; color: #555;'>Maestro: " . htmlspecialchars($clase['maestro']) . "</div>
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

<script>
function confirmarSalida() {
    return confirm("¿Estás seguro que deseas cerrar sesión?");
}
</script>

</body>
</html>
