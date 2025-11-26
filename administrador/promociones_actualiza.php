<?php
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$nombre = $_POST['nombre'];

$fileName1 = "";

// Verificar si se ha subido una foto antes de intentar acceder a ella
if (isset($_FILES['foto']) && $_FILES['foto']['name'] != "") {
    $file_tmp = $_FILES['foto']['tmp_name'];

    // Generar un nombre único para el archivo encriptado (MD5)
    $fileName1 = md5_file($file_tmp) . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $upload_directory = 'promociones/';

    // Subir la imagen
    if (!move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
        die("Error al subir la imagen.");
    }
}

// Actualizar la promoción en la base de datos
// Solo se agrega el archivo encriptado si se ha subido una imagen
$image_query = $fileName1 != "" ? "archivo = '$fileName1', " : "";

$sql = "UPDATE promociones SET nombre = '$nombre', $image_query eliminado = 0 WHERE id = $id";

$res = $con->query($sql);

header("Location: promociones_lista.php");
?>
