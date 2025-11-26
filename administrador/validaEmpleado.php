<?php
session_start();
require "funciones/conecta.php";
$con = conecta();
$correo = $_POST['correo'];
$pass = $_POST['pass'];
$sql = "SELECT * FROM empleados WHERE correo = '$correo' AND pass = md5('$pass') AND eliminado = 0";
$res = $con->query($sql);

if ($res->num_rows > 0) {
    $row = $res->fetch_array();
    $id = $row["id"];
    $nombre = $row["nombre"] . ' ' . $row["apellidos"];
    $correo = $row["correo"];
    $_SESSION['idUser'] = $id;
    $_SESSION['nombreUser'] = $nombre;
    $_SESSION['correoUser'] = $correo;
    echo 'existe';
} else {
    echo 'no_existe';
}
?>
