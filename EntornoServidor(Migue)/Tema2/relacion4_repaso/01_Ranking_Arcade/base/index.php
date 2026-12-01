<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['acceso_arcade'])) {
  header('Location: login.php');
  exit;
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PartidaRepositorio.php';

$juegos = ['Nebula Run', 'Kart Turbo', 'Dungeon Bits'];
$error = '';
$filtro = 'todos';
$ranking = [];

function e(string $valor): string
{
  return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
  $repo = new PartidaRepositorio(conectar());
  // TODO: POST accion=guardar (alias, juego, puntos) y accion=preferencia (filtro).
  // TODO: cookie arcade_juego (7 dias), o eliminar con filtro=todos.
  // En operaciones correctas, redirigir a index.php.
  // TODO: validar $_COOKIE["arcade_juego"] y llamar a $repo->listar(...).
} catch (PDOException $e) {
  error_log($e->getMessage());
  $error = 'No se pudo realizar la operación en la base de datos.';
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ranking Arcade</title>
  <style>
    body {
      max-width: 940px;
      margin: 2rem auto;
      padding: 0 1rem;
      color: #182641;
      font: 16px/1.5 system-ui, sans-serif;
    }

    h1 {
      color: #243f80;
    }

    form {
      padding: 1rem;
      border: 1px solid #c7d3e9;
      border-radius: 7px;
      margin: 1rem 0;
    }

    label {
      display: inline-block;
      margin: .3rem .5rem .3rem 0;
    }

    input,
    select,
    button {
      padding: .35rem;
      margin: .2rem;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 1rem;
    }

    th,
    td {
      padding: .55rem;
      border: 1px solid #d7e0ef;
      text-align: left;
    }

    th {
      background: #edf1fb;
    }

    .error {
      color: #a31428;
      font-weight: 600;
    }

    .ok {
      color: #196a38;
    }

    .inline {
      display: inline;
      padding: 0;
      border: 0;
      margin: 0;
    }
  </style>
</head>

<body>
  <h1>Ranking Arcade</h1>
  <p>Hola,
    <?= htmlspecialchars((string) ($_SESSION['acceso_arcade']['nombre'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.
  </p>
  <form action="logout.php" method="post"><button type="submit">Cerrar sesión</button></form>
  <?php if ($error !== ''): ?>
    <p class="error"><?= e($error) ?></p><?php endif; ?>
  <h2>Guardar partida</h2>
  <form method="post">
    <input type="hidden" name="accion" value="guardar">
    <label>Jugador <input name="alias" maxlength="24" required></label>
    <label>Juego <select name="juego">
        <?php foreach ($juegos as $nombre): ?>
          <option value="<?= e($nombre) ?>"><?= e($nombre) ?></option>
        <?php endforeach; ?>
      </select></label>
    <label>Puntos <input name="puntos" type="number" min="0" max="99999" required></label>
    <button type="submit">Registrar</button>
  </form>
  <h2>Consultar ranking</h2>
  <form method="post">
    <input type="hidden" name="accion" value="preferencia">
    <label>Juego <select name="filtro">
        <option value="todos" <?= $filtro === 'todos' ? 'selected' : '' ?>>Todos</option>
        <?php foreach ($juegos as $nombre): ?>
          <option value="<?= e($nombre) ?>" <?= $filtro === $nombre ? 'selected' : '' ?>><?= e($nombre) ?></option>
        <?php endforeach; ?>
      </select></label>
    <button type="submit">Guardar preferencia</button>
  </form>
  <table>
    <thead>
      <tr>
        <th>Jugador</th>
        <th>Juego</th>
        <th>Puntos</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($ranking as $fila): ?>
        <tr>
          <td><?= e((string) $fila['alias_jugador']) ?></td>
          <td><?= e((string) $fila['juego']) ?></td>
          <td><?= (int) $fila['puntos'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$ranking): ?>
    <p>No hay partidas para mostrar.</p><?php endif; ?>
</body>

</html>