<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        Seleccione una imagen para subir (.png, .jpg, .jpeg);
        <input type="file" name="archivo" id="archivo"><br>
        <input type="submit" value="Upload Image" name="submit">
    </form>
    <br>
    <a href="interfazUsuario.php"><button>Volver</button></a>

<?php
if(isset($_POST["submit"])) {
    $target_dir = "imagenes/";
    $target_file = $target_dir . basename($_FILES["archivo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    
    $check = getimagesize($_FILES["archivo"]["tmp_name"]);
    if($check !== false) {
        echo "Es una imagen - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        echo "No es una imagen.";
        $uploadOk = 0;
    }
    

    // Check if file already exists
    if (file_exists($target_file)) {
    echo "Ya existe esta imagen.";
    $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["archivo"]["size"] > 5000000) {
    echo "Demasiado grande.";
    $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
    echo "Solo se permite PNG, JPG y JPEG.";
    $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
    echo "No se pudo subir el archivo.";
    // if everything is ok, try to upload file
    } else {
    if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $target_file)) {
        echo "El archivo ". htmlspecialchars( basename( $_FILES["archivo"]["name"])). " se subió.";
    } else {
        echo "Hubo un error al subir el archivo.";
    }
    }
}
?>
</body>
</html>