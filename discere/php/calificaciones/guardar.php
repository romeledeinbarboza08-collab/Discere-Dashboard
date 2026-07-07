<?php
/*
  php/calificaciones/guardar.php
  Recibe el formulario del modal de "Registrar/Editar calificación".
  El JavaScript ya calcula la nota final en el navegador (para que se vea
  en vivo), pero aquí la volvemos a calcular del lado del servidor — nunca
  hay que confiar solo en lo que manda el navegador, alguien podría editar
  el HTML y mandar cualquier número.
*/

include '../conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$idEstudiante = intval($_POST['id_estudiante'] ?? 0);
$idMateria = intval($_POST['id_materia'] ?? 0);
$devocionales = floatval($_POST['devocionales'] ?? 0);
$cotidianos = floatval($_POST['cotidianos'] ?? 0);
$complementarios = floatval($_POST['complementarios'] ?? 0);
$proyectos = floatval($_POST['proyectos'] ?? 0);

if ($idEstudiante === 0 || $idMateria === 0) {
  die('Debes seleccionar un estudiante y una materia.');
}

// La nota final SIEMPRE se calcula aquí, no se usa el valor que manda el formulario
$notaFinal = round(($devocionales + $cotidianos + $complementarios + $proyectos) / 4, 1);

if ($id > 0) {
  $consulta = $conexion->prepare(
    'UPDATE CALIFICACIONES SET id_estudiante=?, id_materia=?, devocionales=?, cotidianos=?, complementarios=?, proyectos=?, nota_final=? WHERE id=?'
  );
  $consulta->bind_param('iidddddi', $idEstudiante, $idMateria, $devocionales, $cotidianos, $complementarios, $proyectos, $notaFinal, $id);
} else {
  $consulta = $conexion->prepare(
    'INSERT INTO CALIFICACIONES (id_estudiante, id_materia, devocionales, cotidianos, complementarios, proyectos, nota_final) VALUES (?, ?, ?, ?, ?, ?, ?)'
  );
  $consulta->bind_param('iiddddd', $idEstudiante, $idMateria, $devocionales, $cotidianos, $complementarios, $proyectos, $notaFinal);
}

if (!$consulta->execute()) {
  die('Error al guardar: ' . $conexion->error);
}

$consulta->close();
$conexion->close();

header('Location: ../../calificaciones.php');
exit;
