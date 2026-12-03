<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$salsa = $_POST['salsa'] ?? '';
$marcados = $_POST['favoritos'] ?? [];
if (!is_string($salsa) || !in_array($salsa, $salsas, true) || !is_array($marcados)) {
    exit('Preferencias no válidas.');
}
$repo = new KebabRepositorio(conectar());
$idsValidos = array_map(fn(array $p): int => (int)$p['id'], $repo->listarProductos());
$favoritos = [];
foreach ($marcados as $valor) {
    if (!is_string($valor) || !ctype_digit($valor) ||
        !in_array((int)$valor, $idsValidos, true)) {
        exit('Preferencias no válidas.');
    }
    $id = (int)$valor;
    if (!in_array($id, $favoritos, true)) {
        $favoritos[] = $id;
    }
}

$opciones = [
    'expires' => time() + 7 * 24 * 60 * 60,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
];
setcookie('kebab_salsa', $salsa, $opciones);
setcookie('kebab_favoritos', json_encode($favoritos), $opciones);
header('Location: panel.php');
exit;
