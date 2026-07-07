<?php
/* php/calificaciones/eliminar.php — borra una calificación por id. */

include '../conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
  $consulta = $conexion->prepare('DELETE FROM CALIFICACIONES WHERE id=?');
  $consulta->bind_param('i', $id);
  $consulta->execute();
  $consulta->close();
}

$conexion->close();

header('Location: ../../calificaciones.php');
exit;
