<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$cantidad = $_POST['cantidad'];
$id_cliente = $_SESSION['cliente_id'];

// Obtener el pedido abierto
$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);
if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];

    // Actualizar la cantidad del producto
    $sql = "UPDATE pedidos_productos SET cantidad = $cantidad WHERE id = $id";
    if ($con->query($sql)) {
        // Obtener el producto y su precio
        $sql = "SELECT p.costo, pp.cantidad FROM pedidos_productos pp 
                JOIN productos p ON pp.id_producto = p.id WHERE pp.id = $id";
        $res = $con->query($sql);
        $producto = $res->fetch_assoc();
        $subtotal = $producto['costo'] * $producto['cantidad'];

        // Calcular el total del pedido
        $sql = "SELECT SUM(p.costo * pp.cantidad) AS total FROM pedidos_productos pp 
                JOIN productos p ON pp.id_producto = p.id WHERE pp.id_pedido = $pedido_id";
        $res = $con->query($sql);
        $total = $res->fetch_assoc()['total'];

        // Devolver los valores actualizados
        echo json_encode(['subtotal' => $subtotal, 'total' => $total]);
    } else {
        echo json_encode(['error' => 'Error al actualizar la cantidad']);
    }
}
?>
