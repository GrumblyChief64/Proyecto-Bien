# Proyecto NFC — README

Este repositorio contiene una demo/plantilla para un proyecto que desbloquea fragmentos de un dibujo cuando se detecta una tarjeta NFC. Está pensado para ejecutarse con XAMPP (Apache + MariaDB) y usar PHP (GD) en el backend y Web NFC en el frontend (navegadores móviles compatibles).

---

## Contenido

- `index.html` — Formulario de registro / creación de cuenta (ya presente).
- `main.html` — Página de inicio de sesión (login) creada en este proyecto.
- `css.css` — Estilos compartidos para las páginas.
- `js.js` — Lógica del formulario de registro.
- `login.js` — Lógica del formulario de login.
- `login.js` y `js.js` son scripts frontend de ejemplo; para la funcionalidad NFC habrá un archivo `app.js` (ver sección 3).
- `ReadMe.md` — Este documento.

---

## 1) Requisitos

- Windows con XAMPP (Apache + MariaDB/PHP).
- Navegador móvil con soporte Web NFC (por ejemplo, Chrome en Android con flags apropiados y `https` o `localhost`/entorno compatible).
- Acceso a la misma red local (si vas a usar el móvil para acceder al servidor del PC).

---

## 2) Preparar XAMPP y la estructura del proyecto

1. Instala XAMPP y arranca Apache y MySQL desde el panel de control.
2. Crea una carpeta para el proyecto en `C:\xampp\htdocs\nfc_project` y copia los archivos del repositorio allí.
3. Asegura una IP estática en la LAN para tu PC si vas a acceder desde el móvil (opcional pero recomendado).

---

## 3) Diseño de la base de datos (MariaDB)

Usa phpMyAdmin (`http://localhost/phpmyadmin`) y crea una base de datos, por ejemplo `db_dibujos_nfc`.

Tablas sugeridas:

- `tarjetas` — identifica tarjetas/usuarios - `uid_nfc` VARCHAR(100) PRIMARY KEY - `nombre_usuario` VARCHAR(150)

- `fragmentos` — lista de fragmentos e imágenes - `id_fragmento` INT AUTO_INCREMENT PRIMARY KEY - `ruta_archivo_png` VARCHAR(255) - `orden` INT -- orden de desbloqueo opcional

- `progreso` — registro de qué tarjeta desbloqueó qué fragmento - `id` INT AUTO_INCREMENT PRIMARY KEY - `tarjeta_uid` VARCHAR(100) -- FK a `tarjetas.uid_nfc` - `fragmento_id` INT -- FK a `fragmentos.id_fragmento` - `fecha_sellado` DATETIME DEFAULT CURRENT_TIMESTAMP

Llaves e índices: añade índices FK si quieres integridad referencial.

---

## 4) Archivos estáticos / assets

Coloca en la carpeta del proyecto (por ejemplo `assets/` o directamente en la raíz del sitio):

- `base_dibujo.png` — la base del dibujo (transparente donde se superpongan fragmentos).
- `fragmento_01.png`, `fragmento_02.png`, ... — fragmentos PNG con transparencia.

---

## 5) Backend (PHP)

A continuación hay una guía mínima de los scripts que necesitas. Adáptalos a tu estructura y seguridad.

- `db_connect.php` (ejemplo básico):

```php
<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'db_dibujos_nfc';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
            http_response_code(500);
            echo json_encode(['error' => 'DB connection failed']);
            exit;
}
?>
```

- `componer_imagen.php` (esqueleto):

```php
<?php
require 'db_connect.php';

function componer_imagen(array $rutas) {
            $base = imagecreatefrompng('assets/base_dibujo.png');
            imagesavealpha($base, true);
            foreach ($rutas as $ruta) {
                        $frag = imagecreatefrompng($ruta);
                        imagesavealpha($frag, true);
                        imagecopy($base, $frag, 0, 0, 0, 0, imagesx($frag), imagesy($frag));
                        imagedestroy($frag);
            }
            header('Content-Type: image/png');
            imagepng($base);
            imagedestroy($base);
}

// Ejemplo de uso: componer_imagen(['assets/fragmento_01.png','assets/fragmento_02.png']);
?>
```

- `sellar.php` (esqueleto mínimo):

```php
<?php
require 'db_connect.php';

$uid = $_POST['uid_nfc'] ?? null;
if (!$uid) {
            echo json_encode(['success' => false, 'message' => 'UID faltante']);
            exit;
}

// 1) Determinar siguiente fragmento disponible para $uid
// 2) Insertar en `progreso`
// 3) Consultar lista completa de fragmentos desbloqueados por $uid
// 4) Llamar a componer_imagen con las rutas y responder JSON

// (Implementa consultas SQL según tu esquema)

?>
```

Notas de seguridad: valida/escapa entradas, usa consultas preparadas (PDO o mysqli->prepare), y restringe acceso según sea necesario.

---

## 6) Frontend y Web NFC (puntos clave)

1. El archivo `app.js` (no incluido por defecto) debe:
   - Pedir permiso y usar la API Web NFC.
   - Leer el UID de la tarjeta.
   - Hacer `fetch` POST a `sellar.php` con `uid_nfc`.
   - Recibir JSON con éxito y URL o image/base64 del dibujo recompuesto.
   - Actualizar el `<img>` en la interfaz con la nueva imagen.

Ejemplo de `fetch` desde el móvil:

```javascript
const url = `http://<IP_ESTATICA_PC>/nfc_project/sellar.php`;
fetch(url, {
  method: "POST",
  body: new URLSearchParams({ uid_nfc: uid_leido }),
})
  .then((r) => r.json())
  .then((data) => {
    if (data.success)
      document.getElementById("progresoImg").src = data.imageUrl;
  });
```

Importante: Web NFC funciona en contextos seguros y navegadores compatibles; para pruebas locales usa `localhost` o configura `https`/red local correctamente.

---

## 7) Pruebas rápidas y credenciales de ejemplo

- Para el login de ejemplo en `main.html`/`login.js` utilicé credenciales simuladas: - Email: `user@example.com` - Contraseña: `password123`

- Para probar la API sin un móvil, puedes simular un POST a `sellar.php` con `curl` o Postman enviando `uid_nfc`.

Ejemplo (PowerShell):

```powershell
Invoke-RestMethod -Uri "http://localhost/nfc_project/sellar.php" -Method Post -Body @{ uid_nfc = 'TEST_UID_123' }
```

---

## 8) Siguientes pasos recomendados

- Implementar `sellar.php` con consultas preparadas y lógica de desbloqueo.
- Implementar `componer_imagen.php` robusto que devuelva la imagen final o una URL cacheada.
- Añadir protección CSRF y validación en el frontend.
- Mejorar UX: reemplazar `alert()` por mensajes integrados y accesibles.
- Añadir logging y pruebas unitarias mínimas para la lógica de backend.

---

Si quieres, puedo:

- Generar los scripts PHP completos (`db_connect.php`, `sellar.php`, `componer_imagen.php`) con ejemplos SQL.
- Crear `app.js` con la plantilla de Web NFC (comentada y lista para probar).
- Añadir un demo `dashboard.html` que muestre la imagen recompuesta y el historial de progresos.

Dime cuál de esas opciones quieres que implemente primero.
