<?php
// generar_pdf_horario.php

session_start();
require_once '../Conexion/conexioninter.php';
// Asegúrate de que esta ruta sea correcta para tu carpeta dompdf
require_once 'dompdf/autoload.inc.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

// Verifica si la sesión del maestro existe
if (!isset($_SESSION['maestro_id'])) {
    return null; 
}

$maestro_id = (int) $_SESSION['maestro_id'];

// Consulta para obtener los datos del horario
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

// Genera el HTML para el PDF
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario del Docente</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { text-align: center; color: #0b3d2e; }
        p { text-align: center; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Mi Horario</h1>
    <p>Horario del docente</p>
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
        <tbody>';

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
for ($hora = 7; $hora <= 13; $hora++) {
    $html .= '<tr>';
    $html .= '<td>' . sprintf('%02d:00', $hora) . '</td>';
    foreach ($dias as $dia) {
        if (isset($horario[$dia][$hora])) {
            $dato = $horario[$dia][$hora];
            $html .= '<td>' . htmlspecialchars($dato['materia']) . '<br>' . htmlspecialchars($dato['aula']) . '<br>' . htmlspecialchars($dato['grupo']) . '</td>';
        } else {
            $html .= '<td></td>';
        }
    }
    $html .= '</tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

// Instancia y configura Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Devuelve el contenido del PDF como una cadena
return $dompdf->output();
?>