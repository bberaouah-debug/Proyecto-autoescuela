<?php
include "db.php";

if (isset($_POST['crear'])) {
    $matricula = $_POST['matricula'];
    $modelo = $_POST['modelo'];

    mysqli_query($conexion, "INSERT INTO vehiculos (matricula, modelo) 
    VALUES ('$matricula','$modelo')");
}

if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE vehiculos SET borrado=1 WHERE id=$id");
}

$vehiculos = mysqli_query($conexion, "SELECT * FROM vehiculos WHERE borrado=0");
?>

<h2>Vehículos</h2>

<form method="POST">
    Matrícula: <input name="matricula" required>
    Modelo: <input name="modelo" required>
    <button name="crear">Crear</button>
</form>

<table border="1">
<tr><th>ID</th><th>Matrícula</th><th>Modelo</th><th>Acciones</th></tr>

<?php while ($v = mysqli_fetch_assoc($vehiculos)) { ?>
<tr>
    <td><?= $v['id'] ?></td>
    <td><?= $v['matricula'] ?></td>
    <td><?= $v['modelo'] ?></td>
    <td><a href="?borrar=<?= $v['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

