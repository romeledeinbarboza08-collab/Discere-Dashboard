/* ==========================================================================
   DISCERE — script.js
   Funciones generales: modo claro/oscuro, modales, cálculo automático
   de la nota final. Todo en JS puro, sin librerías externas.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  inicializarModales();
  inicializarCalculoNotaFinal();
  inicializarFiltroHistorial();
});

/* --------------------------------------------------------------------------
   MODALES (agregar / editar estudiante, materia, calificación)
   Cada modal es un <div class="overlay-modal" id="modal-...">.
   Los botones que lo abren llevan data-modal="id-del-modal".
   Los botones que lo cierran llevan data-cerrar="id-del-modal".
   -------------------------------------------------------------------------- */
function inicializarModales() {
  document.querySelectorAll('[data-modal]').forEach(function (boton) {
    boton.addEventListener('click', function () {
      abrirModal(boton.getAttribute('data-modal'));
    });
  });

  document.querySelectorAll('[data-cerrar]').forEach(function (boton) {
    boton.addEventListener('click', function () {
      cerrarModal(boton.getAttribute('data-cerrar'));
    });
  });

  document.querySelectorAll('.overlay-modal').forEach(function (overlay) {
    overlay.addEventListener('click', function (evento) {
      if (evento.target === overlay) {
        overlay.classList.remove('activo');
      }
    });
  });

  document.addEventListener('keydown', function (evento) {
    if (evento.key === 'Escape') {
      document.querySelectorAll('.overlay-modal.activo').forEach(function (overlay) {
        overlay.classList.remove('activo');
      });
    }
  });
}

function abrirModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.add('activo');
}

function cerrarModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.remove('activo');
}

/* --------------------------------------------------------------------------
   EDITAR UNA CALIFICACIÓN EXISTENTE
   Se llama desde el botón ✎ de cada fila de la tabla (ver calificaciones.php).
   Rellena el mismo modal de "Registrar calificación" con los datos de esa
   fila, y recalcula la nota final para que se vea de una vez.

   NOTA PARA LA BASE DE DATOS: por ahora "estudianteId"/"materiaId" son solo
   la posición de la fila (1, 2, 3...) porque no hay base de datos real
   todavía. Cuando el compañero conecte MySQL, esos ids deben ser el id
   verdadero de la fila en la tabla CALIFICACIONES, para que el UPDATE
   sepa cuál registro modificar (no solo el nombre).
   -------------------------------------------------------------------------- */
function editarCalificacion(datos) {
  const titulo = document.getElementById('tituloModalCalificacion');
  if (titulo) titulo.textContent = 'Editar calificación';

  document.getElementById('idCalificacion').value = datos.id;
  seleccionarOpcion('estudianteCalificacion', datos.estudianteId, datos.estudianteNombre);
  seleccionarOpcion('materiaCalificacion', datos.materiaId, datos.materiaNombre);

  document.getElementById('devocionales').value = datos.devocionales;
  document.getElementById('cotidianos').value = datos.cotidianos;
  document.getElementById('complementarios').value = datos.complementarios;
  document.getElementById('proyectos').value = datos.proyectos;

  calcularNotaFinal();
  abrirModal('modal-calificacion');
}

/* Selecciona una opción en un <select>; si todavía no existe (porque el
   select está vacío mientras no hay base de datos), la crea al vuelo. */
function seleccionarOpcion(idSelect, valor, texto) {
  const select = document.getElementById(idSelect);
  if (!select) return;

  let opcion = Array.from(select.options).find(function (o) { return o.value == valor; });
  if (!opcion) {
    opcion = document.createElement('option');
    opcion.value = valor;
    opcion.textContent = texto;
    select.appendChild(opcion);
  }
  select.value = valor;
}

/* --------------------------------------------------------------------------
   EDITAR UN ESTUDIANTE O MATERIA YA EXISTENTE
   Mismo patrón que editarCalificacion: se llama desde el botón ✎ de cada
   tarjeta (ver estudiantes.php / materias.php), llena el modal con los
   datos de esa fila y lo abre en modo "editar".
   -------------------------------------------------------------------------- */
