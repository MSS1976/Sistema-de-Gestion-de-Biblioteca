<<?php
session_start();

// Datos fijos de acceso
$usuario = $_POST["usuario"] ?? "";
$password = $_POST["password"] ?? "";

// Credenciales fijas
if ($usuario === "admin" && $password === "admin") {
    $_SESSION["usuario"] = $usuario;
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Usuario o contraseña incorrectos');window.location='login.php';</script>";
    exit;
}
?>

