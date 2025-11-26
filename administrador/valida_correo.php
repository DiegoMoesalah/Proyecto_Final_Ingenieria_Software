<?php
require "funciones/conecta.php";
$con = conecta();
$correo = $_POST['correo'];
$id = isset($_POST['id']) ? $_POST['id'] : null;
$sql = "SELECT * FROM empleados WHERE correo = '$correo'";

if ($id) {
    $sql .= " AND id != $id";
}

$res = $con->query($sql);
if ($res->num_rows > 0) {
    echo 'existe';
} else {
    echo 'no_existe';
}
?>
