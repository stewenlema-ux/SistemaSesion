<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="sidebar">

        <h2>🎓 EduSystem</h2>

        <a href="#">🏠 Inicio</a>
        <a href="#">👨‍🎓 Estudiantes</a>
        <a href="#">📚 Cursos</a>
        <a href="#">⚙ Configuración</a>

        <a class="btn-salir" href="logout.php">
            🚪 Cerrar Sesión
        </a>

    </div>

    <div class="main-content">

        <div class="topbar">

            <h1>
                Bienvenido,
                <?php echo $_SESSION['usuario']; ?>
            </h1>

        </div>

        <div class="cards">

            <div class="card">
                <h2>150</h2>
                <p>Estudiantes</p>
            </div>

            <div class="card">
                <h2>12</h2>
                <p>Cursos</p>
            </div>

            <div class="card">
                <h2>25</h2>
                <p>Docentes</p>
            </div>

        </div>

        <div class="info-box">

            <h2>Información de la sesión</h2>

            <p>
                Usuario conectado:
                <b><?php echo $_SESSION['usuario']; ?></b>
            </p>

            <p>
                Estado:
                <span style="color:green;">
                    ● En línea
                </span>
            </p>

            <p>
                Fecha:
                <?php echo date("d/m/Y"); ?>
            </p>

        </div>

    </div>

</div>

</body>
</html>