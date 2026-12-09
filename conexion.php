<?php
$servidor = "sql107.infinityfree.com";
$usuario = "if0_43631198";
$contrasena = "TU_CONTRASEÑA_DE_INFINITYFREE";
$basedatos = "if0_43631198_semillasincreiblesgenesisssf507";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>