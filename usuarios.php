<?php
$db = new SQLite3('bdprueba.db');
$result = $db->query('SELECT * FROM usuarios');
?>
<h2>Lista de Usuarios Registrados</h2>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th>
</tr>
<?php while ($row = $result->fetchArray(SQLITE3_ASSOC)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nombre'] ?></td>
    <td><?= $row['correo'] ?></td>
    <td>
        <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
        <a href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<br>
<a href="index.html">Volver al formulario</a>
