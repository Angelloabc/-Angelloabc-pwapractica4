<?php
session_start();
if ($_SESSION['rol'] != 2) {
    header("Location: ../index.php");
    exit;
}
include("../includes/conexion.php");

$id_est = $_SESSION['id'];
$sql = "SELECT n.id, a.nombre AS asignatura, n.teoria, n.practica, n.parcial
        FROM notas n
        JOIN asignaturas a ON n.asignatura_id=a.id
        WHERE n.usuario_id=$id_est";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Notas del Estudiante</title>
</head>
<body>
  <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>
  <a href="../logout.php">Cerrar sesión</a>
  <h2>Mis Calificaciones</h2>
  <table border="1">
    <tr><th>Asignatura</th><th>Teoría</th><th>Práctica</th><th>Parcial</th></tr>
    <?php while($fila = $resultado->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $fila['asignatura']; ?></td>
        <td><?php echo $fila['teoria']; ?></td>
        <td><?php echo $fila['practica']; ?></td>
        <td><?php echo $fila['parcial']; ?></td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
