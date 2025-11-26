<?php
// Función para obtener los productos del carrito
function obtenerProductosCarrito($id_cliente) {
    global $con;
    $sql = "SELECT pp.id, p.nombre, p.costo, pp.cantidad, p.stock FROM pedidos_productos pp 
            JOIN productos p ON pp.id_producto = p.id 
            JOIN pedidos pe ON pp.id_pedido = pe.id 
            WHERE pe.id_cliente = $id_cliente AND pe.status = 0";
    $res = $con->query($sql);
    $productos = [];
    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }
    return $productos;
}

// Función para calcular el total
function calcularTotal($productos) {
    $total = 0;
    foreach ($productos as $producto) {
        $total += $producto['costo'] * $producto['cantidad'];
    }
    return $total;
}

// Obtener productos del carrito
$productos = obtenerProductosCarrito($id_cliente);

// Calcular total
$total = calcularTotal($productos);
?>
