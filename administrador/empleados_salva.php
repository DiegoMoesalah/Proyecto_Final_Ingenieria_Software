<?php
require "funciones/conecta.php";
$con = conecta();

$nombre = $_REQUEST['nombre'];
$apellidos = $_REQUEST['apellidos'];
$correo = $_REQUEST['correo'];
$pass = $_REQUEST['pass'];
$rol = $_REQUEST['rol'];

$passEnc = md5($pass);

$file_name = $_FILES['foto']['name'];
$file_tmp = $_FILES['foto']['tmp_name'];

$fileName1 = md5($file_name . time()) . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
$upload_directory = 'fotos/';

if (move_uploaded_file($file_tmp, $upload_directory . $fileName1)) {
    $sql = "INSERT INTO empleados
            (nombre, apellidos, correo, pass, rol, archivo_n, archivo)
            VALUES('$nombre', '$apellidos', '$correo', '$passEnc', $rol, '$file_name', '$fileName1')";
    
    $res = $con->query($sql);
    
    if ($res) {
        header("Location: empleados_lista.php");
    } else {
        echo "Error al guardar los datos del empleado en la base de datos.";
    }
} else {
    echo "Error al subir la imagen.";
}
?>
