<?php
include "db.php";

if($_POST){
    $cliente = $_POST['cliente'];
    $servicio = $_POST['servicio'];
    $hora = $_POST['hora'];

    $conn->query("
        INSERT INTO turnos (cliente, servicio, hora)
        VALUES ('$cliente', '$servicio', '$hora')
    ");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Turno</title>
 <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>➕ Nuevo Turno</h2>

<form method="POST">
    <input type="text" name="cliente" placeholder="Nombre del cliente" required>
    <input type="text" name="servicio" placeholder="Servicio" required>
    <input type="time" name="hora" required>
    <button>Guardar</button>
    <a href="index.php">⬅️ Volver</a>
</form>


</body>
</html>