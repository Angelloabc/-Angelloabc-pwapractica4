<?php
session_start();
include("../includes/conexion.php");


if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit();
}

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asignatura_id = $_POST['asignatura_id'];
    $usuario_id = $_POST['usuario_id'];
    $parcial = $_POST['parcial'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];
    $obs = $_POST['obs'];

    $usuario_creacion = $_SESSION['usuario_id'];
    $fecha = date('Y-m-d H:i:s');
    $hora = date('H:i:s');

    $sql = "INSERT INTO notas (asignatura_id, usuario_id, parcial, teoria, practica, obs, 
            usuario_id_creacion, fecha_creacion, hora_creacion) 
            VALUES ('$asignatura_id', '$usuario_id', '$parcial', '$teoria', '$practica', '$obs',
            '$usuario_creacion', '$fecha', '$hora')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('✅ Nota registrada correctamente');</script>";
    } else {
        echo "<script>alert('❌ Error al registrar nota: " . mysqli_error($conexion) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Calificaciones</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <h1>Registrar Calificaciones</h1>

    <form action="registrar.php" method="POST">
        <label>Asignatura:</label><br>
        <select name="asignatura_id" required>
            <option value="">Seleccione...</option>
            <?php
            $resultado = mysqli_query($conexion, "SELECT * FROM asignaturas");
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<option value='{$fila['id']}'>{$fila['nombre']}</option>";
            }
            ?>
        </select><br><br>

        <label>Estudiante:</label><br>
        <select name="usuario_id" required>
            <option value="">Seleccione...</option>
            <?php
            $resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE rol = 2");
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<option value='{$fila['id']}'>{$fila['nombre']}</option>";
            }
            ?>
        </select><br><br>

        <label>Parcial:</label><br>
        <select name="parcial" required>
            <option value="1">1er Parcial</option>
            <option value="2">2do Parcial</option>
            <option value="3">Mejoramiento</option>
        </select><br><br>

        <label>Nota Teoría:</label><br>
        <input type="number" name="teoria" step="0.01" required><br><br>

        <label>Nota Práctica:</label><br>
        <input type="number" name="practica" step="0.01" required><br><br>

        <label>Observaciones:</label><br>
        <textarea name="obs" rows="3"></textarea><br><br>

        <button type="submit">Guardar Nota</button>
    </form>

    <br>
    <a href="mostrar.php">📋 Ver todas las calificaciones</a> |
    <a href="../logout.php">🚪 Cerrar sesión</a>
</body>
</html>
