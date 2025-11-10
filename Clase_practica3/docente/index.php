<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Docente</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            color: #fff;
            margin: 0;
            padding: 0;
            height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 80px auto;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            text-align: center;
        }

        h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.1em;
            margin-bottom: 30px;
            color: #e0e0e0;
        }

        .botones {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        a {
            display: inline-block;
            text-decoration: none;
            background: #ffffff;
            color: #007bff;
            font-weight: bold;
            padding: 12px;
            border-radius: 10px;
            transition: 0.3s;
        }

        a:hover {
            background: #007bff;
            color: #fff;
            transform: scale(1.05);
        }

        .logout {
            background: #ff4d4d;
            color: white;
            font-weight: bold;
        }

        .logout:hover {
            background: #ff1a1a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👨‍🏫 Bienvenido, Docente</h1>
        <p>Seleccione una opción para gestionar su sistema de calificaciones.</p>

        <div class="botones">
            <a href="notas.php">📘 Gestionar Notas</a>
            <a href="asignaturas.php">📚 Gestionar Asignaturas</a>
            <a href="estudiantes.php">👨‍🎓 Ver Estudiantes</a>
            <a class="logout" href="../logout.php">🚪 Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>
