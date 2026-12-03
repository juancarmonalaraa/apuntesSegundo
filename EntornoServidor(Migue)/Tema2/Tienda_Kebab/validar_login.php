<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// Completar el proceso de inicio de sesión:
// 1. Iniciar sesión y cargar usuarios.php.
// 2. Leer correo y clave recibidos por POST; rechazar datos que no sean texto.
// 3. Pasar el correo a minúsculas y quitar espacios exteriores.
// 4. Comprobar usuario y contraseña con password_verify().
// 5. Si falla, mostrar «Datos de acceso incorrectos.» y un enlace a login.php.
//    No se envían errores en la URL.
// 6. Si acierta, regenerar el ID y guardar nombre y correo en
//    $_SESSION['kebab_usuario']; redirigir a panel.php.

session_start();
require_once __DIR__ . '/usuarios.php';

$correo = $_POST['correo'] ?? '';
$clave = $_POST['clave'] ?? '';

$acierto = false;

if (isset($_SESSION['nombre'])) {
    header('Location: zona.php');
    exit;
}

$error = '';
if (is_string($correo) && is_string($clave)) {

    // PASO 3: QUITA ESPACIOS DE LOS EXTREMOS Y PASA A MINÚSCULAS.
    $correo = strtolower(trim($correo));

    // BUSCA AL USUARIO EN EL ARRAY. SI NO EXISTE, $cuenta ES null.
    $cuenta = $usuarios[$correo] ?? null;

    // PASO 4: COMPARA LA CONTRASEÑA ESCRITA CON EL HASH GUARDADO.
    if ($cuenta !== null && password_verify($clave, $cuenta['password_hash'])) {
        $acierto = true;
    }
}

// PASO 5: SI FALLA, MENSAJE + ENLACE AL LOGIN (SIN ERRORES EN LA URL) Y SE PARA EL SCRIPT.
if (!$acierto) {
    echo '<p>Datos de acceso incorrectos.</p>';
    echo '<p><a href="login.php">Volver al acceso</a></p>';
    exit;
}

// PASO 6: CAMBIA EL ID DE SESIÓN (SEGURIDAD).
session_regenerate_id(true);

// PASO 6: GUARDA NOMBRE Y CORREO EN LA CLAVE QUE COMPRUEBA protegerPagina().
$_SESSION['kebab_usuario'] = [
    'nombre' => $cuenta['nombre'],
    'correo' => $correo
];

// PASO 6: REDIRIGE AL PANEL Y TERMINA.
header('Location: panel.php');
exit;
?>
