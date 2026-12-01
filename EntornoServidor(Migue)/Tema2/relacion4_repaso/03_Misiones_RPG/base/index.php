<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['acceso_rpg'])) {
  header('Location: login.php');
  exit;
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/MisionRepositorio.php';

$dificultades = ['facil', 'media', 'dificil'];
$error = '';
$filtro = 'todas';
$misiones = [];
$pendientes = 0;

function e(string $valor): string
{
  return htmlsspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
  $repo = new MisionRepositorio(conectar());
  // TODO: POST accion=guardar (titulo,nivel,recompensa); completar (id);
  // preferencia (dificultad); validar las tres acciones.
  // TODO: cookie rpg_dificultad (7 dias), borrar con dificultad=todas;
  // en operaciones correctas, redirigir a index.php.
  // TODO: cargar las misiones filtradas y el total GLOBAL de pendientes.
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
  <title>Misiones RPG</title>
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
  <h1>Misiones RPG</h1>
  <p>Hola, <?= htmlspecialchars((string)($_SESSION['acceso_rpg']['nombre'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.</p>
  <form action="logout.php" method="post"><button type="submit">Cerrar sesión</button></form>
  <?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <p><strong>Misiones pendientes (total): <?= $pendientes ?></strong></p>
  <h2>Crear misión</h2>
  <form method="post">
    <input type="hidden" name="accion" value="guardar">
    <label>Título <input name="titulo" maxlength="60" required></label>
    <label>Dificultad <select name="nivel">
        <?php foreach ($dificultades as $nivel): ?>
          <option value="<?= e($nivel) ?>"><?= e(ucfirst($nivel)) ?></option>
        <?php endforeach; ?>
      </select></label>
    <label>Recompensa <input name="recompensa" type="number" min="0" max="5000" required></label>
    <button type="submit">Crear</button>
  </form>
  <h2>Consultar misiones</h2>
  <form method="post">
    <input type="hidden" name="accion" value="preferencia">
    <label>Dificultad <select name="dificultad">
        <option value="todas" <?= $filtro === 'todas' ? 'selected' : '' ?>>Todas</option>
        <?php foreach ($dificultades as $nivel): ?>
          <option value="<?= e($nivel) ?>" <?= $filtro === $nivel ? 'selected' : '' ?>><?= e(ucfirst($nivel)) ?></option>
        <?php endforeach; ?>
      </select></label>
    <button type="submit">Guardar preferencia</button>
  </form>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Dificultad</th>
        <th>Monedas</th>
        <th>Estado</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($misiones as $mision): ?>
        <tr>
          <td><?= (int)$mision['id'] ?></td>
          <td><?= e((string)$mision['titulo']) ?></td>
          <td><?= e((string)$mision['dificultad']) ?></td>
          <td><?= (int)$mision['recompensa'] ?></td>
          <td><?= (int)$mision['completada'] === 1 ? 'Completada' : 'Pendiente' ?></td>
          <td><?php if ((int)$mision['completada'] === 0): ?>
              <form class="inline" method="post">
                <input type="hidden" name="accion" value="completar">
                <button type="submit" name="id" value="<?= (int)$mision['id'] ?>">Completar</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$misiones): ?><p>No hay misiones para mostrar.</p><?php endif; ?>
</body>

</html>