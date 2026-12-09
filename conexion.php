<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servidor   = getenv('MYSQLHOST') ?: ($_ENV['MYSQLHOST'] ?? ($_SERVER['MYSQLHOST'] ?? ''));
$usuario    = getenv('MYSQLUSER') ?: ($_ENV['MYSQLUSER'] ?? ($_SERVER['MYSQLUSER'] ?? ''));
$contrasena = getenv('MYSQLPASSWORD') ?: ($_ENV['MYSQLPASSWORD'] ?? ($_SERVER['MYSQLPASSWORD'] ?? ''));
$basedatos  = getenv('MYSQLDATABASE') ?: ($_ENV['MYSQLDATABASE'] ?? ($_SERVER['MYSQLDATABASE'] ?? 'semillasincreiblesgenesisssf507'));
$puerto     = getenv('MYSQLPORT') ?: ($_ENV['MYSQLPORT'] ?? ($_SERVER['MYSQLPORT'] ?? 3306));

if ($servidor === '' || $usuario === '') {
    die("Faltan variables de conexión en el entorno (MYSQLHOST / MYSQLUSER). Revisa la pestaña Variables de semillasincreibles en Railway.");
}

try {
    $conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos, (int)$puerto);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Error al conectar a MySQL: " . htmlspecialchars($e->getMessage()));
}
