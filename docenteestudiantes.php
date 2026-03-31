<?php
include("../config/conexion.php");

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nombre, email, rol, contrasena)
            VALUES ('$nombre', '$email', 2, '1234')";
    $conn->query($sql);
}

$result = $conn->query("SELECT * FROM usuarios WHERE rol=2");
?>

<h2>Estudiantes</h2>

<form method="POST">
    Nombre: <input name="nombre">
    Email: <input name="email">
    <button>Guardar</button>
</form>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Email</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['nombre'] ?></td>
    <td><?= $row['email'] ?></td>
</tr>
<?php } ?>

</table>