# Ejercicio 01 · Ranking Arcade

**Tiempo orientativo: 95–120 minutos.**

Quiero gestionar un ranking de puntuaciones de tres videojuegos. El panel es privado: para consultar o registrar una partida tengo que identificarme. Las puntuaciones se guardan en MySQL y el juego por el que filtro se recuerda mediante una cookie.

## 1. Datos de partida y archivos

- **Base de datos:** `ud2_arcade` (la crea `schema.sql`). **Tabla:** `partida`.
- **Columnas:** `id` (autonumérico), `alias_jugador`, `juego` y `puntos`. Hay **6 partidas iniciales**.
- **Juegos admitidos, exactamente con estos valores:** `Nebula Run`, `Kart Turbo` y `Dungeon Bits`.
- **Archivos que completo:** `login.php`, `logout.php`, `index.php` y `PartidaRepositorio.php`. Los formularios HTML de `index.php` ya están escritos.
- **Clave de la sesión:** `$_SESSION['acceso_arcade']`, un array con `correo` y `nombre`.
- **Cookie de preferencia:** `arcade_juego`; se utiliza solo para filtrar el ranking.

## 2. Acceso y salida

1. Completo los `TODO` de `login.php` con el comportamiento indicado en las normas comunes. Tras un acceso correcto guardo `$_SESSION['acceso_arcade'] = ['correo' => ..., 'nombre' => ...]` y envío a `index.php`.
2. En `index.php` mantengo la comprobación de acceso que ya está escrita. El saludo muestra el nombre de la sesión. Sin sesión, no se puede ver el ranking ni enviar formularios.
3. Completo los `TODO` de `logout.php`: solo admite `POST`, destruye la sesión, elimina su cookie identificadora y vuelve a `login.php`. La preferencia `arcade_juego` debe conservarse.

## 3. Ranking y consultas de PDO

1. En `PartidaRepositorio::listar(?string $juego): array`, devuelvo **como máximo 10 filas** con los campos `id`, `alias_jugador`, `juego`, `puntos`.
2. Ordeno siempre por `puntos` **de mayor a menor**. Si dos puntuaciones empatan, primero aparece la partida con `id` mayor.
3. Si `$juego === null`, consulto todas las partidas. Si llega uno de los tres juegos admitidos, consulto **solo ese juego**, usando un marcador de PDO. El límite de 10 se aplica **después de filtrar**.
4. En `PartidaRepositorio::guardar(string $alias, string $juego, int $puntos): void`, inserto una fila con una consulta preparada que utiliza los marcadores **`:alias`, `:juego` y `:puntos`**. El `id` lo genera MySQL. El alias escrito en el formulario es independiente del nombre de la cuenta con la que he iniciado sesión.

## 4. Formularios que proceso en `index.php`

| `accion` recibida | Campos POST | Qué hago |
|---|---|---|
| `guardar` | `alias`, `juego`, `puntos` | Valido, inserto la partida y redirijo a `index.php`. |
| `preferencia` | `filtro` | Guardo el juego en la cookie, o la borro si elijo `todos`, y redirijo. |

**Validaciones de `guardar`:** `alias` es un texto de **2 a 24** de longitud tras `trim()`; `juego` coincide exactamente con uno de los tres juegos; `puntos` es un **entero entre 0 y 99999**, incluidos los extremos. No acepto valores como `12.5` ni `1 OR 1=1`. Si falla cualquier campo, muestro **«Comprueba los datos de la partida.»**, sin insertar ni redirigir.

**Validaciones de `preferencia`:** solo admito `todos` o un juego del listado. Si el valor no está permitido, muestro **«El juego elegido no es válido.»** y no modifico la cookie.

**Cookie:** si elijo un juego válido, creo `arcade_juego` con ese valor durante **7 días**. Si elijo `todos`, la elimino. Al abrir el panel consulto `$_COOKIE['arcade_juego']`; si falta o es incorrecta, selecciono `todos` y muestro el ranking general. Después de elegir un filtro, el desplegable debe reflejar el valor guardado.

Si recibo una `accion` no prevista, muestro **«Operación desconocida.»**. Los textos del ranking deben escaparse al mostrarse.

## 5. Comprobaciones finales

1. Accedo a `index.php` sin iniciar sesión → voy a `login.php`. Introduzco una contraseña incorrecta → veo «Datos de acceso incorrectos.».
2. Entro con la cuenta de pruebas → aparece el saludo y el ranking. Con los datos iniciales, **Ruta7 (9900)** debe estar antes que **PixelAna (9200)**.
3. Registro `alias=Aria`, `juego=Nebula Run`, `puntos=10000` → aparece arriba del ranking general. Si envío `puntos=-1`, `puntos=100000` o un juego desconocido, no se inserta nada.
4. Selecciono `Nebula Run` y guardo la preferencia → solo aparecen partidas de ese juego, incluso al recargar. Selecciono `Todos` → vuelven a aparecer las partidas de los tres juegos.
5. Cierro sesión → ya no puedo acceder al panel, pero al volver a iniciar sesión se conserva la preferencia que estuviera guardada.
