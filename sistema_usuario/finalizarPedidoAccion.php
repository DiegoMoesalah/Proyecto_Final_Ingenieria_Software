<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id_cliente = $_SESSION['cliente_id'];
$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);

if ($res === FALSE) {
    echo "Error en la consulta SQL: " . $con->error;
    exit();
}

if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];

    // Cambiar el estado del pedido a finalizado
    $sql = "UPDATE pedidos SET status = 1 WHERE id = $pedido_id";
    if ($con->query($sql) === TRUE) {
        // Limpiar las variables de sesión relacionadas con el carrito
        unset($_SESSION['carrito']);
        echo "Pedido finalizado con éxito.";
    } else {
        echo "Error al finalizar el pedido: " . $con->error;
    }
} else {
    echo "No hay pedido abierto para finalizar.";
}
?>
