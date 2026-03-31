<?php
session_start();
include("config/conexion.php");

$email = $_POST['email'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND contrasena='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $_SESSION['id'] = $user['id'];
    $_SESSION['rol'] = $user['rol'];

    if ($user['rol'] == 1) {
        header("Location: docente/dashboard.php");
    } else {
        header("Location: estudiante/notas.php");
    }

} else {
    echo "Datos incorrectos";
}
?>