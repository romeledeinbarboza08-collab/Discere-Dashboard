<?php
/*
  conexion.php
  Conexión a MySQL vía mysqli, para usar en InfinityFree.

  DÓNDE SACAR ESTOS 4 DATOS EN INFINITYFREE:
  1. Entra al panel de tu cuenta (client area) -> "MySQL Databases"
  2. Ahí ves algo como:
       Database Name: if0_12345678_discere
       Database Username: if0_12345678
       Database Host: sql200.infinityfree.com   <- OJO, casi nunca es "localhost"
  3. La contraseña es la misma que pusiste al crear la base de datos
     (si no la recuerdas, en ese mismo panel hay opción de resetearla)

  Reemplaza los 4 valores de abajo por los tuyos reales.
*/

$servidor = 'sqlXXX.infinityfree.com';   // <- tu "Database Host" real
$usuario = 'if0_XXXXXXXX';               // <- tu "Database Username" real
$clave = 'TU_CONTRASEÑA_AQUI';           // <- la contraseña que pusiste
$baseDeDatos = 'if0_XXXXXXXX_discere';   // <- tu "Database Name" real

$conexion = new mysqli($servidor, $usuario, $clave, $baseDeDatos);

if ($conexion->connect_error) {
  die('Error de conexión a la base de datos: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');
