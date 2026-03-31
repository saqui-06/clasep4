<?php
session_start();
include("../config/conexion.php");

$id = $_SESSION['id'];

$sql = "SELECT n.*, a.nombre as asignatura
        FROM notas n
        JOIN asignaturas a ON n.asignatura_id = a.id
        WHERE n.usuario_id='$id'";

$result = $conn->query($sql);
?>

<h2>Mis Notas</h2>

<table border="1">
<tr>
    <th>Asignatura</th>
    <th>Parcial</th>
    <th>Teoría</th>
    <th>Práctica</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['asignatura'] ?></td>
    <td><?= $row['parcial'] ?></td>
    <td><?= $row['teoria'] ?></td>
    <td><?= $row['practica'] ?></td>
</tr>
<?php } ?>

</table>

<a href="../logout.php">Salir</a>