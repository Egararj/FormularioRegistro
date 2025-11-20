<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get" action="bloqueoMasivo.php">
    <table>
        <tr>
            <td>Email</td>
            <td>Bloqueado</td>
        </tr>

        <?php
        $conexion = mysqli_connect("localhost","root","","usuarios")
        or die("Problemas conexión");

        $sql = "SELECT * FROM usuarios WHERE Usuario_perfil != 'admin'";

        if($resultado = $conexion->query($sql)){
            $ids = array();
            if($resultado -> num_rows > 0){             
                while($usuario = $resultado->fetch_assoc()){
                    $email = $usuario["Usuario_email"];
                    $bloqueado = $usuario["Usuario_bloqueado"];
                    $id = $usuario["Usuario_id"];
                ?>
                <tr>
                    <input type="hidden" name="ids[]" value="<?php echo($id)?>">
                    <td><?php echo($email);?></td>
                    <?php if($bloqueado){?>
                    <td><input type="checkbox" value="<?php echo($id);?>" name="checks[]" checked></td>
                    <?php }else{?>
                    <td><input type="checkbox" value="<?php echo($id);?>" name="checks[]"></td>
                    <?php }}?>
                </tr>         
        <?php
            }else{
                echo("Error en la query");
            }
        }else{
            echo("Error en la query");
        }
        ?>
        <tr>
            <td>Bloquear/desbloquear seleccionados:</td>
            <td><input type="submit" value="Enviar"></td>
        </tr>
    </table>
    </form>
</body>
</html>