<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/estilos.css">
<title>Lista de Docentes</title>
</head>
<body>
  <h1>Listado de Docentes</h1>
  <hr>
<?php
include("conexion.php");
$cn = fnconexion();
$rs = mysqli_query($cn, "SELECT dni,nombres,apellidos,especialidad,sueldo,anio_ingreso FROM docente ORDER BY apellidos");
?>
  <table>
    <tr><th>DNI</th><th>Nombres</th><th>Apellidos</th><th>Especialidad</th><th>Sueldo</th><th>Año ingreso</th></tr>
<?php
while ($row = mysqli_fetch_row($rs)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row[0]) . "</td>";
    echo "<td>" . htmlspecialchars($row[1]) . "</td>";
    echo "<td>" . htmlspecialchars($row[2]) . "</td>";
    echo "<td>" . htmlspecialchars($row[3]) . "</td>";
    echo "<td>S/ " . number_format($row[4], 2) . "</td>";
    echo "<td>" . htmlspecialchars($row[5]) . "</td>";
    echo "</tr>";
}
?>
  </table>
  <div class="links"><a href="consulta.html">Volver</a> <a href="menu.html">Menú</a></div>
</body>
</html>
