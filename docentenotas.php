<?php
session_start();
include("../config/conexion.php");

$docente_id = $_SESSION['id'];

$estudiantes = $conn->query("SELECT * FROM usuarios WHERE rol=2");
$asignaturas = $conn->query("SELECT * FROM asignaturas");

if ($_POST) {
    $usuario = $_POST['usuario'];
    $asignatura = $_POST['asignatura'];
    $parcial = $_POST['parcial'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];

    $sql = "INSERT INTO notas 
    (asignatura_id, usuario_id, parcial, teoria, practica,
     usuario_id_creacion, fecha_creacion, hora_creacion)
    VALUES 
    ('$asignatura', '$usuario', '$parcial', '$teoria', '$practica',
     '$docente_id', NOW(), CURTIME())";

    $conn->query($sql);
}
?>

<h2>Registrar Notas</h2>

<form method="POST">

    Estudiante:
    <select name="usuario">
        <?php while($e = $estudiantes->fetch_assoc()) { ?>
            <option value="<?= $e['id'] ?>">
                <?= $e['nombre'] ?>
            </option>
        <?php } ?>
    </select><br>

    Asignatura:
    <select name="asignatura">
        <?php while($a = $asignaturas->fetch_assoc()) { ?>
            <option value="<?= $a['id'] ?>">
                <?= $a['nombre'] ?>
            </option>
        <?php } ?>
    </select><br>

    Parcial:
    <select name="parcial">
        <option value="1">1er Parcial</option>
        <option value="2">2do Parcial</option>
        <option value="3">Mejoramiento</option>
    </select><br>

    Teoría: <input name="teoria" required><br>
    Práctica: <input name="practica" required><br>

    <button>Guardar</button>
</form>