<?php
require_once("conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['loggedin'] !== true) {
    header("Location: log_in.php");
    exit;
}

$usuario_nombre = $_SESSION['user_name'];

function obtenerPuntosNFC($conexion)
{
    $query = "
        SELECT 
            p.nombre_punto, 
            p.latitud, 
            p.longitud, 
            f.nombre AS fragmento_nombre
        FROM puntos_nfc p
        JOIN fragmentos f ON p.fragmento_id = f.id_fragmento
        WHERE p.latitud IS NOT NULL AND p.longitud IS NOT NULL
        ORDER BY f.orden ASC
    ";

    $resultado = mysqli_query($conexion, $query);

    $puntos = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $puntos[] = $fila;
        }
    }
    return $puntos;
}

$conexion = conectarDB();
$datos_mapa = obtenerPuntosNFC($conexion);
mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>MAPA de Puntos NFC</title>
    <link rel="stylesheet" href="css.css">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="..." crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="..." crossorigin=""></script>
</head>

<body>
    <main>
        <nav class="nav-bar" role="navigation" aria-label="Navegación principal">
            <a class="nav-btn active" href="mapa.php">MAPA</a>
            <a class="nav-btn" href="galeria.php">GALERIA</a>
            <a class="nav-btn" href="perfil.php">PERFIL</a>
            <a class="nav-btn" href="log_in.php" style="margin-left: auto;">CERRAR SESIÓN
                (<?php echo htmlspecialchars($usuario_nombre); ?>)</a>
        </nav>

        <section class="page-section" aria-labelledby="mapa-title">
            <h2 id="mapa-title">🗺️ Mapa de Puntos NFC</h2>
            <p>Localiza los puntos de sellado para completar tu colección.</p>
        </section>

        <div id="mapa"></div>

    </main>
    <script>
        const puntosNFC = <?php echo json_encode($datos_mapa); ?>;
    </script>

    <script src="mapa.js"></script>

</body>

</html>
</body>

</html>