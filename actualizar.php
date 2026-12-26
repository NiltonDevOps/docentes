<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Módulo de actualización</title>
</head>
<body>
  <h1>Actualizar datos del Docente en la bd</h1>
  <hr>
<?php
include("conexion.php");
$cn = fnconexion();

$dni          = $_POST["txtdni"];
$nombres      = $_POST["txtnombres"];
$apellidos    = $_POST["txtapellidos"];
$especialidad = $_POST["txtespecialidad"];
$sueldo       = $_POST["txtsueldo"];
$anio         = $_POST["txtanio"];
$foto         = $_POST["txtfoto"];

$st = mysqli_prepare($cn, "UPDATE docente SET nombres=?, apellidos=?, especialidad=?, sueldo=?, anio_ingreso=?, foto=? WHERE dni=?");
mysqli_stmt_bind_param($st, "sssdiss", $nombres, $apellidos, $especialidad, $sueldo, $anio, $foto, $dni);

if (!mysqli_stmt_execute($st)) {
    echo "<p class='msg error'>" . htmlspecialchars(mysqli_error($cn)) . "</p>";
} elseif (mysqli_stmt_affected_rows($st) > 0) {
    echo "<p class='msg ok'>Se actualizó el registro</p>";
} else {
    echo "<p class='msg error'>No se encontró el DNI o no hubo cambios</p>";
}
?>
  <div class="links"><a href="consulta.html">Consultar</a> <a href="menu.html">Menú</a></div>
</body>
</html>
