<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];
$id_cliente = $_SESSION['cliente_id'];

// Verificar si hay un pedido abierto para el cliente
$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);
if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];
} else {
    // Crear un nuevo pedido si no existe
    $sql = "INSERT INTO pedidos (fecha, id_cliente, status) VALUES (CURDATE(), $id_cliente, 0)";
    $con->query($sql);
    $pedido_id = $con->insert_id;
}

// Verificar si el producto ya está en el pedido
$sql = "SELECT * FROM pedidos_productos WHERE id_pedido = $pedido_id AND id_producto = $id_producto";
$res = $con->query($sql);
if ($res->num_rows > 0) {
    // Actualizar la cantidad del producto existente
    $producto = $res->fetch_assoc();
    $nueva_cantidad = $producto['cantidad'] + $cantidad;
    $sql = "UPDATE pedidos_productos SET cantidad = $nueva_cantidad WHERE id_pedido = $pedido_id AND id_producto = $id_producto";
    $con->query($sql);
} else {
    // Insertar un nuevo producto en el pedido
    $precio = $con->query("SELECT costo FROM productos WHERE id = $id_producto")->fetch_assoc()['costo'];
    $sql = "INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, precio) VALUES ($pedido_id, $id_producto, $cantidad, $precio)";
    $con->query($sql);
}

echo "Producto agregado al carrito con éxito.";
?>
