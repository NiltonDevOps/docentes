<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Registrar docente</title>
</head>
<body>
  <h1>Registrar los datos del docente en la bd</h1>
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

$st = mysqli_prepare($cn, "INSERT INTO docente (dni,nombres,apellidos,especialidad,sueldo,anio_ingreso,foto)
                           VALUES (?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($st, "ssssdis", $dni, $nombres, $apellidos, $especialidad, $sueldo, $anio, $foto);

if (mysqli_stmt_execute($st)) {
    echo "<p class='msg ok'>Se agregó un nuevo registro</p>";
} elseif (mysqli_errno($cn) == 1062) {
    echo "<p class='msg error'>Ya existe un docente con el DNI " . htmlspecialchars($dni) . "</p>";
} else {
    echo "<p class='msg error'>" . htmlspecialchars(mysqli_error($cn)) . "</p>";
}
?>
  <div class="links"><a href="consulta.html">Consultar</a> <a href="ingreso.html">Agregar otro</a> <a href="menu.html">Menú</a></div>
</body>
</html>
