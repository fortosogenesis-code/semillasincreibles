<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["accion"] === "insertar") {
    $nombre = $conexion->real_escape_string($_POST["nombre_semilla"]);
    $codigo = $conexion->real_escape_string($_POST["codigo_seed"]);
    $categoria = $conexion->real_escape_string($_POST["categoria"]);
    $enfoque = $conexion->real_escape_string($_POST["enfoque"]);

    $estructuras_arr = isset($_POST["estructuras"]) ? $_POST["estructuras"] : [];
    $estructuras = $conexion->real_escape_string(implode(", ", $estructuras_arr));

    $extra = isset($_POST["extra_lista"]) ? "[" . $_POST["extra_lista"] . "] " : "";
    $destacado = $conexion->real_escape_string($extra . $_POST["destacado"]);

    $sql = "INSERT INTO semillas (nombre_semilla, codigo_seed, categoria, enfoque, estructuras, destacado)
            VALUES ('$nombre', '$codigo', '$categoria', '$enfoque', '$estructuras', '$destacado')";

    if ($conexion->query($sql)) {
        header("Location: index.php?mensaje=" . urlencode("¡Semilla '$nombre' guardada correctamente!"));
    } else {
        header("Location: index.php?mensaje=" . urlencode("Error al guardar: " . $conexion->error));
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["accion"] === "actualizar") {
    $id = intval($_POST["id"]);
    $nombre = $conexion->real_escape_string($_POST["nombre_semilla"]);
    $codigo = $conexion->real_escape_string($_POST["codigo_seed"]);
    $categoria = $conexion->real_escape_string($_POST["categoria"]);
    $enfoque = $conexion->real_escape_string($_POST["enfoque"]);

    $estructuras_arr = isset($_POST["estructuras"]) ? $_POST["estructuras"] : [];
    $estructuras = $conexion->real_escape_string(implode(", ", $estructuras_arr));

    $destacado = $conexion->real_escape_string($_POST["destacado"]);

    $sql = "UPDATE semillas SET
                nombre_semilla = '$nombre',
                codigo_seed = '$codigo',
                categoria = '$categoria',
                enfoque = '$enfoque',
                estructuras = '$estructuras',
                destacado = '$destacado'
            WHERE id = $id";

    if ($conexion->query($sql)) {
        header("Location: index.php?mensaje=" . urlencode("¡Semilla #$id actualizada correctamente!"));
    } else {
        header("Location: index.php?mensaje=" . urlencode("Error al actualizar: " . $conexion->error));
    }
    exit();
}

if (isset($_GET["eliminar"])) {
    $id = intval($_GET["eliminar"]);
    $sql = "DELETE FROM semillas WHERE id = $id";

    if ($conexion->query($sql)) {
        header("Location: index.php?mensaje=" . urlencode("Semilla #$id eliminada de la base de datos."));
    } else {
        header("Location: index.php?mensaje=" . urlencode("Error al eliminar: " . $conexion->error));
    }
    exit();
}

header("Location: index.php");
exit();
?>