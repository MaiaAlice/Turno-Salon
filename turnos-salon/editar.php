<?php
include "db.php";
$id = $_GET['id'];
$turno = $conn->query("SELECT * FROM turnos WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Editar Turno</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
  <h1>Editar Turno</h1>
</header>

<form action="actualizar.php" method="POST">
  <input type="hidden" name="id" value="<?=$turno['id']?>">
  <input type="text" name="cliente" value="<?=$turno['cliente']?>" required>
  <input type="text" name="servicio" value="<?=$turno['servicio']?>" required>
  <input type="date" name="estado" value="<?=$turno['estado']?>" required>
  <input type="time" name="hora" value="<?=$turno['hora']?>" required>
  <button>Guardar Cambios</button>
</form>

</body>
</html>