<?php
session_start();

// Usa require_once en lugar de include para la conexión y para asegurar
// que el archivo es crítico y se incluye solo una vez.
require_once("conexion.php");

// Variable para almacenar el mensaje de error.
$error_message = "";

if (isset($_POST['submit'])) {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email_ingresado = trim($_POST['email']);
        $password_ingresada = $_POST['password'];

        $conexion = conectarDB();

        $query = "SELECT id, nombre, contraseña FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($conexion, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email_ingresado);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $user_id, $user_name, $hashed_password);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if ($hashed_password) {
                // 2. Usar password_verify (¡Ya lo haces, excelente!)
                if (password_verify($password_ingresada, $hashed_password)) {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $user_name;
                    header("Location: perfil.php");
                    exit;

                } else {
                    $error_message = "Email o Contraseña incorrectos.";
                }
            } else {
                // No se encontró un usuario con ese email
                $error_message = "Email o Contraseña incorrectos.";
            }
        } else {
            $error_message = "Error interno del sistema al preparar la consulta.";
        }
    } else {
        $error_message = "Por favor, ingrese email y contraseña.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Proyecto NFC</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <main class="signup-container" aria-labelledby="login-title">
        <section class="signup-card" aria-label="Formulario de inicio de sesión">
            <h1 id="login-title">Iniciar sesión</h1>
            <p class="lead">Accede a tu cuenta del proyecto NFC</p>

            <form id="loginForm" method="POST" novalidate>
                <div class="field">
                    <label for="loginEmail">Correo electrónico</label>
                    <input id="loginEmail" name="email" type="email" autocomplete="email" placeholder="Email"
                        value="<?php echo htmlspecialchars($email_ingresado ?? ''); ?>">
                </div>

                <div class="field">
                    <label for="loginPassword">Contraseña</label>
                    <input id="loginPassword" name="password" type="password" autocomplete="current-password"
                        placeholder="Tu contraseña">
                </div>

                <div class="row" style="align-items:center;">
                    <label class="small" style="display:flex;align-items:center;gap:8px"><input id="remember"
                            type="checkbox"> Recuérdame</label>
                </div>

                <div id="loginError" class="error" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>

                <div class="actions">
                    <button type="submit" id="loginSubmit" name="submit">Entrar</button>
                </div>
            </form>

            <div class="switch">¿No tienes cuenta? <a href="./singup.php">Crear cuenta</a></div>
        </section>
    </main>

    <script src="login.js"></script>
</body>

</html>