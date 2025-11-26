<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$id_cliente = $_SESSION['cliente_id'];

$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);
if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];

    // Eliminar el producto del pedido
    $sql = "DELETE FROM pedidos_productos WHERE id = $id";
    $con->query($sql);

    // Obtener el nuevo total
    $sql = "SELECT SUM(p.costo * pp.cantidad) AS total FROM pedidos_productos pp JOIN productos p ON pp.id_producto = p.id WHERE pp.id_pedido = $pedido_id";
    $res = $con->query($sql);
    $total = $res->fetch_assoc()['total'];

    // Devolver el nuevo total en formato JSON
    echo json_encode(['total' => $total]);
}
?>
