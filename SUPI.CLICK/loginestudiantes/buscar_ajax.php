<?php
include '../Conexion/conexioninter.php';

$busqueda = $_GET['busqueda'] ?? '';
$busqueda = $conexion->real_escape_string($busqueda);

$sql = "SELECT nombre FROM maestros WHERE nombre LIKE '%$busqueda%' ORDER BY nombre LIMIT 5";
$resultado = $conexion->query($sql);

while ($fila = $resultado->fetch_assoc()) {
    echo "<div onclick=\"seleccionar('" . htmlspecialchars($fila['nombre']) . "')\" style='padding: 8px; cursor: pointer; border-bottom: 1px solid #eee;'>"
        . htmlspecialchars($fila['nombre']) . "</div>";
}
?>
