<?php
include("conexion.php");

$editando = false;
$semilla_editar = [
    "id" => "",
    "nombre_semilla" => "",
    "codigo_seed" => "",
    "categoria" => "Bosque abedul",
    "enfoque" => "Exploración",
    "estructuras" => "",
    "destacado" => ""
];

if (isset($_GET["editar"])) {
    $id_editar = intval($_GET["editar"]);
    $res_ed =$conexion->query("SELECT * FROM semillas WHERE id = $id_editar");
    if ($res_ed && $res_ed->num_rows > 0) {$editando = true;
        $semilla_editar =$res_ed->fetch_assoc();
    }
}

$estructuras_guardadas = explode(", ", $semilla_editar["estructuras"]);

$busqueda = isset($_GET["buscar"]) ? $conexion->real_escape_string($_GET["buscar"]) : "";
$filtro_cat = isset($_GET["filtro_cat"]) ? $conexion->real_escape_string($_GET["filtro_cat"]) : "";

$sql = "SELECT * FROM semillas WHERE 1=1";
if ($busqueda !== "") {
    $sql .= " AND (nombre_semilla LIKE '%$busqueda\%' OR codigo_seed LIKE '\%$busqueda%' OR destacado LIKE '%$busqueda\%' OR estructuras LIKE '\%$busqueda%')";
}
if ($filtro_cat !== "") {
    $sql .= " AND categoria = '$filtro_cat'";
}
$sql .= " ORDER BY id DESC";

$resultado =$conexion->query($sql);$total_mostradas = $resultado ? $resultado->num_rows : 0;

