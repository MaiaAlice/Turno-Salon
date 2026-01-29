<?php
include "db.php";

$turnos = $conn->query("
  SELECT * FROM turnos 
  ORDER BY estado ASC, hora ASC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Aurora Beauty </title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
  <h1>Aurora Beauty </h1>
</header>

<div class="container">
  <a href="agregar_turno.php" class="btn">+ Nuevo Turno</a>

  <table>
    <tr>
      <th>Cliente</th>
      <th>Servicio</th>
      <th>Fecha</th>
      <th>Hora</th>
      <th>Acciones</th>
    </tr>

    <?php while ($row = $turnos->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['cliente'] ?></td>
        <td><?= $row['servicio'] ?></td>
        <td><?= $row['estado'] ?></td>
        <td><?= $row['hora'] ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-edit">Editar</a>
          <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-delete">Cancelar</a>
          <a href="atender_turno.php?id=<?= $row['id'] ?>" class="btn btn-atender">atender</a>
        </td>
      </tr>
    <?php } ?>

  </table>
</div>

</body>
</html>