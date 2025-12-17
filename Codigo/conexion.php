<?php
// Asegura que la sesión se inicie una sola vez al cargar este archivo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Función para establecer la conexión a la base de datos.
 * @return mysqli La conexión a la base de datos.
 */
function conectarDB() {
    // Configuración de la base de datos (ajusta si es necesario)
    $host = "localhost";
    $usuario = "root"; // Asumo root para XAMPP
    $password = "";    // Contraseña vacía para XAMPP
    $nombre_db = "proyecto"; // Usando el nombre de BD de tu esquema SQL

    // Establecer la conexión
    $conexion = mysqli_connect($host, $usuario, $password, $nombre_db);

    // Verificar la conexión
    if (!$conexion) {
        // En un entorno de producción, solo mostrarías un mensaje genérico.
        die("Error de conexión a la base de datos: " . mysqli_connect_error());
    }

    // Configurar el conjunto de caracteres a UTF8
    mysqli_set_charset($conexion, "utf8mb4");

    return $conexion;
}
?>