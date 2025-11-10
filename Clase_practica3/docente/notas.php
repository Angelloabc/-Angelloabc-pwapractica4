<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit();
}

include("../includes/conexion.php");

// Registrar o actualizar nota
if (isset($_POST['guardar'])) {
    $estudiante_id = $_POST['estudiante_id'];
    $asignatura_id = $_POST['asignatura_id'];
    $parcial = $_POST['parcial'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];
    $obs = $_POST['obs'];

    // Verificar si ya existe una nota para ese estudiante y asignatura
    $check = "SELECT * FROM notas WHERE usuario_id = $estudiante_id AND asignatura_id = $asignatura_id AND parcial = $parcial";
    $resCheck = mysqli_query($conexion, $check);

    if (mysqli_num_rows($resCheck) > 0) {
        // Actualizar
        $update = "UPDATE notas SET teoria='$teoria', practica='$practica', obs='$obs',
                   usuario_id_actualizacion={$_SESSION['usuario_id']},
                   fecha_actualizacion=NOW()
                   WHERE usuario_id=$estudiante_id AND asignatura_id=$asignatura_id AND parcial=$parcial";
        mysqli_query($conexion, $update);
        $mensaje = "✅ Nota actualizada correctamente.";
    } else {
        // Insertar
        $insert = "INSERT INTO notas (asignatura_id, usuario_id, parcial, teoria, practica, obs, usuario_id_creacion, fecha_creacion)
                   VALUES ($asignatura_id, $estudiante_id, $parcial, '$teoria', '$practica', '$obs', {$_SESSION['usuario_id']}, NOW())";
        mysqli_query($conexion, $insert);
        $mensaje = "✅ Nota registrada correctamente.";
    }
}

// Eliminar nota
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $delete = "DELETE FROM notas WHERE id = $id";
    mysqli_query($conexion, $delete);
    $mensaje = "🗑️ Nota eliminada correctamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Notas</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            background: #007bff;
            color: white;
            padding: 10px;
        }
        form {
            width: 60%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        label {
            font-weight: bold;
        }
        select, input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #28a745;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a {
            text-decoration: none;
            color: #dc3545;
        }
        a:hover {
            text-decoration: underline;
        }
        .mensaje {
            text-align: center;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>
    <h2>Gestión de Notas - Docente</h2>

    <?php if (isset($mensaje)) echo "<p class='mensaje'>$mensaje</p>"; ?>

    <form method="POST">
        <label>Seleccione Estudiante:</label>
        <select name="estudiante_id" required>
            <option value="">-- Seleccione --</option>
            <?php
            $estudiantes = mysqli_query($conexion, "SELECT id, nombre FROM usuarios WHERE rol = 2");
            while ($est = mysqli_fetch_assoc($estudiantes)) {
                echo "<option value='{$est['id']}'>{$est['nombre']}</option>";
            }
            ?>
        </select>

        <label>Asignatura:</label>
        <select name="asignatura_id" required>
            <option value="">-- Seleccione --</option>
            <?php
            $asignaturas = mysqli_query($conexion, "SELECT id, nombre FROM asignaturas");
            while ($asig = mysqli_fetch_assoc($asignaturas)) {
                echo "<option value='{$asig['id']}'>{$asig['nombre']}</option>";
            }
            ?>
        </select>

        <label>Parcial:</label>
        <select name="parcial" required>
            <option value="1">1er Parcial</option>
            <option value="2">2do Parcial</option>
            <option value="3">Mejoramiento</option>
        </select>

        <label>Nota Teoría:</label>
        <input type="number" name="teoria" step="0.01" min="0" max="10" required>

        <label>Nota Práctica:</label>
        <input type="number" name="practica" step="0.01" min="0" max="10" required>

        <label>Observaciones:</label>
        <textarea name="obs" rows="3"></textarea>

        <button type="submit" name="guardar">💾 Guardar Nota</button>
    </form>

    <h3 style="text-align:center;">📋 Notas Registradas</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Asignatura</th>
            <th>Parcial</th>
            <th>Teoría</th>
            <th>Práctica</th>
            <th>Observación</th>
            <th>Acciones</th>
        </tr>
        <?php
        $notas = mysqli_query($conexion, "SELECT n.id, u.nombre AS estudiante, a.nombre AS asignatura, n.parcial, n.teoria, n.practica, n.obs
                                          FROM notas n
                                          INNER JOIN usuarios u ON n.usuario_id = u.id
                                          INNER JOIN asignaturas a ON n.asignatura_id = a.id
                                          ORDER BY n.id DESC");
        if (mysqli_num_rows($notas) > 0) {
            while ($fila = mysqli_fetch_assoc($notas)) {
                echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['estudiante']}</td>
                        <td>{$fila['asignatura']}</td>
                        <td>{$fila['parcial']}</td>
                        <td>{$fila['teoria']}</td>
                        <td>{$fila['practica']}</td>
                        <td>{$fila['obs']}</td>
                        <td><a href='?eliminar={$fila['id']}'>Eliminar</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No hay notas registradas</td></tr>";
        }
        ?>
    </table>

    <div style="text-align:center; margin: 20px;">
        <a href="../logout.php">🚪 Cerrar sesión</a>
    </div>
</body>
</html>
