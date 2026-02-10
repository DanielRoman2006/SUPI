<?php
$host = "localhost";//hoosst donde?
$usuario = "root";
$contrasena = "";
$bd = "iniciodesesion";//la base de datos

$conexion = new mysqli($host, $usuario, $contrasena, $bd);//la conexion y las cosas que tiene la base de datos

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);//si no conecta
}
?>
