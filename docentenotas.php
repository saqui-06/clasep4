<?php
include("../config/conexion.php");

$estudiantes = $conn->query("SELECT * FROM usuarios WHERE rol=2");

if ($_POST) {
    $usuario = $_POST['usuario'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];

    $sql = "INSERT INTO notas (usuario_id, teoria, practica)
            VALUES ('$usuario', '$teoria', '$practica')";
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

    Teoría: <input name="teoria"><br>
    Práctica: <input name="practica"><br>

    <button>Guardar</button>
</form>