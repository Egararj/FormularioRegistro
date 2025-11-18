<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php session_start(); ?>
    <h1>Cambio de nombre</h1>
    <form method="post" action="">
        <input type="text" name="nuevoNombre" placeholder="Nuevo nombre" required>
        <input type="submit" value="Cambiar">
        <input type="reset" value="Borrar">
    </form>
    <?php
        if(isset($_POST["nuevoNombre"])){
            $nombre = $_SESSION["sessionNombre"];
            if(isset($_POST["nuevoNombre"])) $nuevoNombre = $_POST["nuevoNombre"];

            $conexion = mysqli_connect("localhost","root","","usuarios")
            or die("". mysqli_connect_error());
            //Comprueba que sea no exista en la BBDD
            $resultado = mysqli_query($conexion,"SELECT * FROM usuarios WHERE Usuario_nombre='$nuevoNombre'")
            or die("". mysqli_connect_error());

            if(!$fila = mysqli_fetch_array($resultado)){
                //UPDATE
                mysqli_query($conexion,"UPDATE usuarios SET Usuario_nombre='$nuevoNombre' WHERE Usuario_nombre='$nombre'")
                or die("". mysqli_connect_error());

                $_SESSION["sessionNombre"] = $nuevoNombre;
                header("Location: interfazUsuario.php");
                exit();
            }else{
                echo "Ya existe un usuario con este nombre";
            }
        }
    ?>

</body>
</html>