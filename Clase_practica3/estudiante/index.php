<?php
session_start();
include("../includes/conexion.php");

// Verificamos que el usuario haya iniciado sesión y sea estudiante
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 2) {
    header("Location: ../index.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Consulta: obtener las notas del estudiante actual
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
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #a0c4ff, #caffbf);
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 90%;
            max-width: 900px;
            margin: 60px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 30px;
            text-align: center;
        }
        h1 {
            color: #007bff;
            margin-bottom: 20px;
            font-size: 28px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 12px;
            overflow: hidden;
        }
        th {
            background: #007bff;
            color: white;
            padding: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #e3f2fd;
            transition: 0.3s;
        }
        .no-data {
            text-align: center;
            color: #777;
            font-style: italic;
        }
        .logout {
            display: inline-block;
            margin-top: 25px;
            background: #dc3545;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .logout:hover {
            background: #b02a37;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📘 Mis Calificaciones</h1>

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
                echo "<tr><td colspan='6' class='no-data'>No hay calificaciones registradas aún</td></tr>";
            }
            ?>
        </table>

        <a class="logout" href="../logout.php">🚪 Cerrar sesión</a>
    </div>
</body>
</html>
