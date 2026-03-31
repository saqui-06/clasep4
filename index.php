<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form action="login.php" method="POST">
    Email: <input type="email" name="email"><br>
    Contraseña: <input type="password" name="pass"><br>
    <button type="submit">Ingresar</button>
</form>

</body>
</html>