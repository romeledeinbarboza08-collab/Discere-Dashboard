# Discere — Cómo subir esto a InfinityFree y conectarlo con la base de datos

Todo el proyecto ya está conectado a MySQL (ya no son datos de ejemplo
escritos a mano). Esto es lo que falta para que funcione en InfinityFree.

## 1. Crear las 3 tablas en phpMyAdmin (el de InfinityFree, en línea)

Entren a phpMyAdmin desde el panel de InfinityFree, seleccionen su base de
datos, vayan a la pestaña "SQL" y peguen esto:

```sql
CREATE TABLE ESTUDIANTES (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  cedula VARCHAR(20) NOT NULL,
  telefono VARCHAR(20),
  correo VARCHAR(100),
  pais VARCHAR(50)
);

CREATE TABLE MATERIAS (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ncurso VARCHAR(100) NOT NULL,
  cuatrimestre VARCHAR(5) NOT NULL,
  anio INT NOT NULL,
  docente VARCHAR(100)
);

CREATE TABLE CALIFICACIONES (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_estudiante INT NOT NULL,
  id_materia INT NOT NULL,
  devocionales DECIMAL(5,2),
  cotidianos DECIMAL(5,2),
  complementarios DECIMAL(5,2),
  proyectos DECIMAL(5,2),
  nota_final DECIMAL(5,2),
  fecha DATE DEFAULT (CURRENT_DATE),
  FOREIGN KEY (id_estudiante) REFERENCES ESTUDIANTES(id),
  FOREIGN KEY (id_materia) REFERENCES MATERIAS(id)
);
```

## 2. Poner las credenciales reales en `php/conexion.php`

En el panel de InfinityFree → "MySQL Databases" van a ver algo como:

```
Database Name: if0_12345678_discere
Database Username: if0_12345678
Database Host: sql200.infinityfree.com
```

Abran `php/conexion.php` y reemplacen los 4 valores de arriba (servidor,
usuario, clave, base de datos) por los suyos reales. **El host casi nunca
es "localhost" en InfinityFree** — usen el que les da el panel.

## 3. Subir TODO el proyecto por FTP (no solo la carpeta php/)

InfinityFree te da un usuario y contraseña de FTP (FileZilla funciona
bien). Hay que subir la carpeta completa `discere/` — HTML, CSS, JS,
imágenes y PHP — dentro de la carpeta `htdocs` de tu cuenta.

## 4. Probar

Entren a `https://tudominio.infinityfreeapp.com/discere/index.php` (o el
subdominio que les haya dado InfinityFree). Si `conexion.php` tiene mal
algún dato, van a ver el mensaje de error de conexión directo en
pantalla — eso ayuda a saber qué credencial está mal.

---

## Cómo quedó conectado cada formulario

- **Agregar/editar estudiante** → `php/estudiantes/guardar.php` → tabla `ESTUDIANTES`
- **Agregar/editar materia** → `php/materias/guardar.php` → tabla `MATERIAS`
- **Registrar/editar calificación** → `php/calificaciones/guardar.php` → tabla `CALIFICACIONES`
- Los 3 tienen también `eliminar.php` (se llama desde el botón × de cada tarjeta/fila, con confirmación antes de borrar)

Cada modal tiene un campo oculto `id`:
- Si está vacío → el formulario hace un `INSERT` (agregar nuevo)
- Si tiene un número → hace un `UPDATE` (editar uno existente)

Esto lo maneja solo el botón ✎ de cada tarjeta/fila (llama a
`editarEstudiante()`, `editarMateria()` o `editarCalificacion()` en
`js/script.js`, que llenan el modal con los datos actuales antes de
abrirlo).

## Nota final: se calcula en 2 lados, a propósito

1. En el navegador (JavaScript, `calcularNotaFinal()` en `script.js`) —
   para que se vea en vivo mientras se escribe.
2. En el servidor (PHP, `php/calificaciones/guardar.php`) — este es el
   valor que realmente se guarda. Nunca se confía en el número que manda
   el formulario, por si alguien lo edita a mano desde el navegador.

## Fotos de estudiantes y materias

Las tablas `ESTUDIANTES` y `MATERIAS` no tienen una columna para guardar
una foto — por eso las páginas les asignan una imagen de muestra rotando
entre las 5-6 que ya tienen (`img/estudiante1.png`...`estudiante5.png`,
`img/materia1.png`...`materia6.png`). Si más adelante quieren una foto
real por cada registro, habría que:

1. Agregar una columna `foto VARCHAR(255)` a la tabla
2. Subir las imágenes nuevas a la carpeta `img/`
3. Guardar ahí el nombre del archivo al agregar el registro

Eso ya sería un paso extra (subir archivos desde un formulario), avísenme
si lo quieren y lo armamos.
