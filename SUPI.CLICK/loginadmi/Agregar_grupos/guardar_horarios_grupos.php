<?php
include '../../Conexion/conexioninter.php';

$grupo_id = isset($_POST['grupo_id']) ? (int)$_POST['grupo_id'] : 0;
$horario = $_POST['horario'] ?? [];

if ($grupo_id <= 0) {
    die("ID de grupo inválido.");
}

// Eliminar horarios previos para este grupo
$delete = $conexion->prepare("DELETE FROM horarios_grupos WHERE grupo_id = ?");
$delete->bind_param("i", $grupo_id);
if (!$delete->execute()) {
    die("Error al eliminar horarios previos: " . $delete->error);
}
$delete->close();

$insert = $conexion->prepare("INSERT INTO horarios_grupos (grupo_id, maestro_id, dia, hora, aula, materia_id) VALUES (?, ?, ?, ?, ?, ?)");
if (!$insert) {
    die("Error en la preparación de inserción: " . $conexion->error);
}

foreach ($horario as $dia => $horas) {
    foreach ($horas as $hora => $datos) {
        // Convertir a mayúsculas materia y aula
        $materia = strtoupper(trim($datos['materia'] ?? ''));
        $aula = strtoupper(trim($datos['aula'] ?? ''));

        $nombre_maestro = trim($datos['maestro'] ?? '');
        $maestro_id = isset($datos['maestro_id']) ? (int)$datos['maestro_id'] : 0;
        $materia_id = isset($datos['materia_id']) ? (int)$datos['materia_id'] : 0;

        $hora_formato = sprintf('%02d:00:00', $hora);

        // Validar datos básicos para insertar
        if ($materia === '' || $aula === '' || $nombre_maestro === '') {
            // Si faltan datos mínimos, omitir
            continue;
        }

        // Si no hay maestro_id, intentar buscarlo por nombre
        if ($maestro_id <= 0 && $nombre_maestro !== '') {
            $stmtM = $conexion->prepare("SELECT id FROM maestros WHERE nombre = ? LIMIT 1");
            $stmtM->bind_param("s", $nombre_maestro);
            $stmtM->execute();
            $resM = $stmtM->get_result();
            if ($resM && $resM->num_rows > 0) {
                $rowM = $resM->fetch_assoc();
                $maestro_id = (int)$rowM['id'];
            } else {
                $stmtM->close();
                continue;
            }
            $stmtM->close();
        }

        // Si no hay materia_id, intentar buscarlo por nombre
        if ($materia_id <= 0 && $materia !== '') {
            $stmtMat = $conexion->prepare("SELECT id FROM materias WHERE materia = ? LIMIT 1");
            $stmtMat->bind_param("s", $materia);
            $stmtMat->execute();
            $resMat = $stmtMat->get_result();
            if ($resMat && $resMat->num_rows > 0) {
                $rowMat = $resMat->fetch_assoc();
                $materia_id = (int)$rowMat['id'];
            } else {
                $stmtMat->close();
                continue;
            }
            $stmtMat->close();
        }

        if ($maestro_id > 0 && $materia_id > 0) {
            $insert->bind_param("iisssi", $grupo_id, $maestro_id, $dia, $hora_formato, $aula, $materia_id);
            if (!$insert->execute()) {
                die("Error insertando horario $dia $hora_formato: " . $insert->error);
            }
        }
    }
}

$insert->close();
$conexion->close();

// Redirige de vuelta a la página de horario con el mensaje de éxito
header("Location: Editar_horario_grupo.php?id=$grupo_id&guardado=1");
exit;
?>