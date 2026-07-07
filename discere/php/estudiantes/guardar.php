<?php
/*
  php/estudiantes/guardar.php
  Recibe el formulario del modal de "Agregar/Editar estudiante" y hace el
  INSERT o el UPDATE en la tabla ESTUDIANTES según si viene un id o no.
*/

include '../conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nombre = trim($_POST['nombre'] ?? '');
$cedula = trim($_POST['cedula'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$pais = trim($_POST['pais'] ?? '');

if ($nombre === '' || $cedula === '') {
  die('Nombre y cédula son obligatorios.');
}

if ($id > 0) {
  // Editar un estudiante que ya existe
  $consulta = $conexion->prepare(
    'UPDATE ESTUDIANTES SET nombre=?, cedula=?, telefono=?, correo=?, pais=? WHERE id=?'
  );
  $consulta->bind_param('sssssi', $nombre, $cedula, $telefono, $correo, $pais, $id);
} else {
  // Agregar un estudiante nuevo
  $consulta = $conexion->prepare(
    'INSERT INTO ESTUDIANTES (nombre, cedula, telefono, correo, pais) VALUES (?, ?, ?, ?, ?)'
  );
  $consulta->bind_param('sssss', $nombre, $cedula, $telefono, $correo, $pais);
}

if (!$consulta->execute()) {
  die('Error al guardar: ' . $conexion->error);
}

$consulta->close();
$conexion->close();

header('Location: ../../estudiantes.php');
exit;
