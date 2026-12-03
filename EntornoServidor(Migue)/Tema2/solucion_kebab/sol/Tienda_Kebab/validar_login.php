<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
session_start();
require_once __DIR__ . '/usuarios.php';

$correo = $_POST['correo'] ?? '';
$clave = $_POST['clave'] ?? '';
if (!is_string($correo) || !is_string($clave)) {
    exit('Datos de acceso incorrectos. <a href="login.php">Volver al acceso</a>');
}
$correo = strtolower(trim($correo));
$cuenta = $usuarios[$correo] ?? null;

if ($cuenta === null || !password_verify($clave, $cuenta['password_hash'])) {
    exit('Datos de acceso incorrectos. <a href="login.php">Volver al acceso</a>');
}

session_regenerate_id(true);
$_SESSION['kebab_usuario'] = [
    'correo' => $correo,
    'nombre' => $cuenta['nombre']
];
header('Location: panel.php');
exit;
