<?php
session_start();

// Si no hay sesión activa, redirige al login
if (!isset($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Gestión de Biblioteca</title>
  <link rel="stylesheet" href="estilos/main.css">
</head>
<body>
<header><h1>Sistema de Gestión de Biblioteca</h1></header>
<main class="contenedor">
  <h2>Inicio</h2>
  <p>Demostración funcional (carga de tabla <strong>socios</strong>).</p>

  <nav class="menu">
    <a class="boton" href="socios.php">➕ Registrar socio</a>
    <a class="boton secundario" href="logout.php">🚪 Cerrar sesión</a>
  </nav>

  <p style="margin-top:15px;">Usuario: <?php echo htmlspecialchars($_SESSION["usuario"]); ?></p>
</main>
</body>
</html>

