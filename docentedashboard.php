<?php
session_start();
if ($_SESSION['rol'] != 1) {
    header("Location: ../index.php");
}
?>

<h2>Panel Docente</h2>

<a href="estudiantes.php">Gestionar Estudiantes</a><br>
<a href="notas.php">Gestionar Notas</a><br>
<a href="../logout.php">Salir</a>