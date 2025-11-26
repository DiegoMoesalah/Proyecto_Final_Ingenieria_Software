<?php
require "funciones/conecta.php";
$con = conecta();

// Recibir los datos del formulario
$nombre = $_REQUEST['nombre'];
$codigo = $_REQUEST['codigo'];
$descripcion = $_REQUEST['descripcion'];
$costo = $_REQUEST['costo'];
$stock = $_REQUEST['stock'];

// Datos del archivo
$file_name = $_FILES['foto']['name'];
$file_tmp = $_FILES['foto']['tmp_name'];

// Renombrar el archivo para evitar duplicados
$fileName1 = md5($file_name . time()) . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
$upload_directory = 'fotos/';

// Subir el archivo y guardar datos en la base de datos
if (move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
    $sql = "INSERT INTO productos
            (nombre, codigo, descripcion, costo, stock, archivo_n, archivo)
            VALUES('$nombre', '$codigo', '$descripcion', $costo, $stock, '$file_name', '$fileName1')";

    $res = $con->query($sql);

    if ($res) {
        header("Location: productos_lista.php");
    } else {
        echo "Error al guardar los datos del producto en la base de datos.";
    }
} else {
    echo "Error al subir el archivo.";
}
?>
