<?php
session_start();
include("../config/conexion.php");

if ($_POST) {
    $nombre = $_POST['nombre'];
    $docente_id = $_SESSION['id'];

    $sql = "INSERT INTO asignaturas
    (nombre, usuario_id_creacion, fecha_creacion, hora_creacion)
    VALUES
    ('$nombre', '$docente_id', NOW(), CURTIME())";

    $conn->query($sql);
}

$result = $conn->query("SELECT * FROM asignaturas");
?>

<h2>Asignaturas</h2>

<form method="POST">
    Nombre: <input name="nombre" required>
    <button>Guardar</button>
</form>

<table border="1">
<tr>
    <th>Nombre</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['nombre'] ?></td>
</tr>
<?php } ?>

</table>