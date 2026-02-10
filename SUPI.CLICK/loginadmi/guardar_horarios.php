<?php
include '../Conexion/conexioninter.php';

$maestro_id = (int) $_POST['maestro_id'];
$horario = $_POST['horario'];

// Eliminar horarios anteriores del maestro
$conexion->query("DELETE FROM horarios WHERE maestro_id='$maestro_id'");

// Preparar inserción
$stmt = $conexion->prepare("INSERT INTO horarios (maestro_id, dia, hora, aula, grupo, materia_id) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($horario as $dia => $horas) {
    foreach ($horas as $hora => $datos) {
        $materia_nombre = strtoupper(trim($datos['materia'] ?? ''));
        $aula = strtoupper(trim($datos['aula'] ?? ''));
        $grupo = strtoupper(trim($datos['grupo'] ?? ''));
        $hora_formato = sprintf('%02d:00:00', $hora);

        if ($materia_nombre !== '') {
            // Buscar o crear materia
            $resMat = $conexion->query("SELECT id FROM materias WHERE UPPER(materia) = '$materia_nombre' LIMIT 1");
            if ($resMat && $resMat->num_rows > 0) {
                $rowMat = $resMat->fetch_assoc();
                $materia_id = $rowMat['id'];
            } else {
                $conexion->query("INSERT INTO materias (materia) VALUES ('$materia_nombre')");
                $materia_id = $conexion->insert_id;
            }

            $stmt->bind_param("issssi", $maestro_id, $dia, $hora_formato, $aula, $grupo, $materia_id);
            if (!$stmt->execute()) {
                echo "Error al insertar horario: " . $stmt->error;
                exit;
            }
        }
    }
}

$stmt->close();
$conexion->close();

// Redirigir a la edición del horario para que se muestre actualizado
header("Location: editar_horarios.php?id=$maestro_id&guardado=1");
exit();
?>
