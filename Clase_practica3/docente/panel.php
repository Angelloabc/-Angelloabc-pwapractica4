<?php
session_start();
if ($_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Docente</title>
</head>
<body>
  <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>
  <a href="../logout.php">Cerrar sesión</a>
  <hr>
  <h2>Gestión de Notas</h2>
  <a href="agregar_nota.php">Agregar Nota</a> |
  <a href="ver_notas.php">Ver Notas</a>
</body>
</html>
