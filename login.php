<?php
session_start();

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

if($usuario == "admin" && $clave == "1234"){

    $_SESSION['usuario'] = $usuario;

    header("Location: dashboard.php");

}else{

    echo "
    <script>
        alert('Usuario o contraseña incorrectos');
        window.location='index.php';
    </script>
    ";

}
?>