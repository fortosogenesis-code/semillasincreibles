<?php
$servidor   = getenv('MYSQLHOST') ?: 'localhost';
$usuario    = getenv('MYSQLUSER') ?: 'root';
$contrasena = getenv('MYSQLPASSWORD') ?: '';
$basedatos  = getenv('MYSQLDATABASE') ?: 'semillasincreiblesgenesisssf507';
$puerto     = getenv('MYSQLPORT') ?: 3306;

$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos, (int)$puerto);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
