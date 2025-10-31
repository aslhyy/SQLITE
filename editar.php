<?php
$db = new SQLite3('bdprueba.db');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuario = $db->querySingle("SELECT * FROM usuarios WHERE id=$id", true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $stmt = $db->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id");
    $stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT);
    $stmt->bindValue(':correo', $correo, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: usuarios.php");
    exit;
}
?>

<h2>Editar Usuario</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>
    <input type="text" name="correo" value="<?= $usuario['correo'] ?>" required>
    <button type="submit">Actualizar</button>
</form>
<a href="usuarios.php">Volver</a>
