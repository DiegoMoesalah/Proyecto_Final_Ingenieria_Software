<?php
require "funciones/conecta.php";
$con = conecta();
$codigo = $_POST['codigo'];
$id = isset($_POST['id']) ? $_POST['id'] : null;
$sql = "SELECT * FROM productos WHERE codigo = '$codigo'";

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
