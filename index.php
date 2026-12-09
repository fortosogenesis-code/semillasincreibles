<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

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
    $res_ed = $conexion->query("SELECT * FROM semillas WHERE id = $id_editar");
    if ($res_ed && $res_ed->num_rows > 0) {
        $editando = true;
        $semilla_editar = $res_ed->fetch_assoc();
    }
}

$estructuras_guardadas = explode(", ", $semilla_editar["estructuras"]);

$busqueda = isset($_GET["buscar"]) ? $conexion->real_escape_string($_GET["buscar"]) : "";
$filtro_cat = isset($_GET["filtro_cat"]) ? $conexion->real_escape_string($_GET["filtro_cat"]) : "";

$sql = "SELECT * FROM semillas WHERE 1=1";
if ($busqueda !== "") {
    $sql .= " AND (nombre_semilla LIKE '%$busqueda%' OR codigo_seed LIKE '%$busqueda%' OR destacado LIKE '%$busqueda%' OR estructuras LIKE '%$busqueda%')";
}
if ($filtro_cat !== "") {
    $sql .= " AND categoria = '$filtro_cat'";
}
$sql .= " ORDER BY id DESC";

$resultado = $conexion->query($sql);
$total_mostradas = $resultado ? $resultado->num_rows : 0;

$res_total = $conexion->query("SELECT COUNT(*) AS total FROM semillas");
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
                            foreach ($categorias as $cat) {
                                $sel = ($semilla_editar["categoria"] === $cat) ? "selected" : "";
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
                            foreach ($enfoques as $enf) {
                                $chk = ($semilla_editar["enfoque"] === $enf) ? "checked" : "";
                                echo "<label><input type='radio' name='enfoque' value='$enf' $chk required> $enf</label>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="campo">
                        <label class="titulo-campo">🏛️ Estructuras y recursos cercanos:</label>
                        <div class="grupo-opciones">
                            <?php
                            $lista_estructuras = ["Aldea", "Templo / Ruinas", "Cueva / Geoda", "Naufragio / Arrecife", "Portal en ruinas"];
                            foreach ($lista_estructuras as $est) {
                                $chk = in_array($est, $estructuras_guardadas) ? "checked" : "";
                                echo "<label><input type='checkbox' name='estructuras[]' value='$est' $chk> $est</label>";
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
                    foreach ($categorias as $cat) {
                        $sel = ($filtro_cat === $cat) ? "selected" : "";
                        echo "<option value='$cat' $sel>$cat</option>";
                    }
                    ?>
                </select>
                <button type="submit" class="btn btn-lapislazuli">🔍 Buscar</button>
                <a href="index.php#seccion-catalogo" class="btn btn-piedra">Ver todas</a>
            </form>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Semilla y Código</th>
                            <th>Clasificación</th>
                            <th>Enfoque y Estructuras</th>
                            <th>¿Por qué es increíble?</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while ($fila = $resultado->fetch_assoc()): ?>
                                <?php
                                $clase_cat = "cat-abedul";
                                $icono_cat = "🌳";
                                if ($fila["categoria"] === "Jungla") { $clase_cat = "cat-jungla"; $icono_cat = "🌿"; }
                                elseif ($fila["categoria"] === "Montañas") { $clase_cat = "cat-montanas"; $icono_cat = "⛰️"; }
                                elseif ($fila["categoria"] === "Cuevas") { $clase_cat = "cat-cuevas"; $icono_cat = "🕳️"; }
                                elseif ($fila["categoria"] === "Lugares nevados") { $clase_cat = "cat-nevados"; $icono_cat = "❄️"; }
                                elseif ($fila["categoria"] === "Mar") { $clase_cat = "cat-mar"; $icono_cat = "🌊"; }
                                ?>
                                <tr>
                                    <td><strong>#<?php echo $fila["id"]; ?></strong></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($fila["nombre_semilla"]); ?></strong><br>
                                        <span class="codigo-pill"><?php echo htmlspecialchars($fila["codigo_seed"]); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $clase_cat; ?>">
                                            <?php echo $icono_cat . " " . htmlspecialchars($fila["categoria"]); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong>Enfoque:</strong> <?php echo htmlspecialchars($fila["enfoque"]); ?><br>
                                        <strong>Hay:</strong> <?php echo htmlspecialchars($fila["estructuras"] ?: "Sin especificar"); ?>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($fila["destacado"])); ?></td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            <a href="index.php?editar=<?php echo $fila["id"]; ?>#formulario-semilla" class="btn btn-oro">✏️ Editar</a>
                                            <a href="acciones.php?eliminar=<?php echo $fila["id"]; ?>"
                                               class="btn btn-redstone"
                                               onclick="return confirm('⚠️ Caja de diálogo: ¿Seguro que deseas eliminar la semilla #<?php echo $fila['id']; ?>?');">
                                               🗑️ Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 20px;">
                                    No se encontraron semillas todavía. ¡Registra tu primera semilla arriba!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="barra-estado">
        <div>
            <span class="estado-ok">● Conectado</span> | BD: <strong>semillasincreiblesgenesisssf507</strong> | Edición: Minecraft Bedrock
        </div>
        <div>
            Semillas guardadas: <strong><?php echo $total_bd; ?></strong> / 15 máx. sugeridas
        </div>
    </footer>

    <script>
        function confirmarGuardado() {
            return confirm("🧱 Confirmación: ¿Deseas guardar los datos de esta semilla en la base de datos?");
        }
    </script>
</body>
</html>
