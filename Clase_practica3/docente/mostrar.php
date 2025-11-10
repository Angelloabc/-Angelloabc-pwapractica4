<?php
session_start();
include("../includes/conexion.php");


if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit();
}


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
    <title>Listado de Calificaciones</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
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
    </style>
</head>
<body>
    <h1>Listado de Calificaciones</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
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
            echo "<tr><td colspan='8'>No hay calificaciones registradas</td></tr>";
        }
        ?>
    </table>

    <div
