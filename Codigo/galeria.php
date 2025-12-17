<?php
// NOTA: session_start() ha sido eliminado de aquí y debe estar en conexion.php para evitar Notice.
require_once("conexion.php"); 

// --- 1. PROTECCIÓN DE SESIÓN ---
if (!isset($_SESSION['user_id']) || $_SESSION['loggedin'] !== true) {
    header("Location: log_in.php"); 
    exit;
}

$usuario_id = $_SESSION['user_id'];
$usuario_nombre = $_SESSION['user_name'];

$conexion = conectarDB();

// --- 2. CÁLCULO DEL PROGRESO (Total vs. Obtenidos) ---

// A) Total de fragmentos en la colección
$sql_total = "SELECT COUNT(id_fragmento) AS total_fragmentos FROM fragmentos";
$resultado_total = mysqli_query($conexion, $sql_total);
$total_fragmentos = mysqli_fetch_assoc($resultado_total)['total_fragmentos'] ?? 0;

// B) Fragmentos que el usuario HA OBTENIDO (usando el ID de sesión)
$sql_obtenidos = "SELECT COUNT(id_registro) AS fragmentos_obtenidos FROM progreso WHERE usuario_id = ?";
$stmt_obtenidos = mysqli_prepare($conexion, $sql_obtenidos);
mysqli_stmt_bind_param($stmt_obtenidos, "i", $usuario_id);
mysqli_stmt_execute($stmt_obtenidos);
$resultado_obtenidos = mysqli_stmt_get_result($stmt_obtenidos);
$fragmentos_obtenidos = mysqli_fetch_assoc($resultado_obtenidos)['fragmentos_obtenidos'] ?? 0;
mysqli_stmt_close($stmt_obtenidos);

// C) Cálculo del Porcentaje
$porcentaje_progreso = 0;
if ($total_fragmentos > 0) {
    $porcentaje_progreso = round(($fragmentos_obtenidos / $total_fragmentos) * 100);
}

// --- 3. LISTADO DE TODOS LOS FRAGMENTOS PARA LA VISUALIZACIÓN ---

// Consulta para obtener todos los fragmentos y marcar si el usuario lo tiene (JOIN con progreso)
// IMPORTANTE: f.descripcion y p.fecha_sellado deben existir en la BBDD
$sql_lista = "
    SELECT 
        f.id_fragmento, 
        f.nombre, 
        f.ruta_archivo_png, 
        p.id_registro IS NOT NULL AS obtenido,
        f.descripcion, 
        p.fecha_sellado 
    FROM fragmentos f
    LEFT JOIN progreso p ON f.id_fragmento = p.fragmento_id AND p.usuario_id = ?
    ORDER BY f.orden ASC
";
$stmt_lista = mysqli_prepare($conexion, $sql_lista);

