<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$preferenciaSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur';
if (!is_string($preferenciaSalsa) || !in_array($preferenciaSalsa, $salsas, true)) {
    $preferenciaSalsa = 'Yogur';
}
$cookieJson = $_COOKIE['kebab_favoritos'] ?? '[]';
$favoritos = is_string($cookieJson) ? json_decode($cookieJson, true) : [];
if (!is_array($favoritos) || !array_is_list($favoritos)) {
    $favoritos = [];
}
$idsValidos = array_map(fn(array $p): int => (int)$p['id'], $productos);
foreach ($favoritos as $favorito) {
    if (!is_int($favorito) || !in_array($favorito, $idsValidos, true)) {
        $favoritos = [];
        break;
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Mis preferencias</title></head>
<body>
    <h1>Mis preferencias</h1>
    <form action="guardar_preferencias.php" method="post">
        <p><label>Salsa habitual
            <select name="salsa" required>
                <?php foreach ($salsas as $salsa): ?>
                    <option value="<?= e($salsa) ?>" <?= $preferenciaSalsa === $salsa ? 'selected' : '' ?>><?= e($salsa) ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <fieldset>
            <legend>Productos favoritos</legend>
            <?php foreach ($productos as $producto): ?>
                <p><label><input type="checkbox" name="favoritos[]" value="<?= (int)$producto['id'] ?>" <?= in_array((int)$producto['id'], $favoritos, true) ? 'checked' : '' ?>><?= e((string)$producto['nombre']) ?></label></p>
            <?php endforeach; ?>
        </fieldset>
        <button type="submit">Guardar preferencias</button>
    </form>
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
