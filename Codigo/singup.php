<?php

include("conexion.php");

if (isset($_POST['submit'])) {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $fecha_creacion = date('Y-m-d H:i:s');

        $conexion = conectarDB();

        $query = "INSERT INTO usuarios (nombre, email, contraseña, fecha_de_registro) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password_hash, $fecha_creacion);
            $result = mysqli_stmt_execute($stmt);
            if ($result) {
                echo "¡Registro completado exitosamente!";
                header("Location: log_in.php");
            } else {
                echo "Error al registrar el usuario: " . mysqli_error($conexion);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Error al preparar la consulta: " . mysqli_error($conexion);
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto NFC</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <main class="signup-container" aria-labelledby="signup-title">
        <section class="signup-card" aria-label="Formulario de registro">
            <h1 id="signup-title">Crear cuenta</h1>
            <p class="lead">Regístrate para acceder al proyecto NFC</p>
            <form method="POST">
                <div class="field">
                    <label for="fullName">Nombre completo</label>
                    <input name="name" type="text">
                </div>
                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input name="email" type="email">
                </div>
                <div class="field">
                    <label for="password">Contraseña</label>
                    <input name="password" type="password">
                </div>
                <div id="error" class="error" role="alert"></div>
                <div class="actions">
                    <button type="submit" name="submit">Crear cuenta</button>
                </div>
            </form>
            <div class="switch">¿Ya tienes cuenta? <a href="./log_in.php">Inicia sesión</a></div>
        </section>

    </main>
</body>

</html>