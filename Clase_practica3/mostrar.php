<?php
include("includes/conexion.php");

$sql = "SELECT * FROM calificaciones";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Calificaciones</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; text-align: center; }
        table { margin: 20px auto; border-collapse: collapse; width: 80%; background-color: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background-color: #007bff; color: white; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<h2>Listado de Calificaciones</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Estudiante</th>
        <th>Asignatura</th>
        <th>Nota</th>
        <th>Acciones</th>
    </tr>

    <?php
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td>".$fila['id']."</td>";
        echo "<td>".$fila['estudiante']."</td>";
        echo "<td>".$fila['asignatura']."</td>";
        echo "<td>".$fila['nota']."</td>";
        echo "<td>
                <a href='editar.php?id=".$fila['id']."'>Editar</a> | 
                <a href='eliminar.php?id=".$fila['id']."'>Eliminar</a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>

<a href="index.php">Volver al formulario</a>

</body>
</html>
