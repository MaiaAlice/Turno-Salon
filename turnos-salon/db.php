<?php
$conn = new mysqli("localhost", "root", "", "turnos_salon");

if ($conn->connect_error) {
    die("Error de conexión");
}
?>