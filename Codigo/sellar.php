<?php
require_once("conexion.php"); 

header('Content-Type: application/json');

$nfc_uid = $_GET['uid'] ?? null; 
$user_id_from_app = $_GET['user_id'] ?? null; 

if (empty($nfc_uid) || empty($user_id_from_app) || !is_numeric($user_id_from_app)) {
    echo json_encode(['success' => false, 'message' => 'Error de parametros. Asegurate de enviar UID y User ID.']);
    exit;
}

$conexion = conectarDB();

$query_fragmento = "
    SELECT 
        p.fragmento_id, 
        f.nombre AS fragmento_nombre 
    FROM puntos_nfc p
    JOIN fragmentos f ON p.fragmento_id = f.id_fragmento
    WHERE p.uid_nfc = ?
";
$stmt_fragmento = mysqli_prepare($conexion, $query_fragmento);
mysqli_stmt_bind_param($stmt_fragmento, "s", $nfc_uid);
mysqli_stmt_execute($stmt_fragmento);
$resultado_fragmento = mysqli_stmt_get_result($stmt_fragmento);

if (!$fila_fragmento = mysqli_fetch_assoc($resultado_fragmento)) {
    echo json_encode(['success' => false, 'message' => 'Error: El codigo NFC no esta registrado como punto de sellado.']);
    mysqli_stmt_close($stmt_fragmento);
    mysqli_close($conexion);
    exit;
}
$fragmento_id = $fila_fragmento['fragmento_id'];
$fragmento_nombre = $fila_fragmento['fragmento_nombre'];
mysqli_stmt_close($stmt_fragmento);

$query_check = "
    SELECT id_registro 
    FROM progreso 
    WHERE usuario_id = ? AND fragmento_id = ?
";
$stmt_check = mysqli_prepare($conexion, $query_check);
mysqli_stmt_bind_param($stmt_check, "ii", $user_id_from_app, $fragmento_id);
mysqli_stmt_execute($stmt_check);
$resultado_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($resultado_check) > 0) {
    echo json_encode([
        'success' => true, 
        'message' => "¡Este fragmento ($fragmento_nombre) ya estaba desbloqueado!", 
        'fragmento' => $fragmento_nombre,
        'already_obtained' => true 
    ]);
    mysqli_stmt_close($stmt_check);
    mysqli_close($conexion);
    exit;
}
mysqli_stmt_close($stmt_check);



$fecha_registro = date('Y-m-d H:i:s');
$query_insert = "
    INSERT INTO progreso (usuario_id, fragmento_id, fecha_sellado) 
    VALUES (?, ?, ?)
";
$stmt_insert = mysqli_prepare($conexion, $query_insert);
mysqli_stmt_bind_param($stmt_insert, "iis", $user_id_from_app, $fragmento_id, $fecha_registro);

if (mysqli_stmt_execute($stmt_insert)) {
    // Éxito en el registro
    echo json_encode([
        'success' => true, 
        'message' => "¡Fragmento **$fragmento_nombre** desbloqueado con exito!", 
        'fragmento' => $fragmento_nombre,
        'newly_obtained' => true
    ]);
} else {
    // Error de la DB al insertar
    echo json_encode(['success' => false, 'message' => 'Error al registrar el progreso en la base de datos.']);
}

mysqli_stmt_close($stmt_insert);
mysqli_close($conexion);
?>