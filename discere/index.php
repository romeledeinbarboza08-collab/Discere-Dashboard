<?php
$paginaActual = 'inicio';
$tituloPagina = 'Inicio';

include 'php/conexion.php';

$totalEstudiantes = $conexion->query('SELECT COUNT(*) AS total FROM ESTUDIANTES')->fetch_assoc()['total'];
$totalMaterias = $conexion->query('SELECT COUNT(*) AS total FROM MATERIAS')->fetch_assoc()['total'];

$filaPromedio = $conexion->query('SELECT AVG(nota_final) AS promedio FROM CALIFICACIONES')->fetch_assoc();
$promedioGeneral = $filaPromedio['promedio'] !== null ? round($filaPromedio['promedio'], 1) : '—';

$periodoActual = '2 - 2026'; // Ajusten esto si más adelante lo guardan en la base de datos

// Últimas 5 calificaciones registradas (para la tabla de "Actividades recientes")
$actividadReciente = [];
$consultaActividad = '
  SELECT e.nombre AS estudiante, m.ncurso AS materia, c.nota_final, c.fecha
  FROM CALIFICACIONES c
  JOIN ESTUDIANTES e ON e.id = c.id_estudiante
  JOIN MATERIAS m ON m.id = c.id_materia
  ORDER BY c.id DESC
  LIMIT 5
';
$resultadoActividad = $conexion->query($consultaActividad);
if ($resultadoActividad) {
  $actividadReciente = $resultadoActividad->fetch_all(MYSQLI_ASSOC);
}

// Listas para el modal de "Registrar calificación" (también disponible en Inicio)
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>

  <div class="zona-clara">
    <?php include 'includes/nav.php'; ?>

    <section class="tarjeta-clara tarjeta-inicio">
      <h1>Discere</h1>
      <p>El rigor académico, hecho sistema.</p>
      <img src="img/libroabierto.png" alt="Libro abierto" class="imagen-libro">
    </section>
  </div>

  <div class="zona-oscura">
    <section class="tarjeta-oscura">

      <div class="estadisticas">
        <div class="tarjeta-estadistica color-verde">
          <svg viewBox="0 0 24 24"><circle cx="8" cy="7" r="3"/><path d="M2 20c0-3.3 2.7-6 6-6s6 2.7 6 6z"/><circle cx="17.5" cy="8.5" r="2.3"/><path d="M13.2 20c.4-2.6 2.1-4.4 4.3-4.8 2.4.4 4.5 2.4 4.5 4.8z"/></svg>
          <div class="numero"><?php echo $totalEstudiantes; ?></div>
          <div class="descripcion">Estudiantes bajo seguimiento</div>
        </div>
        <div class="tarjeta-estadistica color-oscuro">
          <svg viewBox="0 0 24 24"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="8" width="4" height="13" rx="1"/><rect x="17" y="3" width="4" height="18" rx="1"/></svg>
          <div class="numero"><?php echo $totalMaterias; ?></div>
          <div class="descripcion">Materias activas</div>
        </div>
        <div class="tarjeta-estadistica color-azul">
          <svg viewBox="0 0 24 24"><path d="M2 4l9 3v13l-9-3V4z"/><path d="M22 4l-9 3v13l9-3V4z" opacity="0.75"/></svg>
          <div class="numero"><?php echo $promedioGeneral; ?></div>
          <div class="descripcion">Promedio general</div>
        </div>
        <div class="tarjeta-estadistica color-oscuro">
          <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><rect x="7" y="2" width="2" height="5" fill="var(--bg-oscuro)"/><rect x="15" y="2" width="2" height="5" fill="var(--bg-oscuro)"/><rect x="6" y="10" width="4" height="3" fill="var(--bg-oscuro)"/><rect x="14" y="10" width="4" height="3" fill="var(--bg-oscuro)"/></svg>
          <div class="numero"><?php echo $periodoActual; ?></div>
          <div class="descripcion">Periodo en curso</div>
        </div>
      </div>

      <div class="fila-contenido">
        <div class="columna-principal">
          <h2>Actividades recientes</h2>
          <table class="tabla-oscura">
            <thead>
              <tr>
                <th></th>
                <th>Estudiante</th>
                <th>Materia</th>
                <th>Nota</th>
                <th>Fecha</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($actividadReciente as $i => $registro): ?>
              <tr>
                <td class="numero-fila"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></td>
                <td><?php echo htmlspecialchars($registro['estudiante']); ?></td>
                <td><?php echo htmlspecialchars($registro['materia']); ?></td>
                <td><?php echo htmlspecialchars($registro['nota_final']); ?></td>
                <td><?php echo htmlspecialchars($registro['fecha']); ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($actividadReciente)): ?>
              <tr><td colspan="5" style="text-align:center; opacity:0.6;">Todavía no hay calificaciones registradas.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="columna-acciones">
          <button type="button" class="boton-accion marino" data-modal="modal-estudiante" onclick="document.getElementById('tituloModalEstudiante').textContent='Nuevo estudiante'; document.getElementById('formEstudiante').reset(); document.getElementById('idEstudiante').value='';">+ Agregar estudiante</button>
          <button type="button" class="boton-accion azul-claro" data-modal="modal-materia" onclick="document.getElementById('tituloModalMateria').textContent='Nueva materia'; document.getElementById('formMateria').reset(); document.getElementById('idMateria').value='';">+ Agregar materia</button>
          <button type="button" class="boton-accion marino" data-modal="modal-calificacion" onclick="document.getElementById('tituloModalCalificacion').textContent='Registrar calificación'; document.getElementById('formCalificacion').reset(); document.getElementById('idCalificacion').value=''; document.getElementById('notaFinalCalculada').textContent='—';">+ Registrar calificación</button>
        </div>
      </div>

    </section>

    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/modal-estudiante.php'; ?>
  <?php include 'includes/modal-materia.php'; ?>
  <?php include 'includes/modal-calificacion.php'; ?>

  <script src="js/script.js"></script>
</body>
</html>
