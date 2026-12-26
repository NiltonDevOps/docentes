<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Validación de usuarios</title>
</head>
<body>
<?php
include("conexion.php");
$cn   = fnconexion();
$usu  = $_POST["txtUsu"]  ?? "";
$pass = hash('sha256', $_POST["txtPass"] ?? "");

$st = mysqli_prepare($cn, "SELECT usu FROM usuarios WHERE usu = ? AND pass = ?");
mysqli_stmt_bind_param($st, "ss", $usu, $pass);
mysqli_stmt_execute($st);
mysqli_stmt_store_result($st);

if (mysqli_stmt_num_rows($st) === 1) {
    header("Location: menu.html");
    exit;
}
?>
  <h1>Validación de Acceso</h1>
  <hr>
  <p class="msg error">ERROR EN ACCESO AL SISTEMA</p>
  <div class="links"><a href="index.html">Volver a intentar</a></div>
</body>
</html>
