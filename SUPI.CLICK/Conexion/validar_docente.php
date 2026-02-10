<?php
session_start();
include 'conexioninter.php'; // usa la base correcta 'sistema'

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Consulta para buscar al maestro
$sql = "SELECT * FROM maestros WHERE usuario='$usuario' AND contrasena='$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $maestro = $resultado->fetch_assoc();
    $_SESSION['maestro_id'] = $maestro['id'];
    $_SESSION['nombre_maestro'] = $maestro['nombre'];
    header("Location: ../logindocente/inicio.php"); // al horario
    exit();
} else {
    header("Location: ../logindocente/docentesinicio.php?error=Usuario o contraseña incorrectos.");
    exit();
}
?>
