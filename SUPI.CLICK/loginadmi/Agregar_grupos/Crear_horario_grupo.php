<?php
include '../../Conexion/conexioninter.php';

if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "<script>alert('¡Grupo creado correctamente!');</script>";
}

// Este bloque procesa el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_grupo = $_POST['nombre_grupo'];

    $sql = "INSERT INTO grupos (nombre_grupo) VALUES (?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $nombre_grupo);

    if ($stmt->execute()) {
        // Redirige a la misma página con un indicador de éxito
        header("Location: Crear_horario_grupo.php?status=success");
        exit;
    } else {
        echo "Error al agregar grupo: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupos</title>
    <style>
        /* === ESTILOS BASE === */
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

        .main-container {
            display: flex;
            min-height: 100vh;
        }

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
            z-index: 1000;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
            transition: transform 0.3s ease-in-out;
            overflow-y: auto;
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

        .menu-lateral.show-menu {
            transform: translateX(0);
        }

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
            z-index: 999;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .encabezadoadmi h1 {
            font-size: 22px;
            margin: 0;
            text-align: center;
            flex-grow: 1;
        }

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

        .content-wrapper {
            flex-grow: 1;
            margin-left: 220px;
            padding-top: 80px;
        }

        .contenido {
            padding: 20px;
            box-sizing: border-box;
        }

        .contenido h1 {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 30px auto;
            font-weight: 600;
        }

        .grid-maestros {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 30px;
            padding: 10px;
            justify-content: center;
        }

        .tarjeta-maestro {
            background: linear-gradient(to bottom right, #e0f7f4, #c2e9e4);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-align: center;
            width: 280px;
            flex-shrink: 0;
        }

        /* Estilo del contenedor de los botones para apilarlos verticalmente */
        .button-group {
            display: flex;
            flex-direction: column; /* Apila los elementos verticalmente */
            align-items: stretch; /* Estira los elementos para que ocupen todo el ancho disponible */
            gap: 10px; /* Espacio entre los botones */
            margin-top: 15px; /* Margen superior para separarlo del título del grupo */
        }

        /* Estilo unificado para los botones, ocupando el 100% del ancho del contenedor */
        .btn-horario, .btn-eliminar {
          padding: 8px  10px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: background-color 0.3s ease;
            text-align: center;
            width: 100%;
        }

        .btn-horario {
            background-color: #062f22;
        }

        .btn-horario:hover {
            background-color: #054a33;
        }

        .btn-eliminar {
            background-color: #062f22; /* Color rojo para la acción de eliminar */
        }

        .btn-eliminar:hover {
            background-color: #062f22;
        }

        .btn-agregar {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0b3d2e;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.3s;
            margin: 20px auto;
            display: block;
            width: fit-content;
        }

        .btn-agregar:hover {
            background-color: #062f22;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .menu-lateral {
                transform: translateX(-100%);
                position: fixed;
                width: 220px;
                height: 100vh;
                z-index: 998;
                padding-top: 60px;
            }

            .menu-lateral.show-menu {
                transform: translateX(0);
            }

            .menu-toggle {
                display: block;
            }

            .encabezadoadmi {
                left: 0;
                width: 100%;
                padding-left: 50px;
                padding: 20px;
            }

            .encabezadoadmi h1 {
                font-size: 18px;
            }

            .content-wrapper {
                margin-left: 0;
                padding-top: 100px;
            }

            .btn-agregar {
                margin: 20px auto;
                width: 80%;
                display: block;
                text-align: center;
            }

            .grid-maestros {
                flex-direction: column;
                gap: 15px;
                align-items: center;
            }

            .tarjeta-maestro {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<button class="menu-toggle" onclick="toggleMenu()">☰</button>

<div class="main-container">
    <div class="menu-lateral" id="menuLateral">
        <h2>SUPI</h2>
        <a href="../inicio.php">Inicio</a>
        <a href="../asignar.php">Docentes</a>
        <a href="#">Grupos</a>
        <a href="../Agregar_admin.php">Agregar Administrador</a>
        <a href="../../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
    </div>

    <div class="content-wrapper">
        <div class="encabezadoadmi">
            <h1>Lista de Grupos</h1>
        </div>

        <div class="contenido">
            <h1>Editar Horarios</h1>
            <div class="grid-maestros">
                <?php
                $sql = "SELECT * FROM grupos";
                $resultado = $conexion->query($sql);

                while($fila = $resultado->fetch_assoc()) {
                    echo "
                    <div class='tarjeta-maestro'>
                        <h3>".htmlspecialchars($fila['nombre_grupo'])."</h3>
                        <div class='button-group'>
                            <a href='Editar_horario_grupo.php?id=".$fila['id']."' class='btn-horario'>Editar Horario</a>
                            <a href='eliminar_grupo.php?id=".$fila['id']."' class='btn-eliminar' onclick=\"return confirm('¿Estás seguro de que quieres eliminar este grupo y todas sus materias asociadas?');\">Eliminar</a>
                        </div>
                    </div>";
                }
                ?>
            </div>
            <br>
            <a href='Agregar_grupos.php' class="btn-agregar">+ Agregar nuevo grupo</a>
        </div>
    </div>
</div>

<script>
    function confirmarSalida() {
        return confirm("¿Estás seguro de que deseas cerrar sesión?");
    }

    function toggleMenu() {
        const menu = document.getElementById('menuLateral');
        menu.classList.toggle('show-menu');
    }
</script>
</body>
</html>