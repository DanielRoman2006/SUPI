<?php
// generar_pdf_horario_alumno.php

// Iniciar sesión y conexión a la base de datos
session_start();
require_once '../Conexion/conexioninter.php';
require_once '../fpdf/fpdf.php'; // Asegúrate de que esta ruta sea correcta

// Verificar sesión y datos
if (!isset($_SESSION['alumno_id']) || !isset($grupo_id) || $grupo_id === 0) {
    // Si se accede directamente a este archivo sin el include, no se generará el PDF.
    exit();
}

// Obtener nombre del grupo
$sqlNombreGrupo = "SELECT nombre_grupo FROM grupos WHERE id = ?";
$stmtNombreGrupo = $conexion->prepare($sqlNombreGrupo);
$stmtNombreGrupo->bind_param("i", $grupo_id);
$stmtNombreGrupo->execute();
$resultNombreGrupo = $stmtNombreGrupo->get_result();
$grupo = $resultNombreGrupo->fetch_assoc();
$nombre_grupo = $grupo['nombre_grupo'] ?? 'Grupo';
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
$stmtHorario->bind_param("i", $grupo_id);
$stmtHorario->execute();
$resultHorario = $stmtHorario->get_result();

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
$horario = [];
if ($resultHorario) {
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

// Creación del PDF
$pdf = new FPDF();
$pdf->AddPage('L'); // Página en orientación horizontal
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Horario del grupo: ' . $nombre_grupo), 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 10);
$anchoColumna = 270 / 6;

// Cabecera de la tabla
$pdf->Cell($anchoColumna, 10, 'Hora', 1, 0, 'C');
foreach ($dias as $dia) {
    $pdf->Cell($anchoColumna, 10, utf8_decode($dia), 1, 0, 'C');
}
$pdf->Ln();

// Contenido de la tabla
$pdf->SetFont('Arial', '', 8);
for ($hora = 7; $hora <= 13; $hora++) {
    $pdf->Cell($anchoColumna, 20, sprintf('%02d:00', $hora), 1, 0, 'C');
    foreach ($dias as $dia) {
        $celdaText = '';
        if (isset($horario[$dia][$hora])) {
            $clase = $horario[$dia][$hora];
            $celdaText = utf8_decode($clase['materia']) . "\nAula: " . utf8_decode($clase['aula']) . "\nMaestro: " . utf8_decode($clase['maestro']);
        }
        $pdf->MultiCell($anchoColumna, 20/3, $celdaText, 1, 'C', false, 0);
    }
    $pdf->Ln();
}

// Salida del contenido del PDF al buffer
$pdf->Output('I');

$conexion->close();
?>