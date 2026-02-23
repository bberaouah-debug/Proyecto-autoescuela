<?php
include "db.php";

if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];

    mysqli_query($conexion, "INSERT INTO profesores (nombre, apellidos) 
    VALUES ('$nombre','$apellidos')");
}

if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE profesores SET borrado=1 WHERE id=$id");
}

$profesores = mysqli_query($conexion, "SELECT * FROM profesores WHERE borrado=0");
?>

<h2>Profesores</h2>

<form method="POST">
    Nombre: <input name="nombre" required>
    Apellidos: <input name="apellidos" required>
    <button name="crear">Crear</button>
</form>

<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Acciones</th></tr>

<?php while ($p = mysqli_fetch_assoc($profesores)) { ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['apellidos'] ?></td>
    <td><a href="?borrar=<?= $p['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

