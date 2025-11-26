<?php
require "funciones/conecta.php";
$con = conecta();

// Recibir los datos del formulario
$nombre = $_REQUEST['nombre'];

// Datos del archivo
$file_tmp = $_FILES['foto']['tmp_name'];

// Renombrar el archivo usando md5 para evitar duplicados
$fileName1 = md5_file($file_tmp) . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
$upload_directory = 'promociones/';

// Subir el archivo y guardar los datos en la base de datos
if (move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
    $sql = "INSERT INTO promociones (nombre, archivo)
            VALUES ('$nombre', '$fileName1')";

    $res = $con->query($sql);

    if ($res) {
        header("Location: promociones_lista.php");
    } else {
        echo "Error al guardar los datos de la promoción en la base de datos.";
    }
} else {
    echo "Error al subir el archivo.";
}
?>
