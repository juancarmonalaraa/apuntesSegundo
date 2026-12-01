<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['acceso_resenas'])) {
  header('Location: login.php');
  exit;
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/ResenaRepositorio.php';

$plataformas = ['PC', 'Consola', 'Movil'];
$error = '';
$filtro = 'todas';
$videojuegos = [];
$resenas = [];

function e(string $valor): string
{
  return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
  $repo = new ResenaRepositorio(conectar());
  // TODO: POST accion=guardar (videojuego_id, autor, nota, comentario).
  // POST accion=preferencia (plataforma); validar ambos.
  // TODO: cookie gamer_plataforma (7 dias), o eliminar con plataforma=todas.
  // En operaciones correctas, redirigir a index.php.
  // TODO: validar cookie; cargar siempre lista completa de videojuegos y reseñas filtradas.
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
  <title>Reseñas Gamer</title>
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
  <h1>Reseñas Gamer</h1>
  <p>Hola, <?= htmlspecialchars((string)($_SESSION['acceso_resenas']['nombre'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.</p>
  <form action="logout.php" method="post"><button type="submit">Cerrar sesión</button></form>
  <?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <h2>Publicar reseña</h2>
  <form method="post">
    <input type="hidden" name="accion" value="guardar">
    <label>Videojuego <select name="videojuego_id" required>
        <?php foreach ($videojuegos as $juego): ?>
          <option value="<?= (int)$juego['id'] ?>"><?= e((string)$juego['titulo']) ?> (<?= e((string)$juego['plataforma']) ?>)</option>
        <?php endforeach; ?>
      </select></label>
    <label>Autor <input name="autor" maxlength="24" required></label>
    <label>Nota <input name="nota" type="number" min="1" max="10" required></label>
    <label>Comentario <input name="comentario" maxlength="180" required></label>
    <button type="submit">Publicar</button>
  </form>
  <h2>Filtrar reseñas</h2>
  <form method="post">
    <input type="hidden" name="accion" value="preferencia">
    <label>Plataforma <select name="plataforma">
        <option value="todas" <?= $filtro === 'todas' ? 'selected' : '' ?>>Todas</option>
        <?php foreach ($plataformas as $plataforma): ?>
          <option value="<?= e($plataforma) ?>" <?= $filtro === $plataforma ? 'selected' : '' ?>><?= e($plataforma) ?></option>
        <?php endforeach; ?>
      </select></label>
    <button type="submit">Guardar preferencia</button>
  </form>
  <table>
    <thead>
      <tr>
        <th>Videojuego</th>
        <th>Plataforma</th>
        <th>Autor</th>
        <th>Nota</th>
        <th>Comentario</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($resenas as $resena): ?>
        <tr>
          <td><?= e((string)$resena['titulo']) ?></td>
          <td><?= e((string)$resena['plataforma']) ?></td>
          <td><?= e((string)$resena['autor']) ?></td>
          <td><?= (int)$resena['nota'] ?></td>
          <td><?= e((string)$resena['comentario']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$resenas): ?><p>No hay reseñas para mostrar.</p><?php endif; ?>
</body>

</html>