<?php
session_start();
include("../includes/conexion.php");

// Verificar sesión y rol
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 2) {
    header("Location: ../index.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Consulta: obtener las notas del estudiante
$sql = "SELECT a.nombre AS asignatura, n.parcial, n.teoria, n.practica, n.obs, n.fecha_creacion
        FROM notas n
        INNER JOIN asignaturas a ON n.asignatura_id = a.id
        WHERE n.usuario_id = $usuario_id
        ORDER BY n.id DESC";

$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Calificaciones</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #00b09b, #96c93d);
            margin: 0;
            padding: 0;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: #fff;
            margin-top: 50px;
            text-shadow: 0 3px 5px rgba(0,0,0,0.3);
        }

        .tabla-container {
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
            margin: 30px auto;
            width: 90%;
            max-width: 900px;
            overflow-x: auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1em;
        }

        th {
            background-color: #00b09b;
            color: white;
            padding: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .sin-notas {
            text-align: center;
            font-size: 1.1em;
            padding: 20px;
            color: #555;
        }

        .logout {
            background: #ff4d4d;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 40px;
            transition: 0.3s;
        }

        .logout:hover {
            background: #ff1a1a;
            transform: scale(1.05);
        }

        footer {
            margin-top: auto;
            color: white;
            text-align: center;
            font-size: 0.9em;
            padding: 15px;
        }
    </style>
</head>
<body>
    <h1>📋 Mis Calificaciones</h1>
    
    <div class="tabla-container">
        <table>
            <tr>
                <th>Asignatura</th>
                <th>Parcial</th>
                <th>Teoría</th>
                <th>Práctica</th>
                <th>Observaciones</th>
                <th>Fecha</th>
            </tr>
            <?php
            if (mysqli_num_rows($resultado) > 0) {
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>
                            <td>{$fila['asignatura']}</td>
                            <td>{$fila['parcial']}</td>
                            <td>{$fila['teoria']}</td>
                            <td>{$fila['practica']}</td>
                            <td>{$fila['obs']}</td>
                            <td>{$fila['fecha_creacion']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='sin-notas'>No hay calificaciones registradas.</td></tr>";
            }
            ?>
        </table>
    </div>

    <a class="logout" href="../logout.php">🚪 Cerrar sesión</a>

    <footer>© <?php echo date("Y"); ?> Sistema de Calificaciones — Estudiante</footer>
</body>
</html>
