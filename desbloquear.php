<?php
$id = $_GET["id"];
    
$conexion = mysqli_connect("localhost","root","","usuarios")
or die("Problemas de conexion");

$sql = "UPDATE usuarios SET Usuario_intentos = 0, Usuario_bloqueado = 0 WHERE Usuario_id = '$id'";

mysqli_query($conexion, $sql) or die("Problemas en el update" . mysqli_error($conexion));

header("Location: listaUsuarios.php");
exit();
?>