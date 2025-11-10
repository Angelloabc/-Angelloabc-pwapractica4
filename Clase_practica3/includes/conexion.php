<?php
$host = "sql112.infinityfree.com"; 
$usuario = "if0_40373805";           
$contrasena = "Z6FNtRr6naY";     
$basedatos = "if0_40373805_XXX";   

$conexion = mysqli_connect($host, $usuario, $contrasena, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
