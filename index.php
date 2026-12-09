<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo "Paso 1: PHP funciona<br>";

$host = getenv('MYSQLHOST');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');
$db   = getenv('MYSQLDATABASE');
$port = getenv('MYSQLPORT') ?: 3306;

echo "Host: " . var_export($host, true) . "<br>";
echo "DB: " . var_export($db, true) . "<br>";

$conexion = @new mysqli($host, $user, $pass, $db, (int)$port);

if ($conexion->connect_error) {
    die("Paso 2: Fallo MySQL -> " . $conexion->connect_error);
}

echo "Paso 3: Conecto a MySQL bien!";
