<?php
/* nav.php
   Barra de navegación simple, sin caja/fondo blanco: va directo sobre el
   fondo decorativo de la página. $paginaActual se define antes del include
   en cada archivo .php para marcar el link activo (negrita + subrayado verde). */
?>
<nav class="navbar">
  <a href="index.php" class="navbar-logo">
    <img src="img/personitas.png" alt="Discere" class="logo-personitas">
  </a>

  <ul class="navbar-links">
    <li><a href="index.php" class="<?php echo $paginaActual === 'inicio' ? 'activo' : ''; ?>">Inicio</a></li>
    <li><a href="estudiantes.php" class="<?php echo $paginaActual === 'estudiantes' ? 'activo' : ''; ?>">Estudiantes</a></li>
    <li><a href="materias.php" class="<?php echo $paginaActual === 'materias' ? 'activo' : ''; ?>">Materias</a></li>
    <li><a href="calificaciones.php" class="<?php echo $paginaActual === 'calificaciones' ? 'activo' : ''; ?>">Calificaciones</a></li>
  </ul>
</nav>
