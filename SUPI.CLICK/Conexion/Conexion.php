<?php
$host = "127.0.0.1";
$usuario = "u100747224_u100747224_roo";  // usuario para la base iniciosesion
$contrasena = "2+~COUo1cT@";       // la contraseña que asignaste a este usuario
$bd = "u100747224_iniciosesion";

$conexion = new mysqli($host, $usuario, $contrasena, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>