# Ejercicio 03 · Misiones RPG

**Tiempo orientativo: 100–120 minutos.**

Quiero administrar un tablón de misiones de un juego de rol. Después de iniciar sesión puedo crear misiones, consultar las existentes y marcar como completadas las que siguen pendientes. Guardaré la dificultad elegida para el listado en una cookie y utilizaré PDO para acceder a MySQL.

## 1. Datos de partida y archivos

- **Base de datos:** `ud2_misiones`. **Tabla:** `mision` con `id`, `titulo`, `dificultad`, `recompensa` y `completada`.
- `completada` es un entero: **0 = pendiente**, **1 = completada**. El script de ejemplo incluye **5 misiones**, de las cuales **4 están pendientes**.
- **Dificultades admitidas en la base de datos:** `facil`, `media` y `dificil` (exactamente así, sin tilde).
- **Archivos que completo:** `login.php`, `logout.php`, `index.php` y `MisionRepositorio.php`.
- **Clave de sesión:** `$_SESSION['acceso_rpg']`, con `correo` y `nombre`. **Cookie:** `rpg_dificultad`.

## 2. Acceso y salida

1. Completo `login.php` para comprobar las credenciales de prueba con `password_verify()`. Si son correctas, regenero el ID, guardo correo y nombre en la clave de sesión y redirijo a `index.php`.
2. Solo una persona identificada puede abrir `index.php`, crear una misión o completarla. Si no hay sesión, la página redirige a `login.php`.
3. Completo `logout.php` para admitir solo `POST`, eliminar los datos y la cookie de la sesión PHP y volver al acceso. No elimino `rpg_dificultad`, porque es una preferencia independiente.

## 3. Consultas de `MisionRepositorio.php`

1. `listar(?string $dificultad): array`: devuelvo las columnas de `mision` ordenadas por `id` **descendente**. Sin filtro (`null`) aparecen todas las misiones; con dificultad válida aparecen **solo las de esa dificultad**, mediante una consulta preparada con `:dificultad`.
2. `guardar(string $titulo, string $dificultad, int $recompensa): void`: inserto mediante `prepare()` una misión con los tres datos recibidos y `completada = 0`. El `id` se crea automáticamente. **No hay que recuperar el ID generado**.
3. `completar(int $id): void`: ejecuto un `UPDATE` preparado que cambia `completada` a `1` **solo si** `id = :id` **y** `completada = 0`. Si el ID no existe o ya estaba completada, no cambio ninguna fila. No se necesitan mensajes adicionales.
4. `contarPendientes(): int`: ejecuto `SELECT COUNT(*) AS total FROM mision WHERE completada = 0` y devuelvo ese número como entero. **El contador incluye todas las dificultades, aunque el listado esté filtrado**. No utilizo `GROUP BY`.

## 4. Formularios que proceso en `index.php`

| `accion` recibida | Campos POST | Qué hago |
|---|---|---|
| `guardar` | `titulo`, `nivel`, `recompensa` | Valido, inserto una misión pendiente y redirijo. |
| `completar` | `id` | Compruebo que es entero positivo, ejecuto el `UPDATE` y redirijo. |
| `preferencia` | `dificultad` | Guardo o elimino la cookie del filtro y redirijo. |

**Validaciones de `guardar`:** `titulo` tiene **4–60** de longitud tras `trim()`; `nivel` pertenece a `facil`, `media` o `dificil`; `recompensa` es entero entre **0 y 5000**, ambos incluidos. Si falla algo, muestro **«Comprueba los datos de la misión.»** y no inserto ni redirijo.

**Validaciones de `completar`:** `id` debe ser un entero positivo. Si falta o no es válido, muestro **«La misión indicada no es válida.»** y no modifico la base de datos. Si es positivo, ejecuto el método del repositorio y redirijo, aunque no exista esa misión o ya estuviera completada. El botón «Completar» solo aparece junto a misiones con `completada = 0`.

**Cookie:** los valores permitidos son `todas`, `facil`, `media`, `dificil`. Si llega otra cosa en el formulario, muestro **«Dificultad no válida.»**. Para las tres dificultades guardo `rpg_dificultad` durante **7 días**; `todas` elimina la cookie. Al abrir el panel leo la cookie: si falta o es incorrecta, muestro todas las misiones.

Si recibo otra `accion`, muestro **«Operación desconocida.»**. Escapo los textos mostrados en HTML. Después de operaciones correctas aplico la redirección a `index.php`.

## 5. Comprobaciones finales

1. Si intento abrir el panel sin sesión, vuelvo al acceso. Si inicio sesión con la cuenta de pruebas, aparecen las misiones y el saludo.
2. Con los datos iniciales aparece **«Misiones pendientes (total): 4»**. La misión `Encontrar la aldea perdida` figura como **Completada** y no tiene botón para completarla.
3. Creo `Explorar la cueva helada`, dificultad `media`, recompensa `500` → aparece arriba de la lista y como **Pendiente**. El total de pendientes pasa a **5**.
4. Completo la misión nueva → pasa a **Completada** y el total vuelve a **4**. Repetir la petición no debe volver a modificarla. Si envío `id=0`, aparece el error y no cambia nada.
5. Selecciono `facil` → solo veo misiones fáciles, pero el contador sigue siendo el **total general** de pendientes. Tras cerrar y volver a iniciar sesión, el filtro continúa seleccionado.
