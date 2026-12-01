# Ejercicio 02 · Reseñas Gamer

**Tiempo orientativo: 100–120 minutos.**

Quiero publicar reseñas de videojuegos y consultar las que han escrito otros jugadores. El panel requiere inicio de sesión. Los videojuegos y las reseñas están en tablas distintas, por lo que utilizaré `INNER JOIN` para mostrar los datos juntos. La plataforma elegida para consultar las reseñas se guardará en una cookie.

## 1. Datos de partida y archivos

- **Base de datos:** `ud2_resenas`. **Tablas:** `videojuego` (`id`, `titulo`, `plataforma`) y `resena` (`id`, `videojuego_id`, `autor`, `nota`, `comentario`).
- `resena.videojuego_id` es una **clave ajena** que apunta a `videojuego.id`. El SQL incluye **5 videojuegos y 3 reseñas iniciales**.
- **Plataformas admitidas:** `PC`, `Consola` y `Movil` (sin tilde, tal como aparecen en `schema.sql`).
- **Archivos que completo:** `login.php`, `logout.php`, `index.php` y `ResenaRepositorio.php`. Los formularios HTML ya están escritos.
- **Clave de sesión:** `$_SESSION['acceso_resenas']`, con `correo` y `nombre`. **Cookie:** `gamer_plataforma`.

## 2. Acceso y salida

1. Completo la autenticación de `login.php` con `password_verify()`, `session_regenerate_id(true)`, la clave de sesión indicada y la redirección.
2. La página `index.php` solo debe mostrarse cuando existe `$_SESSION['acceso_resenas']`. El saludo utiliza el nombre de sesión.
3. El botón «Cerrar sesión» envía `POST` a `logout.php`: vacío y destruyo la sesión, elimino la cookie identificadora de PHP y vuelvo a `login.php`. La cookie `gamer_plataforma` no se elimina al salir.

## 3. Consultas de `ResenaRepositorio.php`

1. `listarVideojuegos(): array` devuelve `id`, `titulo` y `plataforma` de **todos los videojuegos**, ordenados por título ascendente. Esta lista rellena el desplegable del formulario **aunque haya un filtro de reseñas activo**.
2. `listarResenas(?string $plataforma): array` devuelve las columnas de la reseña (`id`, `autor`, `nota`, `comentario`) junto con `titulo` y `plataforma` del videojuego. Relaciono `resena.videojuego_id = videojuego.id` con **`INNER JOIN`** y ordeno por `resena.id` **descendente** (la más reciente arriba).
3. Si `$plataforma === null`, recupero todas las reseñas. En caso contrario, filtro por la plataforma del videojuego (`videojuego.plataforma`) mediante **un marcador posicional `?`**, al que paso el valor con `execute([$plataforma])`. El filtro afecta al listado de reseñas, **no** al desplegable de videojuegos.
4. `guardar(int $videojuegoId, string $autor, int $nota, string $comentario): bool`: compruebo primero mediante PDO que existe un videojuego con ese `id`. Si no existe, devuelvo `false` y **no inserto**. Si existe, inserto la reseña con `prepare()` y marcadores, y devuelvo `true`. El campo `id` de la reseña lo genera MySQL. El autor lo escribe el usuario en el formulario; no tiene que coincidir con la cuenta de acceso.

## 4. Formularios que proceso en `index.php`

| `accion` recibida | Campos POST | Qué hago |
|---|---|---|
| `guardar` | `videojuego_id`, `autor`, `nota`, `comentario` | Valido, compruebo que existe el videojuego, inserto la reseña y redirijo. |
| `preferencia` | `plataforma` | Actualizo la cookie de plataforma o la elimino al elegir `todas`, y redirijo. |

**Validaciones de `guardar`:** `videojuego_id` es un entero positivo y debe existir en `videojuego`; `autor` tiene **2–24** de longitud tras `trim()`; `nota` es un entero de **1–10**, ambos incluidos; `comentario` tiene **5–180** de longitud tras `trim()`.

- Si falla el formato o un intervalo, muestro **«Comprueba los datos de la reseña.»**, sin insertar ni redirigir.
- Si el identificador es positivo pero **no corresponde a ningún videojuego**, muestro **«El videojuego elegido no existe.»**, sin insertar ni redirigir.
- Si todos los datos son correctos, guardo y redirijo a `index.php`.

**Cookie:** admito `todas` o una plataforma del listado. Si es incorrecta, muestro **«Plataforma no válida.»**, sin cambiar la cookie. Si es válida, guardo `gamer_plataforma` durante **7 días** o la elimino con `todas`. Leo su valor en la petición siguiente; si falta o es incorrecto, muestro **todas** las reseñas y selecciono «Todas».

Si llega una `accion` distinta de las previstas, muestro **«Operación desconocida.»**. Escapo los textos antes de mostrarlos.

## 5. Comprobaciones finales

1. Sin sesión no puedo ver `index.php`. Con contraseña incorrecta no inicio sesión.
2. Al acceder, veo **los 5 videojuegos** en el formulario y **3 reseñas** en la tabla inicial, la más reciente primero.
3. Publico una reseña de `Dragones del Bosque`, autor `Runa88`, nota `10`, comentario `Muy buen combate final` → la veo al principio de la lista, asociada a **PC**.
4. Intento guardar una nota `11`, un comentario `Mal` de menos de 5 caracteres o `videojuego_id=999` → no se inserta nada y aparece el error correspondiente. Para probar el valor 999 puedo alterar el POST; no necesito modificar el desplegable.
5. Filtro por `PC` → solo aparecen reseñas de juegos de PC. El desplegable para escribir nuevas reseñas **sigue mostrando los 5 juegos**. Cierro sesión, vuelvo a entrar y compruebo que sigue seleccionada la plataforma.
