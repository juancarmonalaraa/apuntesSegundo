<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$pedidos = $repo->listarPedidos();

$preferenciaSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur';
if (!is_string($preferenciaSalsa) || !in_array($preferenciaSalsa, $salsas, true)) {
    $preferenciaSalsa = 'Yogur';
}
$cookieJson = $_COOKIE['kebab_favoritos'] ?? '[]';
$favoritos = is_string($cookieJson) ? json_decode($cookieJson, true) : [];
if (!is_array($favoritos) || !array_is_list($favoritos)) {
    $favoritos = [];
}
$idsValidos = array_map(fn(array $p): int => (int) $p['id'], $productos);
foreach ($favoritos as $favorito) {
    if (!is_int($favorito) || !in_array($favorito, $idsValidos, true)) {
        $favoritos = [];
        break;
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Panel - Tienda de kebabs</title>
</head>

<body>
    <h1>Tienda de kebabs</h1>
    <p>Hola, <?= e((string) $_SESSION['kebab_usuario']['nombre']) ?>.</p>
    <p>Salsa habitual: <?= e($preferenciaSalsa) ?>.</p>
    <p><a href="nuevo_pedido.php">Nuevo pedido</a> | <a href="preferencias.php">Mis preferencias</a></p>
    <h2>Carta</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Favorito</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= (int) $producto['id'] ?></td>
                    <td><?= e((string) $producto['nombre']) ?></td>
                    <td><?= e((string) $producto['categoria']) ?></td>
                    <td><?= number_format((float) $producto['precio'], 2, ',', '.') ?> €</td>
                    <td><?= in_array((int) $producto['id'], $favoritos, true) ? 'Sí' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h2>Pedidos registrados</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Salsa</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?= (int) $pedido['id'] ?></td>
                    <td><?= e((string) $pedido['cliente']) ?></td>
                    <td><?= e((string) $pedido['producto']) ?></td>
                    <td><?= (int) $pedido['cantidad'] ?></td>
                    <td><?= e((string) $pedido['salsa']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
</body>

</html>
<!-- 
A) Guardar un pedido
Recorrido completo
panel.php: pulsas el enlace «Nuevo pedido». Es un simple <a href="nuevo_pedido.php">, sin datos.
nuevo_pedido.php (se muestra el formulario):
Comprueba que hay sesión (protegerPagina()).
Pide los productos a la base de datos (listarProductos(), la SQL 1) para rellenar el <select>.
Lee la cookie kebab_salsa para dejar marcada tu salsa habitual.
Pinta el formulario, con method="post" y action="guardar_pedido.php".
Tú rellenas y pulsas el botón. El navegador envía los 4 campos (cliente, producto_id, cantidad, salsa) por POST a guardar_pedido.php.
guardar_pedido.php (aquí se guarda):
Comprueba la sesión y que sea POST.
Lee los 4 campos de $_POST.
Los valida.
Comprueba que el producto existe (buscarProducto(), la SQL 2).
Guarda con guardarPedido() (la SQL 3, el INSERT).
Redirige a panel.php.
panel.php otra vez: llama a listarPedidos() (la SQL 4, con el INNER JOIN) y el pedido nuevo aparece arriba de la tabla.
Qué es lo esencial y qué es control de errores
php
// ESTO ES LO QUE REALMENTE GUARDA EL PEDIDO (3 LÍNEAS):
$repo = new KebabRepositorio(conectar());
$repo->guardarPedido($cliente, (int) $productoId, (int) $cantidad, $salsa);
header('Location: panel.php'); exit;

Todo lo demás (los is_string, ctype_digit, preg_match, in_array, buscarProducto...) es validación. Es necesaria por esto: el formulario HTML tiene min="1" max="5", pero eso lo puede saltar cualquiera (editando la página o enviando la petición a mano). El servidor es el único que no se puede saltar, así que no se fía de nada de lo que llega.

Por eso cada campo tiene su comprobación:

Campo	Qué compruebo	Por qué
cliente	No vacío, máximo 60 bytes	La columna es VARCHAR(60)
producto_id	Solo cifras, mayor que 0, y existe en la tabla	Si no existe, el INSERT falla por la clave foránea
cantidad	Entero del 1 al 5	Regla del enunciado
salsa	Exactamente una de $salsas	Que nadie invente salsas

Lo que no hace falta aquí es escapar con e(). Eso se hace al mostrar el dato (en el panel), no al guardarlo. Y el INSERT usa ? en lugar de meter las variables en el SQL, y eso es lo que evita la inyección SQL.

B) Marcar un favorito

La diferencia más importante con el pedido: los favoritos NO van a la base de datos, van a una cookie. No hay INSERT; lo que se "guarda" es el setcookie.

Recorrido completo
panel.php: pulsas el enlace «Mis preferencias» (<a href="preferencias.php">).
preferencias.php (se muestra el formulario):
Pide los productos a la base de datos (listarProductos()).
Lee las cookies (kebab_salsa y kebab_favoritos) y deja $favoritos como un array de ids, por ejemplo [1, 3].
Pinta una casilla por producto con name="favoritos[]" y value=<id>. Si el id está en $favoritos, le añade checked, y así ves marcados los que ya elegiste.
Tú marcas casillas y pulsas guardar. El navegador envía por POST la salsa y la lista de ids marcados.
guardar_preferencias.php (el que me has pegado):
Comprueba sesión y POST.
Lee salsa y favoritos[] (si no marcas ninguna, no llega, así que ?? []).
Valida la salsa y cada id contra la base de datos.
Construye el array limpio $favoritos (enteros, sin duplicados).
Crea las dos cookies con setcookie.
Redirige a panel.php.
panel.php: lee la cookie, la convierte de texto a array con json_decode, y en la tabla de la carta pone «Sí» o «No» según si el id está en $favoritos.
Qué es lo esencial en tu archivo
php
// LO ESENCIAL: CREAR LAS 2 COOKIES Y REDIRIGIR (4 LÍNEAS)
setcookie('kebab_salsa', $salsa, $opciones);
setcookie('kebab_favoritos', json_encode($favoritos), $opciones);
header('Location: panel.php');
exit;

Y el resto de tu archivo se reparte así:

Lineas 1 a 9: protección (sesión, solo POST) y carga de archivos.
Líneas 11 a 15: lectura y validación de la salsa.
Líneas 16 a 28: validación de los favoritos y construcción del array.
$opciones: configuración de la cookie (7 días, ruta, seguridad).
Comparación rápida
	Pedido	Favorito

Formulario en	nuevo_pedido.php	preferencias.php
Lo procesa	guardar_pedido.php	guardar_preferencias.php
¿Dónde se guarda?	Base de datos (INSERT)	Cookie (setcookie)
¿Cuánto dura?	Para siempre	7 días, y se borra al cerrar sesión
¿Cómo se ve después?	listarPedidos() en el panel	json_decode de la cookie en el panel

Para el examen, quédate con la idea de que todo ejercicio de este tipo tiene 3 fases: pintar el formulario → validar lo que llega → guardar (BD o cookie) y redirigir. Si controlas esa estructura, cualquier variante que te pongan es la misma plantilla con otros nombres. -->






<!-- PARA BORRAR UN PEDIDO
// BORRARPEDIDO: ELIMINA DE LA TABLA pedido LA FILA CUYO id COINCIDE CON EL RECIBIDO. USA UNA CONSULTA PREPARADA (:id) PARA EVITAR INYECCIÓN SQL.
public function borrarPedido(int $id): void
{
    $stmt = $this->pdo->prepare('DELETE FROM pedido WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

El WHERE id = :id es obligatorio. Si lo olvidas, DELETE FROM pedido borra todos los pedidos de la tabla.

Paso 2: El botón en panel.php------------------------------------------------------------------------------------------------

Añade una columna a la cabecera de la tabla de pedidos:

php
<th>Acción</th>

Y una celda más dentro del foreach de los pedidos:

php
 CADA FILA TIENE SU PROPIO FORMULARIO POST. EL CAMPO OCULTO "id" LLEVA EL id DEL PEDIDO QUE SE QUIERE BORRAR. -->
<td>
    <form action="eliminar_pedido.php" method="post">
        <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
        <button type="submit">Eliminar</button>
    </form>
</td>

Es el mismo mecanismo que accion=guardar del ejercicio del arcade: un <input type="hidden"> sirve para mandar datos que el usuario no escribe, como el id.

Paso 3: eliminar_pedido.php (archivo nuevo)------------------------------------------------------------------------------------------------
php
<?php
declare(strict_types=1);

// COMPRUEBA QUE HAY SESIÓN INICIADA. SI NO, REDIRIGE AL LOGIN.
require_once __DIR__ . '/funciones.php';
protegerPagina();

// SOLO SE ACEPTA POR POST. UN BORRADO NUNCA DEBE HACERSE POR GET (ENLACE) PORQUE CUALQUIER ENLACE O PRECARGA DEL NAVEGADOR LO EJECUTARÍA.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';

// LEE EL id ENVIADO POR EL FORMULARIO.
$id = $_POST['id'] ?? '';

// VALIDA: TEXTO, SOLO CIFRAS Y MAYOR QUE 0.
if (!is_string($id) || !ctype_digit($id) || (int) $id <= 0) {
    exit('Datos no válidos.');
}

// CREA EL REPOSITORIO Y BORRA EL PEDIDO.
$repo = new KebabRepositorio(conectar());
$repo->borrarPedido((int) $id);

// REDIRIGE AL PANEL (PATRÓN POST-REDIRECT-GET: AL RECARGAR NO SE REPITE EL BORRADO).
header('Location: panel.php');
exit; -->-->