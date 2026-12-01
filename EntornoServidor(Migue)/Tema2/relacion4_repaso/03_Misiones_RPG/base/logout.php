<?php

declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// TODO: vaciar $_SESSION.
// TODO: eliminar la cookie de sesión PHP (con los parámetros de la sesión).
// TODO: destruir la sesión y redirigir a login.php.
