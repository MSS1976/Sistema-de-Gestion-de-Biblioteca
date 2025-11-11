<?php
session_start();

// Si ya está logueado, redirige al inicio
if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="estilos/main.css">
</head>
<body>
  <main class="contenedor">
    <h1>Ingreso al Sistema de Biblioteca</h1>
    <form action="validar_login.php" method="post">
      <label>Usuario</label>
      <input type="text" name="usuario" required>
      <label>Contraseña</label>
      <input type="password" name="password" required>
      <button type="submit">Entrar</button>
    </form>
  </main>
</body>
</html>
