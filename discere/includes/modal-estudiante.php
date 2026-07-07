<div class="overlay-modal" id="modal-estudiante">
  <div class="modal-contenido">
    <div class="encabezado-modal">
      <h3 id="tituloModalEstudiante">Nuevo estudiante</h3>
      <button type="button" class="cerrar-modal" data-cerrar="modal-estudiante" aria-label="Cerrar">&times;</button>
    </div>

    <form id="formEstudiante" action="php/estudiantes/guardar.php" method="POST">
      <input type="hidden" id="idEstudiante" name="id" value="">

      <div class="campo-formulario">
        <label for="nombreEstudiante">Nombre completo</label>
        <input type="text" id="nombreEstudiante" name="nombre" placeholder="Ej. María Fernández" required>
      </div>

      <div class="fila-dos-columnas">
        <div class="campo-formulario">
          <label for="cedulaEstudiante">Cédula</label>
          <input type="text" id="cedulaEstudiante" name="cedula" placeholder="1-1234-5678" required>
        </div>
        <div class="campo-formulario">
          <label for="telefonoEstudiante">Teléfono</label>
          <input type="text" id="telefonoEstudiante" name="telefono" placeholder="8888-1111">
        </div>
      </div>

      <div class="campo-formulario">
        <label for="correoEstudiante">Correo</label>
        <input type="email" id="correoEstudiante" name="correo" placeholder="maria@mail.com">
      </div>

      <div class="campo-formulario">
        <label for="paisEstudiante">País</label>
        <input type="text" id="paisEstudiante" name="pais" placeholder="Ej. Costa Rica">
      </div>

      <div class="acciones-modal">
        <button type="button" class="boton-cancelar" data-cerrar="modal-estudiante">Cancelar</button>
        <button type="submit" class="boton-guardar">Enviar</button>
      </div>
    </form>
  </div>
</div>
