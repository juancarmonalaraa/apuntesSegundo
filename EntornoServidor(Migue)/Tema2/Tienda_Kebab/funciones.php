<?php
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function protegerPagina(): void
{
    session_start();
    if (!isset($_SESSION['kebab_usuario'])) {
        header('Location: login.php');
        exit;
    }
}
