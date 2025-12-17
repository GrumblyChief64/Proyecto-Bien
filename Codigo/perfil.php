<?php
// Asegurar que la conexión y sesión estén disponibles
require_once("conexion.php");

// --- 1. PROTECCIÓN DE SESIÓN ---
if (!isset($_SESSION['user_id']) || $_SESSION['loggedin'] !== true) {
    header("Location: log_in.php");
    exit;
}
$usuario_id = $_SESSION['user_id'];
$usuario_nombre = $_SESSION['user_name'];

// Variables para mensajes del sistema
$mensaje_cambio_clave = "";
$tipo_mensaje = ""; // 'success' o 'error'

// --- 2. CONEXIÓN ÚNICA A LA BASE DE DATOS ---
$conexion = conectarDB(); // <-- Se conecta aquí, garantizando disponibilidad.

// --- 2. LÓGICA PARA CAMBIAR CONTRASEÑA ---
if (isset($_POST['change_password'])) {

    $clave_actual = trim($_POST['clave_actual']);
    $clave_nueva = trim($_POST['clave_nueva']);
    $clave_confirmar = trim($_POST['clave_confirmar']);

    if (empty($clave_actual) || empty($clave_nueva) || empty($clave_confirmar)) {
        $mensaje_cambio_clave = "Todos los campos de contraseña son obligatorios.";
        $tipo_mensaje = "error";
    } elseif ($clave_nueva !== $clave_confirmar) {
        $mensaje_cambio_clave = "La nueva contraseña y la confirmación no coinciden.";
        $tipo_mensaje = "error";
    } elseif (strlen($clave_nueva) < 6) {
        $mensaje_cambio_clave = "La nueva contraseña debe tener al menos 6 caracteres.";
        $tipo_mensaje = "error";
    } else {
        $conexion = conectarDB();

        // 2a. OBTENER LA CONTRASEÑA HASH ACTUAL para verificación
        $query_check = "SELECT contraseña FROM usuarios WHERE id = ?";
        $stmt_check = mysqli_prepare($conexion, $query_check);
        mysqli_stmt_bind_param($stmt_check, "i", $usuario_id);
        mysqli_stmt_execute($stmt_check);
        $resultado_check = mysqli_stmt_get_result($stmt_check);
        $usuario_db = mysqli_fetch_assoc($resultado_check);
        mysqli_stmt_close($stmt_check);

        if ($usuario_db && password_verify($clave_actual, $usuario_db['contraseña'])) {

            // 2b. VERIFICACIÓN EXITOSA: HASH DE LA NUEVA CONTRASEÑA
            $nueva_clave_hash = password_hash($clave_nueva, PASSWORD_DEFAULT);

            // 2c. ACTUALIZAR LA BASE DE DATOS
            $query_update = "UPDATE usuarios SET contraseña = ? WHERE id = ?";
            $stmt_update = mysqli_prepare($conexion, $query_update);
            mysqli_stmt_bind_param($stmt_update, "si", $nueva_clave_hash, $usuario_id);

            if (mysqli_stmt_execute($stmt_update)) {
                $mensaje_cambio_clave = "¡Contraseña actualizada exitosamente!";
                $tipo_mensaje = "success";
            } else {
                $mensaje_cambio_clave = "Error al actualizar la contraseña: " . mysqli_error($conexion);
                $tipo_mensaje = "error";
            }
            mysqli_stmt_close($stmt_update);

        } else {
            $mensaje_cambio_clave = "La contraseña actual es incorrecta.";
            $tipo_mensaje = "error";
        }

    }
}

