<div class="overlay-modal" id="modal-calificacion">
  <div class="modal-contenido">
    <div class="encabezado-modal">
      <h3 id="tituloModalCalificacion">Registrar calificación</h3>
      <button type="button" class="cerrar-modal" data-cerrar="modal-calificacion" aria-label="Cerrar">&times;</button>
    </div>

    <!--
      $listaEstudiantes y $listaMaterias deben venir ya cargados desde la
      base de datos ANTES de este include, en cada página que lo use
      (index.php y calificaciones.php). Mientras no exista la variable
      (por ejemplo si alguien abre esto sin conexión a la base), se
      muestra solo la opción "Selecciona..." para no romper la página.
    -->
    <form id="formCalificacion" action="php/calificaciones/guardar.php" method="POST">
      <input type="hidden" id="idCalificacion" name="id" value="">

      <div class="fila-dos-columnas">
        <div class="campo-formulario">
          <label for="estudianteCalificacion">Estudiante</label>
          <select id="estudianteCalificacion" name="id_estudiante" required>
            <option value="" selected disabled>Selecciona un estudiante</option>
            <?php if (!empty($listaEstudiantes)): foreach ($listaEstudiantes as $est): ?>
            <option value="<?php echo $est['id']; ?>"><?php echo htmlspecialchars($est['nombre']); ?></option>
            <?php endforeach; endif; ?>
          </select>
        </div>
        <div class="campo-formulario">
          <label for="materiaCalificacion">Materia</label>
          <select id="materiaCalificacion" name="id_materia" required>
            <option value="" selected disabled>Selecciona una materia</option>
            <?php if (!empty($listaMaterias)): foreach ($listaMaterias as $mat): ?>
            <option value="<?php echo $mat['id']; ?>"><?php echo htmlspecialchars($mat['ncurso']); ?></option>
            <?php endforeach; endif; ?>
          </select>
        </div>
      </div>

      <div class="fila-dos-columnas">
        <div class="campo-formulario">
          <label for="devocionales">Devocionales</label>
          <input type="number" id="devocionales" name="devocionales" min="0" max="100" placeholder="0-100" required>
        </div>
        <div class="campo-formulario">
          <label for="cotidianos">Cotidianos</label>
          <input type="number" id="cotidianos" name="cotidianos" min="0" max="100" placeholder="0-100" required>
        </div>
        <div class="campo-formulario">
          <label for="complementarios">Complementarios</label>
          <input type="number" id="complementarios" name="complementarios" min="0" max="100" placeholder="0-100" required>
        </div>
        <div class="campo-formulario">
          <label for="proyectos">Proyectos</label>
          <input type="number" id="proyectos" name="proyectos" min="0" max="100" placeholder="0-100" required>
        </div>
      </div>

      <div class="nota-final-auto">
        <div>
          <div class="etiqueta">Nota final</div>
          <div style="font-size:11px; opacity:0.7;">Se calcula automáticamente</div>
        </div>
        <div class="valor" id="notaFinalCalculada">—</div>
      </div>
      <!-- Este campo oculto es el que se manda al servidor como nota_final -->
      <input type="hidden" id="notaFinalInput" name="nota_final">

      <div class="acciones-modal">
        <button type="button" class="boton-cancelar" data-cerrar="modal-calificacion">Cancelar</button>
        <button type="submit" class="boton-guardar">Enviar</button>
      </div>
    </form>
  </div>
</div>
