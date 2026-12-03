<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// Iniciar la sesión y dejar $_SESSION vacío.
// Eliminar la cookie de identificación PHP con los mismos parámetros
// de ruta/dominio usados por la sesión y caducidad en el pasado.
// Ejecutar session_destroy().
// Eliminar TAMBIÉN kebab_salsa y kebab_favoritos con path=/,
// caducidad pasada y los mismos parámetros usados al crearlas.
// Redirigir a login.php y terminar.
// SESSION_START: NECESARIO PARA PODER VACIAR Y DESTRUIR LA SESIÓN ACTUAL.
session_start();
// VACÍA TODOS LOS DATOS DE LA SESIÓN.
$_SESSION = [];
// BORRA LA COOKIE PHPSESSID DEL NAVEGADOR: MISMOS PARÁMETROS QUE LA SESIÓN (session_get_cookie_params) Y CADUCIDAD EN EL PASADO.
$p = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $p['path'],
    'domain'   => $p['domain'],
    'secure'   => $p['secure'],
    'httponly' => $p['httponly']
]);
// DESTRUYE LA SESIÓN EN EL SERVIDOR.
session_destroy();

// BORRA LAS DOS COOKIES DE PREFERENCIAS: MISMOS PARÁMETROS CON LOS QUE SE CREARON (path=/, httponly, samesite=Lax) Y CADUCIDAD EN EL PASADO.
$borrar = ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
setcookie('kebab_salsa', '', $borrar);
setcookie('kebab_favoritos', '', $borrar);

// VUELVE AL LOGIN.
header('Location: login.php');
exit;