$res_total =$conexion->query("SELECT COUNT(*) AS total FROM semillas");
$total_bd = $res_total ? $res_total->fetch_assoc()["total"] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semillas Increíbles Bedrock - Génesis 507</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="menu-superior">
        <div class="logo">
            <span>🟩</span>
            <span>Semillas Increíbles Bedrock | Génesis 507</span>
        </div>
        <nav>
            <a href="index.php">🏠 Inicio / Catálogo</a>
            <a href="#formulario-semilla">➕ Nueva Semilla</a>
            <a href="#seccion-catalogo">🧭 Explorar</a>
        </nav>
    </header>

    <div class="barra-herramientas">
        <span>🛠️ Herramientas:</span>
        <a href="index.php#formulario-semilla" class="btn btn-esmeralda">🧱 Agregar Semilla</a>
        <a href="index.php#seccion-catalogo" class="btn btn-lapislazuli">🔍 Buscar / Filtrar</a>
        <a href="index.php" class="btn btn-piedra">🔄 Mostrar Todas</a>
    </div>

    <main class="contenedor">

        <?php if (isset($_GET["mensaje"])): ?>
            <div class="caja-dialogo" id="dialogo-aviso">
                <span>💎 <?php echo htmlspecialchars($_GET["mensaje"]); ?></span>
                <button type="button" class="btn btn-piedra" onclick="document.getElementById('dialogo-aviso').style.display='none'">Cerrar</button>
            </div>
        <?php endif; ?>

        <section class="panel" id="formulario-semilla">
            <h2><?php echo $editando ? "✏️ Modificar Semilla #" . $semilla_editar["id"] : "⛏️ Registrar Nueva Semilla (Minecraft Bedrock)"; ?></h2>

            <form action="acciones.php" method="POST" onsubmit="return confirmarGuardado();">
                <input type="hidden" name="accion" value="<?php echo $editando ? 'actualizar' : 'insertar'; ?>">
                <input type="hidden" name="id" value="<?php echo $semilla_editar["id"]; ?>">

                <div class="grid-form">
                    <div class="campo">
                        <label class="titulo-campo" for="nombre_semilla">🏷️ Nombre de la semilla:</label>
                        <input type="text" id="nombre_semilla" name="nombre_semilla" required
                               placeholder="Ej. Cueva de Amatista Gigante"
                               value="<?php echo htmlspecialchars($semilla_editar["nombre_semilla"]); ?>">
                    </div>

                    <div class="campo">
                        <label class="titulo-campo" for="codigo_seed">🔢 Código Seed (Bedrock):</label>
                        <input type="text" id="codigo_seed" name="codigo_seed" required
                               placeholder="Ej. -849201948271"
                               value="<?php echo htmlspecialchars($semilla_editar["codigo_seed"]); ?>">
                    </div>

                    <div class="campo">
                        <label class="titulo-campo" for="categoria">🗺️ Clasificación / Bioma:</label>
                        <select id="categoria" name="categoria" required>
                            <?php
                            $categorias = ["Bosque abedul", "Jungla", "Montañas", "Cuevas", "Lugares nevados", "Mar"];
                            foreach ($categorias as $cat) {$sel = ($semilla_editar["categoria"] === $cat) ? "selected" : "";
                                echo "<option value='$cat' $sel>$cat</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label class="titulo-campo">⚔️ Enfoque principal:</label>
                        <div class="grupo-opciones">
                            <?php
                            $enfoques = ["Exploración", "Construcción", "Supervivencia"];
                            foreach ($enfoques as $enf) {$chk = ($semilla_editar["enfoque"] === $enf) ? "checked" : "";
                                echo "<label><input type='radio' name='enfoque' value='$enf' $chk required>$enf</label>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="campo">
                        <label class="titulo-campo">🏛️ Estructuras y recursos cercanos:</label>
                        <div class="grupo-opciones">
                            <?php
                            $lista_estructuras = ["Aldea", "Templo / Ruinas", "Cueva / Geoda", "Naufragio / Arrecife", "Portal en ruinas"];
                            foreach ($lista_estructuras as $est) {$chk = in_array($est,$estructuras_guardadas) ? "checked" : "";
                                echo "<label><input type='checkbox' name='estructuras[]' value='$est' $chk>$est</label>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="campo">
                        <label class="titulo-campo" for="extra_lista">✨ Etiqueta rápida (Lista simple):</label>
                        <select id="extra_lista" name="extra_lista" size="4">
                            <option value="Ideal para empezar" selected>🌟 Ideal para empezar</option>
                            <option value="Muchos minerales">💎 Muchos minerales</option>
                            <option value="Paisaje increíble">🏞️ Paisaje increíble</option>
                            <option value="Cerca del spawn">🧭 Cerca del spawn</option>
                        </select>
                    </div>

                    <div class="campo campo-completo">
                        <label class="titulo-campo" for="destacado">📜 ¿Por qué es increíble? (Qué hay en esa cueva, mar o zona):</label>
                        <textarea id="destacado" name="destacado" rows="3" required
                                  placeholder="Ej. En esta parte del mar hay un arrecife gigante junto a un barco hundido con mapa del tesoro..."><?php echo htmlspecialchars($semilla_editar["destacado"]); ?></textarea>
                    </div>
                </div>

                <div style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-esmeralda">
                        <?php echo $editando ? "💾 Guardar Cambios" : "💾 Guardar Semilla"; ?>
                    </button>
                    <?php if ($editando): ?>
                        <a href="index.php" class="btn btn-piedra">❌ Cancelar Edición</a>
                    <?php else: ?>
                        <button type="reset" class="btn btn-piedra">🧹 Limpiar Campos</button>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="panel" id="seccion-catalogo">
            <h2>🧭 Catálogo de Semillas Bedrock (<?php echo $total_mostradas; ?> mostradas)</h2>

            <form method="GET" action="index.php#seccion-catalogo" class="barra-busqueda">
                <input type="text" name="buscar" placeholder="Buscar por nombre, código, estructura o descripción..."
                       value="<?php echo htmlspecialchars($busqueda); ?>">
                <select name="filtro_cat">
                    <option value="">Todas las clasificaciones</option>
                    <?php
                    foreach ($categorias as $cat) {$sel = ($filtro_cat ===$cat) ? "selected" : "";
                        echo "<option value
