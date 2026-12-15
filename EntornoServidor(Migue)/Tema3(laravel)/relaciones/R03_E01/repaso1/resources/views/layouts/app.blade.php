<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo') · Mercadillo Estrella</title>
</head>
<body>
    <header>
        <nav><a href="{{ route('regalos.index') }}">Regalos</a></nav>
    </header>
    <main>@yield('contenido')</main>
</body>
</html>
