<?php
include '../Conexion/conexioninter.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Eliminar al maestro con ese ID
    $sql = "DELETE FROM maestros WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        header("Location: asignar.php"); // Redirige de vuelta a la lista
    } else {
        echo "Error al eliminar maestro: " . $conexion->error;
    }
} else {
    echo "ID no válido.";
}
?>
