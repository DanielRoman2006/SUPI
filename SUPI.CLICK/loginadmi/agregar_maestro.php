<?php
// Incluye tu archivo de conexión a la base de datos
include '../Conexion/conexioninter.php';

// Variable para almacenar los mensajes de alerta
$alertMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($usuario) || empty($contrasena)) {
        $alertMessage = 'Por favor, complete todos los campos.';
    } else {
        // Preparar una consulta SQL para prevenir inyección SQL
        $sql = "INSERT INTO maestros (nombre, usuario, contrasena) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);

        if ($stmt === false) {
            $alertMessage = "Error en la preparación de la consulta: " . $conexion->error;
        } else {
            // Vincular parámetros y ejecutar
            $stmt->bind_param("sss", $nombre, $usuario, $contrasena); 

            if ($stmt->execute()) {
                // Redireccionar al usuario a la página de docentes con un mensaje de éxito
                // Se usa JavaScript para la redirección después de la alerta
                echo "<script>alert('Docente agregado correctamente'); window.location.href='asignar.php';</script>";
                exit; // Es crucial usar exit() después de la redirección para detener la ejecución
            } else {
                $alertMessage = "Error al agregar: " . $stmt->error;
            }
            // Cerrar la declaración
            $stmt->close();
        }
    }
}
// El cierre del tag de PHP no es necesario al final del archivo
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Agregar Docente</title>
    <style>
        /* ========== AJUSTES GENERALES ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            color: #0b3d2e;
        }

        /* ========== MENÚ LATERAL ========== */
        .menu-lateral {
            background-color: #0b3d2e;
            color: white;
            padding: 20px 10px;
            width: 220px;
            height: 100%;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
            z-index: 999;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .menu-lateral h2 {
            font-size: 22px;
            margin-bottom: 30px;
            margin-top: 10px;
            text-align: center;
            font-weight: 700;
            text-shadow: 1.5px 1.5px 3px rgba(0,0,0,0.6);
        }

        .menu-lateral a {
            display: block;
            width: 100%;
            padding: 10px 20px;
            margin: 8px 0;
            text-align: center;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            background-color: transparent;
            transition: background 0.3s;
        }

        .menu-lateral a:hover {
            background-color: #136e4e;
        }

        /* ========== ENCABEZADO ========== */
        .encabezadoadmi {
            background-color: #0b3d2e;
            color: white;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 220px;
            width: calc(100% - 220px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .encabezadoadmi h1 {
            font-size: 22px;
            margin: 0px;
            text-align: center;
            flex-grow: 1px;
        }

        /* ========== BOTÓN TOGGLE (móvil) ========== */
        .menu-toggle {
            display: none;
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
        }

        /* ========== CONTENIDO PRINCIPAL ========== */
        .content-wrapper {
            flex-grow: 1;
            margin-left: 220px;
            padding-top: 100px; /* Espacio para el encabezado */
            min-height: 100vh;
        }

        .contenido {
            padding: 20px;
        }

        /* ========== FORMULARIO ========== */
        .formulario-agregar {
            background: linear-gradient(to bottom right, #e0f7f4, #c2e9e4);
            max-width: 500px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .formulario-agregar label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #062f22;
        }

        .formulario-agregar input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        
        .form-buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-agregar-form, .btn-regresar {
            padding: 12px;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-agregar-form {
            background-color: #062f22;
            color: white;
        }
        
        .btn-agregar-form:hover {
            background-color: #054a33;
        }
        
        .btn-regresar {
            background-color: #062f22;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-regresar:hover {
            background-color: #5a6268;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .menu-lateral {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                z-index: 998;
                padding-top: 60px;
                height: 100vh;
            }

            .menu-lateral.show-menu {
                transform: translateX(0);
            }

            .menu-toggle {
                display: block;
            }

            .encabezadoadmi {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 999;
                justify-content: flex-start;
                padding-left: 50px;
                padding: 20px;
            }

            .encabezadoadmi h1 {
                flex-grow: 1;
                text-align: center;
                font-size: 18px;
                margin: 0;
            }

            .content-wrapper {
                margin-left: 0;
                padding-top: 80px;
            }
        }
    </style>
</head>
<body>

    <button class="menu-toggle" onclick="toggleMenu()">☰</button>

    <div class="menu-lateral" id="menuLateral">
        <h2>SUPI</h2>
        <a href="inicio.php">Inicio</a>
        <a href="asignar.php">Docentes</a>
        <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
        <a href="Agregar_admin.php">Agregar Administrador</a>
        <a href="../index.php" onclick="return confirmarSalida()">Salir</a>
    </div>

    <div class="content-wrapper">
        <div class="encabezadoadmi">
            <h1>Agregar nuevo docente</h1>
        </div>

        <div class="contenido">
            <?php if (!empty($alertMessage)): ?>
                <script>alert('<?php echo $alertMessage; ?>');</script>
            <?php endif; ?>
            
            <div class="formulario-agregar">
                <form method="POST" action="agregar_maestro.php">
                    <label>Nombre del docente:</label>
                    <input type="text" name="nombre" required>
                    <label>Nombre de usuario:</label>
                    <input type="text" name="usuario" required>
                    <label>Contraseña:</label>
                    <input type="password" name="contrasena" required>
                    <div class="form-buttons">
                        <button type="submit" class="btn-agregar-form">Agregar Docente</button>
                        <a href="asignar.php" class="btn-regresar">Regresar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById("menuLateral");
            menu.classList.toggle("show-menu");
        }

        function confirmarSalida() {
            return confirm("¿Estás seguro de que deseas cerrar sesión?");
        }
    </script>

</body>
</html>