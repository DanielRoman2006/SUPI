<?php
session_start();
include '../Conexion/conexioninter.php';

$matricula = $_POST['matricula'] ?? '';
$contraseña = $_POST['contraseña'] ?? '';

if (empty($matricula) || empty($contraseña)) {
    echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
    exit();
}

$stmt = $conexion->prepare("SELECT id, nombre, grupo_id FROM alumnos WHERE matricula = ? AND contraseña = ?");
$stmt->bind_param("ss", $matricula, $contraseña);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $nombre, $grupo_id);
    $stmt->fetch();

    $_SESSION['alumno_id'] = $id;
    $_SESSION['nombre_alumno'] = $nombre;
    $_SESSION['grupo_id'] = $grupo_id;

    header("Location: inicio_alumno.php");
} else {
    echo "<script>alert('Credenciales incorrectas'); window.location.href = 'inicio.php';</script>";
}

$stmt->close();
