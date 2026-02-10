<?php
session_start();
include '../Conexion/conexioninter.php';

if (!isset($_SESSION['alumno_id'])) {
    header("Location: ../loginalumno/inicio.php");
    exit();
}

$nombre_alumno = $_SESSION['nombre_alumno'] ?? 'Alumno';
$busqueda = $_GET['busqueda'] ?? '';

$sql = "SELECT * FROM maestros";
if (!empty($busqueda)) {
    $busqueda_safe = $conexion->real_escape_string($busqueda);
    $sql .= " WHERE nombre LIKE '%$busqueda_safe%'";
}
$sql .= " ORDER BY nombre";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Búsqueda de Maestro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .menu-lateral h2 {
            font-size: 22px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
            text-shadow: 1.5px 1.5px 3px rgba(0, 0, 0, 0.6);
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
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .encabezadoadmi h1 {
            font-size: 22px;
            margin: 0px;
            text-align: center;
            flex-grow: 1px;
        }

        /* ========== BOTÓN TOGGLE ========== */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            font-size: 28px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            z-index: 1100;
        }

        /* ========== CONTENIDO PRINCIPAL ========== */
        .content-wrapper {
            margin-left: 240px;
            padding: 100px 20px 20px;
            min-height: 100vh;
            background-color: #ffffff;
            box-sizing: border-box;
        }

        /* ========== FORMULARIO DE BÚSQUEDA ========== */
        .form-busqueda {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            position: relative; /* Agregado para que las sugerencias se posicionen con respecto a este contenedor */
        }

        .form-busqueda input[type="text"] {
            flex-grow: 1;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            max-width: 400px;
        }

        .form-busqueda .btn-horario {
            padding: 9px 15px;
            margin: 0;
            align-self: stretch;
        }
        
        #sugerencias {
            background: #fff;
            border: 1px solid #ccc;
            max-width: 400px;
            position: absolute; /* Posición absoluta */
            top: 100%; /* Se coloca justo debajo del contenedor padre (.form-busqueda) */
            left: 0;
            z-index: 100;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: calc(100% - 120px); /* Ajustado el ancho para que coincida con el input */
        }
        
        #sugerencias div {
            padding: 8px;
            cursor: pointer;
        }
        
        #sugerencias div:hover {
            background-color: #f0f0f0;
        }
        

        /* ========== TABLA ========== */
        .table-responsive {
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #0b3d2e;
            color: white;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-horario {
            background-color: #0b3d2e;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            display: inline-block;
            margin-top: 20px;
        }

        .btn-horario:hover {
            background-color: #09412e;
        }

        /* ========== RESPONSIVE PARA MÓVIL ========== */
        @media (max-width: 768px) {
            .menu-lateral {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                width: 220px;
                padding-top: 60px;
                z-index: 999;
            }
            .menu-lateral h2{
                margin-top: 10px;
            }

            .menu-lateral.show-menu {
                transform: translateX(0);
            }

            .menu-toggle {
                display: block;
                z-index: 1100;
            }

            .content-wrapper {
                margin-left: 0;
                padding: 100px 20px 20px;
                width: 100%;
            }

            .encabezadoadmi {
                left: 0;
                width: 100%;
                display: flex;
                justify-content: flex-start;
                padding-left: 50px;
                padding: 20px;
                z-index: 1000;
            }

            .encabezadoadmi h1 {
                flex-grow: 1;
                text-align: center;
                font-size: 18px;
                margin: 0;
            }

            .form-busqueda {
                flex-direction: column;
                align-items: stretch;
            }

            .form-busqueda .btn-horario {
                width: 100%;
            }

            .form-busqueda input[type="text"] {
                max-width: 100%;
            }

            #sugerencias {
                width: 100%; /* Ocupa todo el ancho en móviles */
                top: calc(100% + 5px); /* Espacio debajo del input */
                left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="encabezadoadmi">
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
        <h1>Búsqueda de Maestro</h1>
    </div>

    <div class="menu-lateral" id="menuLateral">
        <h2>Alumno</h2>
        <a href="inicio_alumno.php">Inicio</a>
        <a href="horarios_alumnos.php">Mi Horario</a>
        <a href="buscar_maestro.php">Búsqueda</a>
        <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
    </div>

    <div class="content-wrapper">
        <form class="form-busqueda" method="GET" action="">
            <input type="text" name="busqueda" id="busqueda" placeholder="Nombre del maestro" autocomplete="off"
                value="<?php echo htmlspecialchars($busqueda); ?>">
            <button type="submit" class="btn-horario">Buscar</button>
            <div id="sugerencias"></div>
        </form>

        <div class="table-responsive">
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><a href="ver_horario_maestro.php?id=<?php echo $fila['id']; ?>" class="btn-horario">Ver Horario</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron maestros con ese nombre.</p>
            <?php endif; ?>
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

        document.getElementById('busqueda').addEventListener('input', function () {
            const valor = this.value;
            const sugerenciasDiv = document.getElementById('sugerencias');
            if (valor.length === 0) {
                sugerenciasDiv.innerHTML = '';
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'buscar_ajax.php?busqueda=' + encodeURIComponent(valor), true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    sugerenciasDiv.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        });

        function seleccionar(nombre) {
            document.getElementById('busqueda').value = nombre;
            document.getElementById('sugerencias').innerHTML = '';
        }
    </script>
</body>
</html>