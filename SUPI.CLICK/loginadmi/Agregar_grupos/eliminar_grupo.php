<?php
// Incluye tu archivo de conexión
include '../../Conexion/conexioninter.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_grupo = $_GET['id'];

    // Esta es la única consulta que necesitas: solo borra el grupo
    $sql_grupo = "DELETE FROM grupos WHERE id = ?";
    $stmt_grupo = $conexion->prepare($sql_grupo);
    $stmt_grupo->bind_param("i", $id_grupo);

    if ($stmt_grupo->execute()) {
        header("Location: Crear_horario_grupo.php?status=deleted");
        exit;
    } else {
        // Este mensaje de error te dirá si la base de datos aún tiene una restricción
        echo "Error al eliminar el grupo: " . $stmt_grupo->error;
    }
    
    $stmt_grupo->close();
} else {
    echo "ID de grupo inválido o no proporcionado.";
}

$conexion->close();
?>