<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Administrador</title>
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
            margin: 0px;
            text-align: center;
            flex-grow: 1px;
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
            padding-top: 80px; /* default for desktop */
        }

        .contenido {
            padding: 20px;
        }

        .grid-maestros {
            display: flex;
            flex-direction: column;
            gap: 25px;
            margin-top: 30px;
            align-items: center;
        }

        .tarjeta-maestro {
            background: linear-gradient(to bottom right, #e0f7f4, #c2e9e4);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-align: center;
            width: 100%;
            max-width: 800px;
        }

        .btn-horario {
            display: inline-block;
            padding: 10px 20px;
            background-color: #062f22;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .btn-horario:hover {
            background-color: #054a33;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .menu-lateral {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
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
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 999;
                justify-content: center;
                padding: 20px;
            }

            .encabezadoadmi h1 {
                flex-grow: 1;
                text-align: center;
                font-size: 18px;
                margin: 0;
            }

            .content-wrapper {
                /* Eliminar margin-left para que ocupe todo el ancho disponible */
                margin-left: 0;
                padding-top: 100px; /* mayor espacio en móvil por encabezado */
            }

            .tarjeta-maestro {
                width: 90%; /* Ajusta el ancho para que tenga un margen en los lados */
                margin: 0 auto; /* Centra las tarjetas en la pantalla */
            }

            .grid-maestros {
                /* Eliminar align-items: center; para que el margin auto de las tarjetas funcione correctamente */
                align-items: initial;
            }
        }
    </style>
</head>
<body>

    <button class="menu-toggle" onclick="toggleMenu()">☰</button>

    <div class="menu-lateral" id="menuLateral">
        <h2>SUPI</h2>
        <a href="#">Inicio</a>
        <a href="asignar.php">Docentes</a>
        <a href="Agregar_grupos/Crear_horario_grupo.php">Grupos</a>
        <a href="Agregar_admin.php">Agregar Administrador</a>
        <a href="../index.php" onclick="return confirmarSalida()">Salir</a>
    </div>

    <div class="content-wrapper">
        <div class="encabezadoadmi">
            <h1>Sistema Universitario Privado Integral</h1>
        </div>

        <div class="contenido">
            <div class="grid-maestros">
                <div class="tarjeta-maestro">
                    <h3>Docentes</h3>
                    <p>Editar horarios, eliminar docente.</p>
                    <a href="asignar.php" class="btn-horario">Ver Horario</a>
                </div>
                <div class="tarjeta-maestro">
                    <h3>Editar horario grupos</h3>
                    <p>Edita horarios, guarda horario.</p>
                    <a href="Agregar_grupos/Crear_horario_grupo.php" class="btn-horario">Ver Horario</a>
                </div>
                <div class="tarjeta-maestro">
                    <h3>Agregar administrador</h3>
                    <p>Agrega a un administrador nuevo.</p>
                    <a href="Agregar_admin.php" class="btn-horario">Agregar</a>
                </div>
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