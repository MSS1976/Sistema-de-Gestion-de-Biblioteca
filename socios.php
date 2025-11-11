<?php
session_start();

// Si no hay sesión iniciada, redirigir al login
if (!isset($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}

// Conexión a la base
require_once __DIR__ . "/conexion.php";

$mensaje = "";
$mensaje_tipo = ""; // success | error

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Sanitización básica
  $nombre   = trim($_POST["nombre"] ?? "");
  $apellido = trim($_POST["apellido"] ?? "");
  $dni      = trim($_POST["dni"] ?? "");
  $email    = trim($_POST["email"] ?? "");

  if ($nombre === "" || $apellido === "" || $dni === "" || $email === "") {
    $mensaje = "Todos los campos son obligatorios.";
    $mensaje_tipo = "error";
  } else {
    // Validación simple de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $mensaje = "El email no tiene un formato válido.";
      $mensaje_tipo = "error";
    } else {
      // Insert con sentencia preparada
      $stmt = $mysqli->prepare("INSERT INTO socios (nombre, apellido, dni, email, estado) VALUES (?, ?, ?, ?, TRUE)");
      if (!$stmt) {
        $mensaje = "Error al preparar la consulta: " . $mysqli->error;
        $mensaje_tipo = "error";
      } else {
        $stmt->bind_param("ssss", $nombre, $apellido, $dni, $email);
        if ($stmt->execute()) {
          $mensaje = " Socio registrado correctamente (ID: " . $stmt->insert_id . ").";
          $mensaje_tipo = "success";
        } else {
          if ($mysqli->errno === 1062) {
            $mensaje = " El DNI ya existe. No se puede duplicar.";
          } else {
            $mensaje = "Error al insertar: (" . $mysqli->errno . ") " . $mysqli->error;
          }
          $mensaje_tipo = "error";
        }
        $stmt->close();
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Socio</title>
  <link rel="stylesheet" href="estilos/main.css">
</head>
<body>
<header><h1>Registrar Socio</h1></header>
<main class="contenedor">

  <!-- Mensaje de resultado -->
  <?php if ($mensaje): ?>
    <div class="alert <?php echo htmlspecialchars($mensaje_tipo); ?>">
      <?php echo htmlspecialchars($mensaje); ?>
    </div>
  <?php endif; ?>

  <!-- Formulario de registro -->
  <form method="post" autocomplete="off">
    <label>Nombre</label>
    <input type="text" name="nombre" required>
    <label>Apellido</label>
    <input type="text" name="apellido" required>
    <label>DNI</label>
    <input type="text" name="dni" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <button type="submit">Registrar</button>
  </form>

  <p style="margin-top:16px;">
    <a class="boton secundario" href="index.php"> Volver al inicio</a> |
    <a class="boton" href="logout.php"> Cerrar sesión</a>
  </p>

  <hr style="margin:30px 0;">

  <h3>Últimos 10 socios cargados</h3>
  <div class="tabla">
    <div class="fila cabecera">
      <div>ID</div><div>Nombre</div><div>Apellido</div><div>DNI</div><div>Email</div><div>Estado</div>
    </div>
    <?php
      $res = $mysqli->query("SELECT id_socio, nombre, apellido, dni, email, estado FROM socios ORDER BY id_socio DESC LIMIT 10");
      if ($res) {
        while ($row = $res->fetch_assoc()) {
          echo '<div class="fila">';
          echo '<div>'.htmlspecialchars($row["id_socio"]).'</div>';
          echo '<div>'.htmlspecialchars($row["nombre"]).'</div>';
          echo '<div>'.htmlspecialchars($row["apellido"]).'</div>';
          echo '<div>'.htmlspecialchars($row["dni"]).'</div>';
          echo '<div>'.htmlspecialchars($row["email"]).'</div>';
          echo '<div>'.($row["estado"] ? "Activo" : "Inactivo").'</div>';
          echo '</div>';
        }
        $res->free();
      } else {
        echo "<p>No fue posible consultar la tabla socios.</p>";
      }
    ?>
  </div>
</main>
</body>
</html>
