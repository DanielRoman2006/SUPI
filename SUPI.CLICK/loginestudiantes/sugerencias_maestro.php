<?php
include '../Conexion/conexioninter.php';

$query = $_GET['query'] ?? '';

$sql = "SELECT id, nombre FROM maestros WHERE nombre LIKE ? LIMIT 10";
$stmt = $conexion->prepare($sql);
$buscar = "%$query%";
$stmt->bind_param("s", $buscar);
$stmt->execute();
$resultado = $stmt->get_result();

$maestros = [];
while ($fila = $resultado->fetch_assoc()) {
    $maestros[] = ['id' => $fila['id'], 'nombre' => $fila['nombre']];
}

header('Content-Type: application/json');
echo json_encode($maestros);
