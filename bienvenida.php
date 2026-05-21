<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>
        Bienvenido <?php echo $_SESSION['usuario']; ?>
    </h1>

    <a href="logout.php">
        Cerrar Sesión
    </a>

</div>

</body>
</html>