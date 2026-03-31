<?php
session_start();
include("../config/conexion.php");

$id = $_SESSION['id'];

$sql = "SELECT * FROM notas WHERE usuario_id='$id'";
$result = $conn->query($sql);
?>

<h2>Mis Notas</h2>

<table border="1">
<tr>
    <th>Teoría</th>
    <th>Práctica</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['teoria'] ?></td>
    <td><?= $row['practica'] ?></td>
</tr>
<?php } ?>

</table>

<a href="../logout.php">Salir</a>