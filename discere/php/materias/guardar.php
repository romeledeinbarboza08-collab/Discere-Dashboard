<?php
/*
  php/materias/guardar.php
  Recibe el formulario del modal de "Agregar/Editar materia" y hace el
  INSERT o el UPDATE en la tabla MATERIAS según si viene un id o no.
*/

include '../conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$ncurso = trim($_POST['ncurso'] ?? '');
$cuatrimestre = trim($_POST['cuatrimestre'] ?? '');
$anio = intval($_POST['anio'] ?? 0);
$docente = trim($_POST['docente'] ?? '');

if ($ncurso === '' || $anio === 0) {
  die('Nombre del curso y año son obligatorios.');
}

if ($id > 0) {
  $consulta = $conexion->prepare(
    'UPDATE MATERIAS SET ncurso=?, cuatrimestre=?, anio=?, docente=? WHERE id=?'
  );
  $consulta->bind_param('ssisi', $ncurso, $cuatrimestre, $anio, $docente, $id);
} else {
  $consulta = $conexion->prepare(
    'INSERT INTO MATERIAS (ncurso, cuatrimestre, anio, docente) VALUES (?, ?, ?, ?)'
  );
  $consulta->bind_param('ssis', $ncurso, $cuatrimestre, $anio, $docente);
}

if (!$consulta->execute()) {
  die('Error al guardar: ' . $conexion->error);
}

$consulta->close();
$conexion->close();

header('Location: ../../materias.php');
exit;