function editarEstudiante(datos) {
  const titulo = document.getElementById('tituloModalEstudiante');
  if (titulo) titulo.textContent = 'Editar estudiante';

  document.getElementById('idEstudiante').value = datos.id;
  document.getElementById('nombreEstudiante').value = datos.nombre;
  document.getElementById('cedulaEstudiante').value = datos.cedula;
  document.getElementById('telefonoEstudiante').value = datos.telefono;
  document.getElementById('correoEstudiante').value = datos.correo;
  document.getElementById('paisEstudiante').value = datos.pais;

  abrirModal('modal-estudiante');
}

function editarMateria(datos) {
  const titulo = document.getElementById('tituloModalMateria');
  if (titulo) titulo.textContent = 'Editar materia';

  document.getElementById('idMateria').value = datos.id;
  document.getElementById('nombreMateria').value = datos.ncurso;
  document.getElementById('cuatrimestreMateria').value = datos.cuatrimestre;
  document.getElementById('anioMateria').value = datos.anio;
  document.getElementById('docenteMateria').value = datos.docente;

  abrirModal('modal-materia');
}

/* --------------------------------------------------------------------------
   CÁLCULO AUTOMÁTICO DE LA NOTA FINAL (página Calificaciones)
   Nota final = promedio de devocionales, cotidianos, complementarios
   y proyectos. Se recalcula en vivo mientras el usuario escribe.
   -------------------------------------------------------------------------- */
function inicializarCalculoNotaFinal() {
  const camposNota = ['devocionales', 'cotidianos', 'complementarios', 'proyectos'];
  const inputs = camposNota
    .map(function (id) { return document.getElementById(id); })
    .filter(Boolean);

  if (inputs.length === 0) return;

  inputs.forEach(function (input) {
    input.addEventListener('input', calcularNotaFinal);
  });
}

function calcularNotaFinal() {
  const ids = ['devocionales', 'cotidianos', 'complementarios', 'proyectos'];
  const salida = document.getElementById('notaFinalCalculada');
  if (!salida) return;

  const valores = ids.map(function (id) {
    const el = document.getElementById(id);
    const valor = el ? parseFloat(el.value) : NaN;
    return isNaN(valor) ? null : valor;
  });

  if (valores.includes(null)) {
    salida.textContent = '—';
    return;
  }

  const suma = valores.reduce(function (acumulado, valor) { return acumulado + valor; }, 0);
  const promedio = suma / valores.length;
  salida.textContent = promedio.toFixed(1);

  // Este valor es el que se debe enviar al servidor como nota_final
  // al guardar el formulario (ver comentario en php/calificaciones/guardar.php)
  const campoOculto = document.getElementById('notaFinalInput');
  if (campoOculto) campoOculto.value = promedio.toFixed(1);
}

/* --------------------------------------------------------------------------
   FILTRO "VER HISTORIAL DE" en la página de Calificaciones.
   Por ahora filtra las filas ya presentes en el HTML (data-estudiante).
   Cuando el compañero conecte la base de datos, esto se puede reemplazar
   por una petición fetch() a un endpoint PHP que reciba el id del
   estudiante y devuelva solo sus calificaciones.
   -------------------------------------------------------------------------- */
function inicializarFiltroHistorial() {
  const selectEstudiante = document.getElementById('filtroEstudiante');
  const selectMateria = document.getElementById('filtroMateria');
  if (!selectEstudiante) return;

  function aplicarFiltro() {
    const estudiante = selectEstudiante.value;
    const materia = selectMateria ? selectMateria.value : 'todos';

    document.querySelectorAll('#tablaCalificaciones tbody tr').forEach(function (fila) {
      const coincideEstudiante = estudiante === 'todos' || fila.getAttribute('data-estudiante') === estudiante;
      const coincideMateria = materia === 'todos' || fila.getAttribute('data-materia') === materia;
      fila.style.display = (coincideEstudiante && coincideMateria) ? '' : 'none';
    });
  }

  selectEstudiante.addEventListener('change', aplicarFiltro);
  if (selectMateria) selectMateria.addEventListener('change', aplicarFiltro);
}
