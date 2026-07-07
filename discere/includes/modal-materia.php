<div class="overlay-modal" id="modal-materia">
  <div class="modal-contenido">
    <div class="encabezado-modal">
      <h3 id="tituloModalMateria">Nueva materia</h3>
      <button type="button" class="cerrar-modal" data-cerrar="modal-materia" aria-label="Cerrar">&times;</button>
    </div>

    <form id="formMateria" action="php/materias/guardar.php" method="POST">
      <input type="hidden" id="idMateria" name="id" value="">

      <div class="campo-formulario">
        <label for="nombreMateria">Nombre del curso</label>
        <input type="text" id="nombreMateria" name="ncurso" placeholder="Ej. Bases de Datos" required>
      </div>

      <div class="fila-dos-columnas">
        <div class="campo-formulario">
          <label for="cuatrimestreMateria">Cuatrimestre</label>
          <select id="cuatrimestreMateria" name="cuatrimestre">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
          </select>
        </div>
        <div class="campo-formulario">
          <label for="anioMateria">Año</label>
          <input type="number" id="anioMateria" name="anio" placeholder="2026" required>
        </div>
      </div>

      <div class="campo-formulario">
        <label for="docenteMateria">Docente</label>
        <input type="text" id="docenteMateria" name="docente" placeholder="Ej. R. Jiménez" required>
      </div>

      <div class="acciones-modal">
        <button type="button" class="boton-cancelar" data-cerrar="modal-materia">Cancelar</button>
        <button type="submit" class="boton-guardar">Enviar</button>
      </div>
    </form>
  </div>
</div>
