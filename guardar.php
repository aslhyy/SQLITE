<?php

// Conectarse (o crear) la base de datos
$db = new SQLite3('bdprueba.db');

// Crear la tabla si no existe 
$db->exec("CREATE TABLE IF NOT EXISTS usuarios ( 
id INTEGER PRIMARY KEY AUTOINCREMENT,
 nombre TEXT NOT NULL, 
 correo TEXT UNIQUE NOT NULL 
 )");

// Obtener los datos del formulario 
$nombre= $_POST['nombre'];
$correo = $_POST['correo'];

// Insertar en la base de datos 
$stmt = $db->prepare('INSERT INTO usuarios (nombre, correo) VALUES (:nombre, :correo)'); 
$stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT); 
$stmt->bindValue(':correo', $correo, SQLITE3_TEXT);

if ($stmt->execute()) {
echo "<h2> Registro guardado correctamente</h2>"; 
echo "<a href='index.html'>Volver</a> <a href='usuarios.php'>Ver usuarios registrados</a>";
} else { 
    echo "<h2>Error al guardar el registro (correo duplicado o fallo de conexión)</h2>"; 
echo "<a href='index.html'>Volver</a> <a href='usuarios.php'>Ver usuarios registrados</a>";
}
?>