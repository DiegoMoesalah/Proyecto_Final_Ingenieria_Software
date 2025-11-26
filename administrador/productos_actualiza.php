<?php
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$codigo = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$costo = $_POST['costo'];
$stock = $_POST['stock'];

$file_name = "";
$fileName1 = "";

if ($_FILES['foto']['name'] != "") {
    $file_name = $_FILES['foto']['name'];
    $file_tmp = $_FILES['foto']['tmp_name'];

    // Generar un nombre único para el archivo
    $fileName1 = md5($file_name . time()) . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
    $upload_directory = 'fotos/';

    // Subir la imagen
    if (!move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
        die("Error al subir la imagen.");
    }
}

// Agregar a la consulta SQL solo si se actualiza la imagen
$image_query = $fileName1 != "" ? "archivo_n = '$file_name', archivo = '$fileName1', " : "";

// Actualizar el producto en la base de datos
$sql = "UPDATE productos SET nombre = '$nombre', codigo = '$codigo', descripcion = '$descripcion', costo = $costo, stock = $stock, $image_query eliminado = 0 WHERE id = $id";

$res = $con->query($sql);

header("Location: productos_lista.php");
?>
