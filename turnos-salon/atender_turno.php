<?php
include "db.php";

$id = $_GET['id'];
$conn->query("UPDATE turnos SET estado='atendido' WHERE id=$id");

header("Location: index.php");