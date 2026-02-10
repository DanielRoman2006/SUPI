<?php
session_start();
require_once '../Conexion/conexioninter.php';
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Validar sesión alumno
if (!isset($_SESSION['alumno_id'])) {
    die("Acceso denegado.");
}

$grupo_id = (int)($_GET['id'] ?? 0);
if ($grupo_id === 0) {
    die("ID de grupo no especificado.");
}

// Obtener nombre del grupo
$sqlNombreGrupo = "SELECT nombre_grupo FROM grupos WHERE id = ?";
$stmtNombreGrupo = $conexion->prepare($sqlNombreGrupo);
$stmtNombreGrupo->bind_param("i", $grupo_id);
$stmtNombreGrupo->execute();
$resultNombreGrupo = $stmtNombreGrupo->get_result();
$grupo = $resultNombreGrupo->fetch_assoc();
$nombre_grupo = $grupo['nombre_grupo'] ?? 'Horario';
$stmtNombreGrupo->close();

// Obtener horarios
$queryHorario = "
    SELECT hg.dia, hg.hora, hg.aula, m.nombre AS nombre_maestro, mat.materia
    FROM horarios_grupos hg
    LEFT JOIN maestros m ON hg.maestro_id = m.id
    LEFT JOIN materias mat ON hg.materia_id = mat.id
    WHERE hg.grupo_id = ?
    ORDER BY FIELD(hg.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), hg.hora
";
$stmtHorario = $conexion->prepare($queryHorario);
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
            'materia' => $fila['materia'] ?? '',
            'aula' => $fila['aula'],
            'maestro' => $fila['nombre_maestro']
        ];
    }
}
$stmtHorario->close();
$conexion->close();

// HTML del PDF
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Horario del grupo: ' . htmlspecialchars($nombre_grupo) . '</title>
<style>
    @page { size: A4 landscape; margin: 5px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; margin: 0; padding: 0; }
    h1 { text-align: center; margin: 5px 0; }
    table { width: 100%; height: 95%; border-collapse: collapse; table-layout: fixed; }
    th, td { border: 1px solid #000; padding: 3px; text-align: center; word-wrap: break-word; }
    th { background-color: #f2f2f2; }
    th:first-child, td:first-child { width: 6%; } /* Hora */
    th:not(:first-child), td:not(:first-child) { width: 18.8%; } /* 5 días */
</style>
</head>
<body>
<h1>Horario del grupo: ' . htmlspecialchars($nombre_grupo) . '</h1>
<table>
<thead>
<tr>
<th>Hora</th>';
foreach ($dias as $dia) {
    $html .= '<th>' . htmlspecialchars($dia) . '</th>';
}
$html .= '</tr>
</thead>
<tbody>';

for ($hora = 7; $hora <= 13; $hora++) {
    $html .= '<tr>';
    $html .= '<td>' . sprintf('%02d:00', $hora) . '</td>';
    foreach ($dias as $dia) {
        $html .= '<td>';
        if (isset($horario[$dia][$hora])) {
            $clase = $horario[$dia][$hora];
            $html .= '<strong>' . htmlspecialchars($clase['materia']) . '</strong><br>';
            $html .= 'Aula: ' . htmlspecialchars($clase['aula']) . '<br>';
            $html .= 'Prof: ' . htmlspecialchars($clase['maestro']);
        }
        $html .= '</td>';
    }
    $html .= '</tr>';
}

$html .= '</tbody>
</table>
</body>
</html>';

// Configuración de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Horario_{$nombre_grupo}.pdf", ["Attachment" => true]);
exit;
