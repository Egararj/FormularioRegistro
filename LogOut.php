<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_POST["logout"])){
        session_unset();
        session_destroy();
        header("Location: registroUsuario.php");
        exit();
    }else{
        header("Location: registroUsuario.php");
        exit();
    }
    ?>
</body>
</html>