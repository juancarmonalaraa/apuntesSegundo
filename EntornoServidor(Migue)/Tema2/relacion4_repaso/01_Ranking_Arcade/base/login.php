<?php

declare(strict_types=1);
session_start();
require_once __DIR__ . '/usuarios.php';

if (isset($_SESSION['acceso_arcade'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';
    $clave = $_POST['clave'] ?? '';
    if (!is_string($correo) || !is_string($clave)) {
        $error = 'Datos de acceso incorrectos.';
    } else {
        $correo = strtolower(trim($correo));
        $cuenta = $usuarios[$correo] ?? null;
        if ($cuenta !== null && password_verify($clave, $cuenta['password_hash'])) {
            // TODO: regenerar el ID de sesión.
            // TODO: guardar correo y nombre en $_SESSION['acceso_arcade'].
            // TODO: redirigir a index.php y finalizar.
        } else {
            $error = 'Datos de acceso incorrectos.';
        }
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Acceso · Ranking Arcade</title>
    <style>
        body {
            font: 16px/1.5 system-ui, sans-serif;
            max-width: 480px;
            margin: 50px auto;
            padding: 0 15px;
            color: #1d3159
        }

        form {
            padding: 20px;
            border: 1px solid #c8d2e5;
            border-radius: 10px
        }

        label {
            display: block;
            margin: 10px 0
        }

        input {
            display: block;
            width: 95%;
            padding: 8px
        }

        button {
            padding: 8px 18px
        }

        .error {
            color: #a3162a
        }
    </style>
</head>

<body>
    <h1>Acceso · Ranking Arcade</h1>
    <p>Identifícate para entrar a la aplicación.</p>
    <?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
    <form method="post">
        <label>Correo <input type="email" name="correo" required></label>
        <label>Contraseña <input type="password" name="clave" required></label>
        <button type="submit">Iniciar sesión</button>
    </form>
</body>

</html>