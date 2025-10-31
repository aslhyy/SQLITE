<?php
$db = new SQLite3('bdprueba.db');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // convierte a número por seguridad
    $db->exec("DELETE FROM usuarios WHERE id = $id");
}

header("Location: usuarios.php");
exit;
?>
