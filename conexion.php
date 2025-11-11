<?php
$host = "127.0.0.1";
$usuario = "root";
$contrasena = "";   //  contraseña
$baseDatos = "biblioteca";
$puerto = 3306;         // puerto  MySQL


$mysqli = new mysqli($host, $usuario, $contrasena, $baseDatos, $puerto);

// Verificación de conexión
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}
?>


  