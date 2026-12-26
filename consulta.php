<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Resultado de la consulta</title>
</head>
<body>
  <h1>Resultado de la consulta</h1>
  <hr>
<?php
include("conexion.php");
$cn  = fnconexion();
$dni = $_POST["txtdni"];

$st = mysqli_prepare($cn, "SELECT dni,nombres,apellidos,especialidad,sueldo,anio_ingreso,foto FROM docente WHERE dni = ?");
mysqli_stmt_bind_param($st, "s", $dni);
mysqli_stmt_execute($st);
$rs = mysqli_stmt_get_result($st);

if ($row = mysqli_fetch_assoc($rs)) {
    if (!empty($row["foto"]) && file_exists("img/" . $row["foto"])) {
        echo "<img class='foto' src='img/" . htmlspecialchars($row["foto"]) . "' alt='Foto'>";
    }
    echo "<table>";
    echo "<tr><th>DNI</th><td>"          . htmlspecialchars($row["dni"])          . "</td></tr>";
    echo "<tr><th>Nombres</th><td>"      . htmlspecialchars($row["nombres"])      . "</td></tr>";
    echo "<tr><th>Apellidos</th><td>"    . htmlspecialchars($row["apellidos"])    . "</td></tr>";
    echo "<tr><th>Especialidad</th><td>" . htmlspecialchars($row["especialidad"]) . "</td></tr>";
    echo "<tr><th>Sueldo</th><td>S/ "    . number_format($row["sueldo"], 2)       . "</td></tr>";
    echo "<tr><th>Año de ingreso</th><td>" . htmlspecialchars($row["anio_ingreso"]) . "</td></tr>";
    echo "</table>";
} else {
    echo "<p class='msg error'>No existe un docente con ese DNI</p>";
}
?>
  <div class="links"><a href="consulta.html">Volver</a></div>
</body>
</html>
