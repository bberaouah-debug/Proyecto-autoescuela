<?php
include "db.php";

if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    mysqli_query($conexion, "INSERT INTO clientes (nombre, apellidos, telefono, email) 
    VALUES ('$nombre','$apellidos','$telefono','$email')");
}

if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE clientes SET borrado=1 WHERE id=$id");
}

$clientes = mysqli_query($conexion, "SELECT * FROM clientes WHERE borrado=0");
?>

<h2>Clientes</h2>

<form method="POST">
    Nombre: <input name="nombre" required>
    Apellidos: <input name="apellidos" required>
    Teléfono: <input name="telefono" required>
    Email: <input name="email" required>
    <button name="crear">Crear</button>
</form>

<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Teléfono</th><th>Email</th><th>Acciones</th></tr>

<?php while ($c = mysqli_fetch_assoc($clientes)) { ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['nombre'] ?></td>
    <td><?= $c['apellidos'] ?></td>
    <td><?= $c['telefono'] ?></td>
    <td><?= $c['email'] ?></td>
    <td><a href="?borrar=<?= $c['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

