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
    echo ("Hola admin ". $_SESSION["sessionNombre"]); 
?>
    <br>
    <A href="listaUsuarios.php"><button>Lista Usuarios</button></A>
    <A href="listaUsuariosBloqueoMasivo.php"><button>Multibloqueo Usuarios</button></A>
</body>
</html>