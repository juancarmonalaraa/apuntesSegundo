<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$preferenciaSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur'; //leer cookiepara dejar marcada la salsa habitual
if (!is_string($preferenciaSalsa) || !in_array($preferenciaSalsa, $salsas, true)) {
    $preferenciaSalsa = 'Yogur';
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Nuevo pedido</title></head>
<body>
    <h1>Registrar pedido</h1>
    <form action="guardar_pedido.php" method="post">
        <p><label>Cliente <input type="text" name="cliente" maxlength="60" required></label></p>
        <p><label>Producto
            <select name="producto_id" required>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= (int)$producto['id'] ?>"><?= e((string)$producto['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <p><label>Cantidad <input type="number" name="cantidad" min="1" max="5" required></label></p>
        <p><label>Salsa
            <select name="salsa" required>
                <?php foreach ($salsas as $salsa): ?>
                    <option value="<?= e($salsa) ?>" <?= $preferenciaSalsa === $salsa ? 'selected' : '' ?>><?= e($salsa) ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <button type="submit">Guardar pedido</button>
    </form>
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
