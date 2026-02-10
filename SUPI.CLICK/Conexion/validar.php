
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
include 'Conexion.php';//conectado a iniciodesesion

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Consulta para verificar usuario y contraseña
$sql = "SELECT * FROM administrador WHERE usuario='$usuario' AND contrasena='$contrasena'";//seleccionar tabla administrador donde usuarios y contraseñas

$resultado = $conexion->query($sql);//resultados van a ser igual a la conexion "conexion.php"

if ($resultado->num_rows > 0) {//resultado o bueno resuultados igual a las filas si pongo una igual entro
    $conexion->close();
    header("Location: ../loginadmi/inicio.php?error=Inicio de sesión exitoso.");
    exit();//entro
} else {
    $conexion->close();
    header("Location: ../loginadmi/administradorinicio.php?error=Usuario o contraseña incorrectos.");//no entro:(
    exit();
}


?>
