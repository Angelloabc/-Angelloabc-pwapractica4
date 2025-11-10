<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit();
}
include("../includes/conexion.php");

// Consulta: unir notas, asignaturas y estudiantes
$sql = "SELECT n.id, u.nombre AS estudiante, a.nombre AS asignatura, 
               n.parcial, n.teoria, n.practica, n.obs, n.fecha_creacion
        FROM notas n
        INNER JOIN usuarios u ON n.usuario_id = u.id
        INNER JOIN asignaturas a ON n.asignatura_id = a.id
        ORDER BY n.id DESC";

$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Notas Registradas</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
        .volver {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>Notas Registradas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Asignatura</th>
            <th>Parcial</th>
            <th>Teoría</th>
            <th>Práctica</th>
            <th>Observaciones</th>
            <th>Fecha de Registro</th>
        </tr>
        <?php
        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['estudiante']}</td>
                        <td>{$fila['asignatura']}</td>
                        <td>{$fila['parcial']}</td>
                        <td>{$fila['teoria']}</td>
                        <td>{$fila['practica']}</td>
                        <td>{$fila['obs']}</td>
                        <td>{$fila['fecha_creacion']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No hay notas registradas aún.</td></tr>";
        }
        ?>
    </table>

    <div class="volver">
        <a href="index.php">← Volver al Panel Principal</a>
    </div>
</body>
</html>
