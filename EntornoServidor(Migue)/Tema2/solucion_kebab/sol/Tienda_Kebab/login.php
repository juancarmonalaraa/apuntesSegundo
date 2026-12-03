<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Acceso - Tienda de kebabs</title></head>
<body>
    <h1>Tienda de kebabs - Acceso</h1>
    <form action="validar_login.php" method="post">
        <p><label>Correo <input type="email" name="correo" required></label></p>
        <p><label>Contraseña <input type="password" name="clave" required></label></p>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
