<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta Usuario</title>
    <link rel="stylesheet" href="formulario.css">
    
</head>
<body>
<div id="login-box">
  <div class="left">
        <h1>Alta Usuario</h1>
        <form action="" method="post">

            <input type="text" name="nombre" placeholder="Nombre" required><br>
            <input type="text" name="email" placeholder="Email" required><br>
            <!-- La contraseña debe tener al menos 8 caracteres, una letra mayúscula, una letra minúscula y un número-->
            <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" name="contraseña1" placeholder="Contraseña" required><br>
            <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" name="contraseña2" placeholder="Confirme contraseña" required><br>
            <input type="submit" value="Registrar">

        </form>
        <A href="index.php"><button>Volver</button></A>
    </div>

    <div class="right">
        <h1>Iniciar sesión</h1>
        
        <form id="logFormulario" action="LogIn.php" method="post">
            <input type="text" id="logUsuario" name="nombreUsuario" placeholder="Nombre Usuario" required><br>
            <input type="password" id="logPass" name="contraseñaUsuario" placeholder="Contraseña Usuario"required><br>
            <input type="text" id="latitud" name="latitud" value="Sin valor"><br>
            <input type="text" id="longitud" name="longitud" value="Sin valor">
            <input type="submit" id="geo" value="Log in">
        </form>
    </div>
</div>
    <?php


    $contra1 = isset($_POST["contraseña1"]) ? $_POST["contraseña1"] : "";
    $contra2 = isset($_POST["contraseña2"]) ? $_POST["contraseña2"] : "";
    $emailUsuario = isset($_POST["email"]) ? $_POST["email"] : "1";

    if (isset($_POST["nombre"]) && isset($_POST["email"]) && isset($_POST["contraseña1"]) && isset($_POST["contraseña2"]) 
        && $contra1 === $contra2){


        $conexion = mysqli_connect("localhost", "root", "", "usuarios") or
        die("Problemas de conexion");

        $resultado = mysqli_query($conexion, "SELECT Usuario_email FROM usuarios WHERE Usuario_email = '$emailUsuario'");

        if($fila = mysqli_fetch_assoc($resultado) == null){

            $nombre = $_POST["nombre"];
            $email = $_POST["email"];
            $fecha = date("y/m/d");
            $hash = password_hash($contra1,PASSWORD_DEFAULT);

            mysqli_query($conexion, "insert into usuarios(Usuario_nombre,Usuario_email,Usuario_clave,Usuario_perfil) values
            ('$nombre','$email','$hash','usuario')")
            or die("Problemas en el insert" . mysqli_error($conexion));

            mysqli_close($conexion);
            echo "Usuario dado de alta";
        }
        else{
            echo "Ya existe un usuario con el correo " . $emailUsuario;
        }
        
    }
        
    ?>
    <script src="geolocation.js"></script>
</body>
</html>