$query = "SELECT nombre, email, fecha_de_registro FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($conexion, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $datos_usuario = [];
    $tiempo_registrado = 'N/A';

    if ($datos_usuario = mysqli_fetch_assoc($resultado)) {
        // Calcular el tiempo que lleva registrado
        $fecha_registro_dt = new DateTime($datos_usuario['fecha_de_registro']);
        $hoy = new DateTime();
        $intervalo = $fecha_registro_dt->diff($hoy);

        if ($intervalo->y > 0) {
            $tiempo_registrado = $intervalo->format('%y años y %m meses');
        } elseif ($intervalo->m > 0) {
            $tiempo_registrado = $intervalo->format('%m meses y %d días');
        } else {
            $tiempo_registrado = $intervalo->format('%d días');
        }

    } else {
        header("Location: logout.php");
        exit;
    }
    mysqli_stmt_close($stmt);
} else {
    $datos_usuario = ['nombre' => $usuario_nombre, 'email' => 'Error DB', 'fecha_de_registro' => date('Y-m-d')];
    $tiempo_registrado = 'Error de sistema';
}

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Perfil de Usuario - Proyecto NFC</title>
    <link rel="stylesheet" href="css.css">

    <style>
        .profile-info {
            margin-top: 30px;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 12px;
            max-width: 900px;
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .profile-info div {
            margin-bottom: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            font-size: 1.1em;
        }

        .profile-actions {
            margin-top: 40px;
            text-align: center;
        }

        .change-password-form {
            max-width: 450px;
            margin: 30px auto 0;
            padding: 20px;
            border: 1px solid #e6e9ef;
            border-radius: 8px;
            background: #fdfdfd;
        }

        .message-box {
            padding: 15px;
            margin: 15px auto;
            border-radius: 8px;
            font-weight: 600;
            max-width: 900px;
            text-align: center;
        }

        .message-box.success {
            background-color: #e6ffe6;
            color: #1e8449;
            border: 1px solid #4CAF50;
        }

        .message-box.error {
            background-color: #ffe6e6;
            color: #a72323;
            border: 1px solid #dc2626;
        }
    </style>
</head>

<body>
    <main>
        <nav class="nav-bar" role="navigation" aria-label="Navegación principal">
            <a class="nav-btn" href="mapa.php">MAPA</a>
            <a class="nav-btn" href="galeria.php">GALERIA</a>
            <a class="nav-btn active" href="perfil.php">PERFIL</a>
            <a class="nav-btn" href="log_in.php" style="margin-left: auto;">CERRAR SESIÓN
                (<?php echo htmlspecialchars($usuario_nombre); ?>)</a>
        </nav>

        <!-- Mensaje de estado (éxito/error) -->
        <?php if ($mensaje_cambio_clave): ?>
            <div class="message-box <?php echo $tipo_mensaje; ?>">
                <?php echo htmlspecialchars($mensaje_cambio_clave); ?>
            </div>
        <?php endif; ?>

        <!-- NOTA: Usamos profile-page-section para que sea más grande -->
        <section class="profile-page-section" aria-labelledby="perfil-title">
            <h2 id="perfil-title">👤 Perfil</h2>
            <p> Esta es tu página de perfil donde puedes ver y gestionar tu información personal.</p>

            <div class="profile-info">
                <h3>Detalles de la Cuenta</h3>

                <div>
                    <strong>Nombre:</strong>
                    <span><?php echo htmlspecialchars($datos_usuario['nombre']); ?></span>
                </div>

                <div>
                    <strong>Email:</strong>
                    <span><?php echo htmlspecialchars($datos_usuario['email']); ?></span>
                </div>

                <div>
                    <strong>Miembro desde:</strong>
                    <span><?php echo (new DateTime($datos_usuario['fecha_de_registro']))->format('d/m/Y'); ?></span>
                </div>

                <div>
                    <strong>Tiempo registrado:</strong>
                    <span><?php echo $tiempo_registrado; ?></span>
                </div>
            </div>

            <div class="profile-actions">
                <h3>Ajustes de Seguridad</h3>

                <form class="change-password-form" method="POST">
                    <div class="field">
                        <label for="clave_actual">Contraseña Actual</label>
                        <input name="clave_actual" id="clave_actual" type="password" required>
                    </div>
                    <div class="field">
                        <label for="clave_nueva">Nueva Contraseña</label>
                        <input name="clave_nueva" id="clave_nueva" type="password" required>
                    </div>
                    <div class="field">
                        <label for="clave_confirmar">Confirmar Nueva Contraseña</label>
                        <input name="clave_confirmar" id="clave_confirmar" type="password" required>
                    </div>

                    <div class="actions">
                        <button type="submit" name="change_password">Actualizar Contraseña</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>

</html>