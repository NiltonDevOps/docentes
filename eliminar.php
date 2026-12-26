<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Módulo de eliminación</title>
</head>
<body>
  <h1>Resultados de la Operación Realizada</h1>
  <hr>
<?php
include("conexion.php");
$cn  = fnconexion();
$dni = $_POST["txtdni"];

$st = mysqli_prepare($cn, "DELETE FROM docente WHERE dni = ?");
mysqli_stmt_bind_param($st, "s", $dni);

if (!mysqli_stmt_execute($st)) {
    echo "<p class='msg error'>" . htmlspecialchars(mysqli_error($cn)) . "</p>";
} elseif (mysqli_stmt_affected_rows($st) > 0) {
    echo "<p class='msg ok'>Se eliminó el registro</p>";
} else {
    echo "<p class='msg error'>No existe un docente con ese DNI</p>";
}
?>
  <div class="links"><a href="mostrar.php">Verificar</a> <a href="menu.html">Menú</a></div>
</body>
</html>
