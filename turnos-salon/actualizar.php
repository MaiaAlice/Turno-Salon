<?php
include "db.php";

$id = $_POST['id'];
$cliente = $_POST['cliente'];
$servicio = $_POST['servicio'];
$estado = $_POST['estado'];
$hora = $_POST['hora'];

$conn->query("UPDATE turnos SET
  cliente='$cliente',
  servicio='$servicio',
  estado='$estado',
  hora='$hora'
  WHERE id=$id
");

header("Location: index.php");