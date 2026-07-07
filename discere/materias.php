<?php
$paginaActual = 'materias';
$tituloPagina = 'Materias';

include 'php/conexion.php';

$materias = [];
$resultado = $conexion->query('SELECT * FROM MATERIAS ORDER BY ncurso');
if ($resultado) {
  $materias = $resultado->fetch_all(MYSQLI_ASSOC);
}

// Imágenes de muestra: la tabla MATERIAS no guarda una foto, así que se
// asigna una de estas 6 rotando según la posición. Igual que en
// estudiantes.php, si luego quieren una imagen real por materia habría
// que agregar una columna a la tabla.
$fotosDisponibles = ['img/materia1.png', 'img/materia2.png', 'img/materia3.png', 'img/materia4.png', 'img/materia5.png', 'img/materia6.png'];
$colores = ['color-azul', 'color-oscuro', 'color-azul', 'color-oscuro', 'color-azul', 'color-oscuro'];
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
      <h1>Materias</h1>
      <p><?php echo count($materias); ?> materias activas en Discere</p>

      <div class="grilla-tarjetas">
        <?php foreach ($materias as $i => $materia): ?>
        <div class="tarjeta-persona <?php echo $colores[$i % count($colores)]; ?>">
          <div class="acciones">
            <button
              type="button"
              title="Editar"
              onclick='editarMateria(<?php echo json_encode([
                'id' => $materia['id'],
                'ncurso' => $materia['ncurso'],
                'cuatrimestre' => $materia['cuatrimestre'],
                'anio' => $materia['anio'],
                'docente' => $materia['docente'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
            >&#9998;</button>
            <button type="button" title="Eliminar" onclick="if(confirm('¿Seguro que quieres eliminar esta materia?')) window.location.href='php/materias/eliminar.php?id=<?php echo $materia['id']; ?>';">&times;</button>
          </div>
          <img class="foto" src="<?php echo $fotosDisponibles[$i % count($fotosDisponibles)]; ?>" alt="<?php echo htmlspecialchars($materia['ncurso']); ?>">
          <div class="info">
            <div class="nombre"><?php echo htmlspecialchars($materia['ncurso']); ?></div>
            <div class="detalle">
              Profesor: <?php echo htmlspecialchars($materia['docente']); ?> ·
              Cuatrimestre <?php echo htmlspecialchars($materia['cuatrimestre']); ?> - <?php echo htmlspecialchars($materia['anio']); ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <button
        type="button"
        class="boton-accion verde boton-agregar-solo"
        data-modal="modal-materia"
        onclick="document.getElementById('tituloModalMateria').textContent='Nueva materia'; document.getElementById('formMateria').reset(); document.getElementById('idMateria').value='';"
      >+ Agregar materia</button>
    </section>

    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/modal-materia.php'; ?>

  <script src="js/script.js"></script>
</body>
</html>
