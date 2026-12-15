<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo') · Cine Aurora</title>
</head>
<body>
    <header>
        <nav><a href="{{ route('sesiones.index') }}">Cartelera</a></nav>
    </header>
    <main>@yield('contenido')</main>
</body>
</html>
