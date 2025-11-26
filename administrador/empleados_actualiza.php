<?php
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo = $_POST['correo'];
$rol = $_POST['rol'];
$pass = $_POST['pass'];

$file_name = "";
$fileName1 = "";

if ($_FILES['foto']['name'] != "") {
    $file_name = $_FILES['foto']['name'];
    $file_tmp = $_FILES['foto']['tmp_name'];

    $fileName1 = md5($file_name . time()) . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
    $upload_directory = 'fotos/';

    if (!move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
        die("Error al subir la imagen.");
    }
}

$pass_query = $pass != "" ? "pass = '" . md5($pass) . "', " : "";

$image_query = $fileName1 != "" ? "archivo_n = '$file_name', archivo = '$fileName1', " : "";

$sql = "UPDATE empleados SET nombre = '$nombre', apellidos = '$apellidos', correo = '$correo',  $pass_query $image_query rol = $rol WHERE id = $id";

$res = $con->query($sql);

header("Location: empleados_lista.php");
?>
