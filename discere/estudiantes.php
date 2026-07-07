<?php
$paginaActual = 'estudiantes';
$tituloPagina = 'Estudiantes';

include 'php/conexion.php';

$estudiantes = [];
$resultado = $conexion->query('SELECT * FROM ESTUDIANTES ORDER BY nombre');
if ($resultado) {
  $estudiantes = $resultado->fetch_all(MYSQLI_ASSOC);
}

// Fotos de muestra: como la tabla ESTUDIANTES no guarda una foto, se le
// asigna una de estas 5 imágenes rotando según la posición en la lista.
// Si más adelante quieren fotos reales por estudiante, habría que agregar
// una columna "foto" (ej. VARCHAR con el nombre del archivo) a la tabla.
$fotosDisponibles = ['img/estudiante1.png', 'img/estudiante2.png', 'img/estudiante3.png', 'img/estudiante4.png', 'img/estudiante5.png'];
$colores = ['color-gris', 'color-verde', 'color-gris', 'color-verde', 'color-verde'];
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
      <h1>Estudiantes</h1>
      <p><?php echo count($estudiantes); ?> registros activos</p>

      <div class="grilla-tarjetas">
        <?php foreach ($estudiantes as $i => $estudiante): ?>
        <div class="tarjeta-persona <?php echo $colores[$i % count($colores)]; ?>">
          <div class="acciones">
            <button
              type="button"
              title="Editar"
              onclick='editarEstudiante(<?php echo json_encode([
                'id' => $estudiante['id'],
                'nombre' => $estudiante['nombre'],
                'cedula' => $estudiante['cedula'],
                'telefono' => $estudiante['telefono'],
                'correo' => $estudiante['correo'],
                'pais' => $estudiante['pais'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
            >&#9998;</button>
            <button type="button" title="Eliminar" onclick="if(confirm('¿Seguro que quieres eliminar este estudiante?')) window.location.href='php/estudiantes/eliminar.php?id=<?php echo $estudiante['id']; ?>';">&times;</button>
          </div>
          <img class="foto" src="<?php echo $fotosDisponibles[$i % count($fotosDisponibles)]; ?>" alt="<?php echo htmlspecialchars($estudiante['nombre']); ?>">
          <div class="info">
            <div class="nombre"><?php echo htmlspecialchars($estudiante['nombre']); ?></div>
            <div class="detalle">
              ID: <?php echo htmlspecialchars($estudiante['id']); ?> ·
              <?php echo htmlspecialchars($estudiante['correo']); ?> ·
              <?php echo htmlspecialchars($estudiante['telefono']); ?> ·
              <?php echo htmlspecialchars($estudiante['pais']); ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <button
        type="button"
        class="boton-accion marino boton-agregar-solo"
        data-modal="modal-estudiante"
        onclick="document.getElementById('tituloModalEstudiante').textContent='Nuevo estudiante'; document.getElementById('formEstudiante').reset(); document.getElementById('idEstudiante').value='';"
      >+ Agregar estudiante</button>
    </section>

    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/modal-estudiante.php'; ?>

  <script src="js/script.js"></script>
</body>
</html>
