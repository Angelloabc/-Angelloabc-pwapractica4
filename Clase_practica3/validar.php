<?php
session_start();
include("includes/conexion.php");

$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND contrasena='$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $usuario = $resultado->fetch_assoc();
    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['rol'] = $usuario['rol'];
    
    if ($usuario['rol'] == 1) {
        header("Location: docente/panel.php");
    } else {
        header("Location: estudiante/panel.php");
    }
} else {
    echo "<script>alert('Datos incorrectos');window.location='index.php';</script>";
}
?>
<?php
session_start();
include("includes/conexion.php");

$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND contrasena='$contrasena'";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['rol'] = $usuario['rol'];
    $_SESSION['nombre'] = $usuario['nombre'];

    
    if ($usuario['rol'] == 1) {
        header("Location: docente/index.php");
    } else {
        header("Location: estudiante/index.php");
    }
} else {
    echo "<script>alert('Correo o contraseña incorrectos');window.location='login.php';</script>";
}
?>
