<?php
$todos = isset($_GET['ids']) ? $_GET['ids'] : [];
$chequeados = isset($_GET['checks']) ? $_GET['checks'] : [];
$bloqueados = array();
$desbloqueados = array();
foreach($todos as $id) {
    $id = intval($id);
    if(in_array($id, $chequeados)) {
        $bloqueados[] = $id;
    } else {
        $desbloqueados[] = $id;
    }
}

$bloq = implode(",",$bloqueados);
$desb = implode(",",$desbloqueados);

$conexion = mysqli_connect("localhost","root","","usuarios")
or die("Error en la BBDD");

$sqlDesbloqueo = "UPDATE usuarios SET Usuario_intentos = 0, Usuario_bloqueado = 0 WHERE Usuario_id IN ($desb)";
$sqlBloqueo = "UPDATE usuarios SET Usuario_intentos = 3, Usuario_bloqueado = 1 WHERE Usuario_id IN ($bloq)";

if(!empty($desb)) mysqli_query($conexion,$sqlDesbloqueo) or die(mysqli_error($conexion));
if(!empty($bloq)) mysqli_query($conexion,$sqlBloqueo) or die(mysqli_error($conexion));
mysqli_close($conexion);
header("Location: listaUsuarios.php");
exit();

?>