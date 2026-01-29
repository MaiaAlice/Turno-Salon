<?php
// Conexión a la base de datos
include "db.php";

// Verificar que venga el ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Eliminar turno
$sql = "DELETE FROM turnos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Todo OK → volver al inicio
    header("Location: index.php");
} else {
    echo "❌ Error al eliminar el turno";
}
?>