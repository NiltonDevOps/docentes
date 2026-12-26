<?php
// Conexión al servidor local (XAMPP) y a la base de datos bddocente
function fnconexion() {
    mysqli_report(MYSQLI_REPORT_OFF);
    $cn = mysqli_connect('localhost', 'root', '', 'bddocente');
    if (!$cn) {
        die("<p class='msg error'>Error de conexión: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }
    mysqli_set_charset($cn, 'utf8mb4');
    return $cn;
}
