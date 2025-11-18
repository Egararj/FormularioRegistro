<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start();
    echo ("Hola ". $_SESSION["sessionNombre"]);
    echo("Latitud " . $_SESSION["latitud"]);
    echo("Longitud " . $_SESSION["longitud"]);
    ?>
    <form method="post" action="LogOut.php">
        <button type="submit" name="logout">Cerrar sesión</button>
    </form>

    <form method="post" action="editarUsuario.php">
        <button type="submit" name="logout">Editar perfil</button>
    </form>
    <form method="post" action="cambiarFotoPerfil.php">
        <button type="submit" name="logout">Cambiar Foto Perfil</button>
    </form>
</body>
</html>