<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
           <table>
            <tr>
                <td>Email</td>
                <td>Bloqueado</td>
                <td>Actualizar</td>
            </tr>
<?php
    $conexion = mysqli_connect("localhost","root","","usuarios")
    or die("Problemas de conexion");

    $sql = "SELECT * FROM usuarios";

    if($resultado = $conexion->query($sql)){
        if($resultado -> num_rows > 0){
            while($usuario = $resultado->fetch_assoc()){
                $email = $usuario["Usuario_email"];
                $bloqueado = $usuario["Usuario_bloqueado"];
                if($usuario["Usuario_perfil"] != "admin"){
?>
    <tr>
        <td><?php echo($email);?></td>
        <?php
        if($bloqueado){
        ?>
            <td><input type="checkbox" id="<?php echo($usuario["Usuario_id"]);?>" name="Estado" checked disabled></td>
            <td><a href="desbloquear.php?id=<?php echo($usuario["Usuario_id"]);?>"><button>Desbloquear</button></a></td>
        <?php
        }else{
        ?>
            <td><input type="checkbox" id="<?php echo($usuario["Usuario_id"]);?>" name="Estado" disabled></td>
            <td><a href="bloquear.php?id=<?php echo($usuario["Usuario_id"]);?>"><button>Bloquear</button></a></td>
        <?php
        }}}
        ?>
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
        <td>Desbloquear a todos</td>
        <td></td>
        <td><a href="desbloquearTodos.php"><button>Desbloquear TODOS</button></a></td>
    </tr>
        </table>
    <br>
    <A href="interfazAdmin.php"><button>Volver</button></A>
</body>
</html>