<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    
    $nombreUsuario = isset($_POST["nombreUsuario"]) ? $_POST["nombreUsuario"] : "";
    $contraseñaUsuario = isset($_POST["contraseñaUsuario"]) ? $_POST["contraseñaUsuario"] : "";
    $latitud = isset($_POST["latitud"]) ? $_POST["latitud"] : "nada";
    $longitud = isset($_POST["longitud"]) ? $_POST["longitud"] : "nada";


    if(isset($_POST["nombreUsuario"]) && isset($_POST["contraseñaUsuario"])){
        
        $conexion = mysqli_connect("localhost","root","","usuarios") or
        die("Problemas de conexion");


        $resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE Usuario_nombre = '$nombreUsuario'");

        if($fila = mysqli_fetch_assoc($resultado)){
            $hashBBDD = $fila["Usuario_clave"];
            $perfil = $fila["Usuario_perfil"];
            $intentos = $fila["Usuario_intentos"];
            $bloqueado = $fila["Usuario_bloqueado"];
        }else{
            $hashBBDD = "1";
        }
        if($bloqueado){
            echo "El usuario está bloqueado";
        }else if($perfil != null){
            if(password_verify($contraseñaUsuario,$hashBBDD)){
                session_start();
                $_SESSION["sessionNombre"] = $nombreUsuario;
                $_SESSION["latitud"] = $latitud;
                $_SESSION["longitud"] = $longitud;
                if($perfil == "admin"){
                    header("Location: interfazAdmin.php");
                }else{
                    header("Location: interfazUsuario.php");
                    exit();
                }
            }else{
                if($intentos <4){
                    $intentos++;
                    mysqli_query($conexion," UPDATE usuarios SET Usuario_intentos = '$intentos' WHERE Usuario_nombre = '$nombreUsuario'")
                    or die("Problemas en el update" . mysqli_error($conexion));
                }else{
                    $intentos++;
                    mysqli_query($conexion," UPDATE usuarios SET Usuario_intentos = '$intentos', Usuario_bloqueado = 1 WHERE Usuario_nombre = '$nombreUsuario'")
                    or die("Problemas en el update" . mysqli_error($conexion));
                    header("Location: registroUsuario.php");
                    exit();
                }
            }
        }
    }
    
    ?>
</body>
</html>