<?php
/*
  php/estudiantes/eliminar.php
  Borra un estudiante por id. Se llama desde el botón × de cada tarjeta,
  ej: <a href="php/estudiantes/eliminar.php?id=3">
*/

include '../conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
  $consulta = $conexion->prepare('DELETE FROM ESTUDIANTES WHERE id=?');
  $consulta->bind_param('i', $id);
  $consulta->execute();
  $consulta->close();
}

$conexion->close();

header('Location: ../../estudiantes.php');
exit;
