<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Session</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="left">

        <h1>🎓 Sistema Escolar</h1>

        <p>
            Proyecto usando variables de sesión en PHP
        </p>

    </div>

    <div class="right">

        <form action="login.php" method="POST">

            <h2>Iniciar Sesión</h2>

            <input type="text"
                   name="usuario"
                   placeholder="Usuario"
                   required>

            <input type="password"
                   name="clave"
                   placeholder="Contraseña"
                   required>

            <button type="submit">
                INGRESAR
            </button>

        </form>

    </div>

</div>

</body>
</html>