if ($stmt_lista) {
    mysqli_stmt_bind_param($stmt_lista, "i", $usuario_id);
    mysqli_stmt_execute($stmt_lista);
    $resultado_lista = mysqli_stmt_get_result($stmt_lista);
    $lista_fragmentos = mysqli_fetch_all($resultado_lista, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt_lista);
} else {
    // Si la preparación falla (ej. columna no existe), registra el error
    error_log("Error al preparar la consulta de lista de fragmentos: " . mysqli_error($conexion));
    $lista_fragmentos = [];
}

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Galería de Colección - Proyecto NFC</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <main>
        <nav class="nav-bar" role="navigation" aria-label="Navegación principal">
            <a class="nav-btn" href="mapa.php">MAPA</a>
            <a class="nav-btn active" href="galeria.php">GALERIA</a>
            <a class="nav-btn" href="perfil.php">PERFIL</a>
            <a class="nav-btn" href="logout.php" style="margin-left: auto;">CERRAR SESIÓN (<?php echo htmlspecialchars($usuario_nombre); ?>)</a>
        </nav>

        <!-- Sección de Dibujo Montado -->
        <section class="page-section assembly-section" aria-labelledby="montaje-title">
            <h2 id="montaje-title">🖼️ Dibujo Completo: El Misterio Final</h2>
            <p class="lead">Cada fragmento que sellas revela una parte del dibujo oculto.</p>
            
            <div class="assembly-container">
                <?php $collected_count = 0; ?>
                <?php foreach ($lista_fragmentos as $fragmento): ?>
                    <?php if ($fragmento['obtenido']): ?>
                        <?php 
                            $collected_count++;
                            $ruta_imagen = htmlspecialchars($fragmento['ruta_archivo_png']);
                        ?>
                        <img 
                            src="<?php echo $ruta_imagen; ?>" 
                            alt="Fragmento <?php echo htmlspecialchars($fragmento['nombre']); ?>" 
                            class="assembly-fragment"
                            title="Fragmento: <?php echo htmlspecialchars($fragmento['nombre']); ?>"
                        >
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($collected_count === 0): ?>
                    <div class="assembly-placeholder">
                        Aún no has sellado ningún fragmento. ¡Empieza tu búsqueda!
                    </div>
                <?php endif; ?>

                <?php if ($porcentaje_progreso === 100): ?>
                    <div class="completion-overlay">
                        <h2>¡Colección Completa!</h2>
                        <p>Has revelado el dibujo final.</p>
                    </div>
                <?php endif; ?>
            </div>
            
        </section>
        
        <hr class="section-divider">

        <!-- Sección de Progreso y Listado -->
        <section class="page-section" aria-labelledby="progreso-title">
            <h2 id="progreso-title">✨ Tu Progreso de Colección</h2>

            <p>Has sellado **<?php echo $fragmentos_obtenidos; ?>** de **<?php echo $total_fragmentos; ?>** fragmentos.</p>

            <div class="progress-container">
                <div class="progress-bar" style="width: <?php echo $porcentaje_progreso; ?>%;">
                    <?php echo $porcentaje_progreso; ?>%
                </div>
            </div>

            <hr class="section-divider">

            <h3>Detalle de Fragmentos</h3>

            <div class="fragment-grid">
                <?php foreach ($lista_fragmentos as $fragmento): ?>
                    <?php
                    // Determinar la clase CSS
                    $clase = $fragmento['obtenido'] ? 'obtenido' : 'pendiente';
                    $nombre_display = $fragmento['obtenido'] ? htmlspecialchars($fragmento['nombre']) : 'Fragmento #' . $fragmento['id_fragmento'];
                    
                    // Mostrar descripción solo si se obtuvo y existe en el array (ya que f.descripcion puede ser NULL)
                    $descripcion_display = $fragmento['obtenido'] && !empty($fragmento['descripcion']) ? htmlspecialchars($fragmento['descripcion']) : 'Contenido oculto. ¡Séllelo para revelarlo!';
                    
                    // Usar fecha_sellado
                    $fecha_formateada = $fragmento['obtenido'] && !empty($fragmento['fecha_sellado']) ? (new DateTime($fragmento['fecha_sellado']))->format('d/m/Y H:i:s') : 'Pendiente';
                    
                    // Determinar la imagen a mostrar
                    $ruta_imagen = $fragmento['obtenido']
                        ? htmlspecialchars($fragmento['ruta_archivo_png'])
                        : 'https://placehold.co/200x150/808080/FFFFFF?text=Fragmento+%23' . $fragmento['id_fragmento'];
                    ?>

                    <div class="fragment-card <?php echo $clase; ?>">
                        <img src="<?php echo $ruta_imagen; ?>"
                            alt="Fragmento: <?php echo $nombre_display; ?>" class="fragment-image">

                        <h4><?php echo $nombre_display; ?></h4>
                        
                        <div class="fragment-details">
                            <p><strong>ID:</strong> <?php echo $fragmento['id_fragmento']; ?></p>
                            
                            <!-- Esta descripción se desenfocará si no está obtenida -->
                            <p class="blurred-description">
                                <strong>Descripción:</strong> <?php echo $descripcion_display; ?>
                            </p>
                            
                            <?php if ($fragmento['obtenido']): ?>
                                <p class="adquisicion-date">
                                    Sellado el: <?php echo $fecha_formateada; ?>
                                </p>
                            <?php else: ?>
                                <p class="adquisicion-date" style="color: var(--danger);">
                                    ❌ Pendiente de sellar
                                </p>
                            <?php endif; ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        </section>
    </main>
</body>

</html>