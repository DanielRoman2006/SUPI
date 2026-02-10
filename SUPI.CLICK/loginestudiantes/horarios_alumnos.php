<?php
// horarios_alumnos.php

session_start();
include '../Conexion/conexioninter.php';

// Validar sesión alumno
if (!isset($_SESSION['alumno_id'])) {
    header("Location: ../loginalumno/inicio.php");
    exit();
}

$alumno_id = (int) $_SESSION['alumno_id'];
$nombre_alumno = $_SESSION['nombre_alumno'] ?? 'Alumno';

// Obtener grupo del alumno
$sqlGrupo = "SELECT grupo_id FROM alumnos WHERE id = ?";
$stmtGrupo = $conexion->prepare($sqlGrupo);
if (!$stmtGrupo) {
    die("Error preparando consulta de grupo: " . $conexion->error);
}
$stmtGrupo->bind_param("i", $alumno_id);
$stmtGrupo->execute();
$resultGrupo = $stmtGrupo->get_result();
if ($resultGrupo->num_rows === 0) {
    die("No se encontró grupo para el alumno.");
}
$grupoData = $resultGrupo->fetch_assoc();
$grupo_id = (int) $grupoData['grupo_id'];
$stmtGrupo->close();

// Obtener nombre del grupo
$sqlNombreGrupo = "SELECT nombre_grupo FROM grupos WHERE id = ?";
$stmtNombreGrupo = $conexion->prepare($sqlNombreGrupo);
if (!$stmtNombreGrupo) {
    die("Error preparando consulta nombre grupo: " . $conexion->error);
}
$stmtNombreGrupo->bind_param("i", $grupo_id);
$stmtNombreGrupo->execute();
$resultNombreGrupo = $stmtNombreGrupo->get_result();
if ($resultNombreGrupo->num_rows === 0) {
    die("No se encontró el grupo.");
}
$grupo = $resultNombreGrupo->fetch_assoc();
$stmtNombreGrupo->close();

// Obtener horarios del grupo
$queryHorario = "
    SELECT hg.dia, hg.hora, hg.aula, m.nombre AS nombre_maestro, mat.materia
    FROM horarios_grupos hg
    LEFT JOIN maestros m ON hg.maestro_id = m.id
    LEFT JOIN materias mat ON hg.materia_id = mat.id
    WHERE hg.grupo_id = ?
    ORDER BY FIELD(hg.dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'), hg.hora
";

$stmtHorario = $conexion->prepare($queryHorario);
if (!$stmtHorario) {
    die("Error en la consulta de horarios: " . $conexion->error);
}
$stmtHorario->bind_param("i", $grupo_id);
$stmtHorario->execute();
$resultHorario = $stmtHorario->get_result();

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
$horario = [];
if ($resultHorario && $resultHorario->num_rows > 0) {
    while ($fila = $resultHorario->fetch_assoc()) {
        $hora = (int)date('G', strtotime($fila['hora']));
        $dia = $fila['dia'];
        $horario[$dia][$hora] = [
            'materia' => $fila['materia'] ?? 'Sin materia',
            'aula' => $fila['aula'],
            'maestro' => $fila['nombre_maestro']
        ];
    }
}
$stmtHorario->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Horario del grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
    z-index: 999; /* ⬅️ z-index más bajo para que siempre quede debajo del encabezado */
    font-weight: 600;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.menu-lateral h2 {
    font-size: 22px;
    margin-bottom: 30px;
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
    z-index: 1000; /* ⬅️ z-index más alto para que siempre quede encima */
    font-weight: 600;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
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

.content-wrapper h1 {
    font-size: 24px;
    margin-bottom: 20px;
    text-align: center;
}
 
.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

/* ========== TABLA ========== */
.table-responsive {
    overflow-x: auto;
    margin-top: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px; /* Para que la tabla de horario no se comprima demasiado */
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
 
td div {
    font-size: 12px;
    line-height: 1.2;
}
 
.btn-salir {
    background-color: transparent;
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
    border: none;
    cursor: pointer;
    white-space: nowrap;
}

.btn-horario:hover {
    background-color: #09412e;
}
 
.button-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
}

/* ========== RESPONSIVE PARA MÓVIL ========== */
@media (max-width: 768px) {
    .menu-lateral {
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        width: 220px;
        top: 50px; 
        height: calc(100% - 50px);
        padding-top: 10px;
        z-index: 999; /* ⬅️ CORREGIDO: z-index menor para que el menú quede debajo del encabezado */
    }

    .menu-lateral.show-menu {
        transform: translateX(0);
    }

    .menu-toggle {
        display: block;
        z-index: 1001; /* ⬅️ El botón de menú siempre debe estar por encima */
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
        padding: 10px;
        height: 50px;
        z-index: 1000; /* ⬅️ CORREGIDO: z-index más alto para que quede encima */
    }
    
    .encabezadoadmi h1 {
        flex-grow: 1;
        text-align: center;
        font-size: 18px;
        margin: 0;
    }
    
    .content-header {
        flex-direction: column;
        align-items: center;
    }
    
    .content-header h1 {
        margin-bottom: 10px;
    }
    
    .button-group {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<div class="encabezadoadmi">
    <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    <h1>Horario del grupo: <?php echo htmlspecialchars($grupo['nombre_grupo']); ?></h1>
</div>

<div class="menu-lateral" id="menuLateral">
    <h2>Alumno</h2>
    <a href="inicio_alumno.php">Inicio</a>
    <a href="horarios_alumnos.php">Mi Horario</a>
    <a href="buscar_maestro.php">Búsqueda</a>
    <a href="../index.php" class="btn-salir" onclick="return confirmarSalida()">Salir</a>
</div>

<div class="content-wrapper">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Hora</th>
                    <?php foreach ($dias as $dia): ?>
                        <th><?php echo htmlspecialchars($dia); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($hora = 7; $hora <= 13; $hora++) {
                    echo "<tr>";
                    echo "<td>" . sprintf('%02d:00', $hora) . "</td>";

                    foreach ($dias as $dia) {
                        if (isset($horario[$dia][$hora])) {
                            $clase = $horario[$dia][$hora];
                            echo "<td>
                                    <div>" . htmlspecialchars($clase['materia']) . "</div>
                                    <div>Aula: " . htmlspecialchars($clase['aula']) . "</div>
                                    <div>Maestro: " . htmlspecialchars($clase['maestro']) . "</div>
                                  </td>";
                        } else {
                            echo "<td></td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <div class="button-group">
        <a href="descargar_horario_alumno.php?id=<?php echo $grupo_id; ?>" class="btn-horario">Descargar Horario</a>
        
    </div>

</div>

<script>
    function toggleMenu() {
        const menu = document.getElementById("menuLateral");
        menu.classList.toggle("show-menu");
    }

    function confirmarSalida() {
        return confirm("¿Estás seguro que deseas cerrar sesión?");
    }
    
    document.getElementById('btnEnviarCorreo').addEventListener('click', () => {
        let correo = prompt("Por favor, ingresa tu correo electrónico:");
        if (correo) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(correo)) {
                alert("Correo inválido.");
                return;
            }

            const grupoId = <?php echo json_encode($grupo_id); ?>;
            if (grupoId === 0) {
                 alert("No se puede enviar el horario. El alumno no tiene un grupo asignado.");
                 return;
            }

            fetch('enviar_horario_alumno_pdf.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    correo: correo,
                    grupo_id: grupoId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Horario enviado exitosamente a " + correo);
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(() => alert("Error al enviar el correo."));
        }
    });
</script>

</body>
</html>