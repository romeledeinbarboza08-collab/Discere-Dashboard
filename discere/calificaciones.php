<?php
$paginaActual = 'calificaciones';
$tituloPagina = 'Calificaciones';

include 'php/conexion.php';

// Listas para llenar los <select> del modal (estudiante y materia)
$listaEstudiantes = [];
$resEstudiantes = $conexion->query('SELECT id, nombre FROM ESTUDIANTES ORDER BY nombre');
if ($resEstudiantes) {
  $listaEstudiantes = $resEstudiantes->fetch_all(MYSQLI_ASSOC);
}

$listaMaterias = [];
$resMaterias = $conexion->query('SELECT id, ncurso FROM MATERIAS ORDER BY ncurso');
if ($resMaterias) {
  $listaMaterias = $resMaterias->fetch_all(MYSQLI_ASSOC);
}

// Calificaciones con JOIN para traer el nombre del estudiante y la materia
$calificaciones = [];
$consultaCalificaciones = '
  SELECT c.id, c.id_estudiante, c.id_materia, e.nombre AS estudiante, m.ncurso AS materia,
         c.devocionales, c.cotidianos, c.complementarios, c.proyectos, c.nota_final
  FROM CALIFICACIONES c
  JOIN ESTUDIANTES e ON e.id = c.id_estudiante
  JOIN MATERIAS m ON m.id = c.id_materia
  ORDER BY c.id DESC
';
$resultado = $conexion->query($consultaCalificaciones);
if ($resultado) {
  $calificaciones = $resultado->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>

  <div class="zona-clara">
    <?php include 'includes/nav.php'; ?>

    <section class="tarjeta-clara">
      <h1>Calificaciones</h1>
      <p>Registro de notas · Cuatrimestre 2 2026</p>

      <div class="filtro-historial-claro">
        <span>Ver historial de:</span>
        <select id="filtroEstudiante">
          <option value="todos">Todos los estudiantes</option>
          <?php foreach ($listaEstudiantes as $est): ?>
          <option value="<?php echo htmlspecialchars($est['nombre']); ?>"><?php echo htmlspecialchars($est['nombre']); ?></option>
          <?php endforeach; ?>
        </select>
        <span>·</span>
        <select id="filtroMateria">
          <option value="todos">Todas las materias</option>
          <?php foreach ($listaMaterias as $mat): ?>
          <option value="<?php echo htmlspecialchars($mat['ncurso']); ?>"><?php echo htmlspecialchars($mat['ncurso']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <table class="tabla-clara" id="tablaCalificaciones">
        <thead>
          <tr>
            <th></th>
            <th>Estudiante</th>
            <th>Materia</th>
            <th>Devoc.</th>
            <th>Cotid.</th>
            <th>Compl.</th>
            <th>Proy.</th>
            <th>Final</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($calificaciones as $i => $registro): ?>
          <tr data-estudiante="<?php echo htmlspecialchars($registro['estudiante']); ?>" data-materia="<?php echo htmlspecialchars($registro['materia']); ?>">
            <td class="numero-fila"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></td>
            <td class="nombre-estudiante"><?php echo htmlspecialchars($registro['estudiante']); ?></td>
            <td><?php echo htmlspecialchars($registro['materia']); ?></td>
            <td><?php echo htmlspecialchars($registro['devocionales']); ?></td>
            <td><?php echo htmlspecialchars($registro['cotidianos']); ?></td>
            <td><?php echo htmlspecialchars($registro['complementarios']); ?></td>
            <td><?php echo htmlspecialchars($registro['proyectos']); ?></td>
            <td class="nota-final"><?php echo htmlspecialchars($registro['nota_final']); ?></td>
            <td>
              <button
                type="button"
                title="Editar"
                onclick='editarCalificacion(<?php echo json_encode([
                  'id' => $registro['id'],
                  'estudianteId' => $registro['id_estudiante'],
                  'estudianteNombre' => $registro['estudiante'],
                  'materiaId' => $registro['id_materia'],
                  'materiaNombre' => $registro['materia'],
                  'devocionales' => $registro['devocionales'],
                  'cotidianos' => $registro['cotidianos'],
                  'complementarios' => $registro['complementarios'],
                  'proyectos' => $registro['proyectos'],
                ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
              >&#9998;</button>
              <button type="button" title="Eliminar" onclick="if(confirm('¿Seguro que quieres eliminar esta calificación?')) window.location.href='php/calificaciones/eliminar.php?id=<?php echo $registro['id']; ?>';">&times;</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <button
        type="button"
        class="boton-accion marino boton-agregar-solo"
        data-modal="modal-calificacion"
        onclick="document.getElementById('tituloModalCalificacion').textContent='Registrar calificación'; document.getElementById('formCalificacion').reset(); document.getElementById('idCalificacion').value=''; document.getElementById('notaFinalCalculada').textContent='—';"
      >+ Registrar calificación</button>
    </section>

    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/modal-calificacion.php'; ?>

  <script src="js/script.js"></script>
</body>
</html>
