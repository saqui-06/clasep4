<?php
session_start();
include("../config/conexion.php");

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $docente_id = $_SESSION['id'];

    $sql = "INSERT INTO usuarios 
    (nombre, email, rol, contrasena, usuario_id_creacion, fecha_creacion, hora_creacion)
    VALUES 
    ('$nombre', '$email', 2, '1234', '$docente_id', NOW(), CURTIME())";

    $conn->query($sql);
}

$result = $conn->query("SELECT * FROM usuarios WHERE rol=2");
?>

<h2>Estudiantes</h2>

<form method="POST">
    Nombre: <input name="nombre" required>
    Email: <input name="email" required>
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