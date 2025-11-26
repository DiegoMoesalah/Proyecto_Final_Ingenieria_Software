<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id_cliente = $_SESSION['cliente_id'];
$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);

// Manejo de errores
if (!$res) {
    echo "Error en la consulta SQL: " . $con->error;
    exit();
}

$pedido_id = null;
if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];
}

$sql = "SELECT pp.*, p.nombre, p.costo
        FROM pedidos_productos pp
        JOIN productos p ON pp.id_producto = p.id
        WHERE pp.id_pedido = " . ($pedido_id ? $pedido_id : 0);
$res = $con->query($sql);

// Manejo de errores
if (!$res) {
    echo "Error en la consulta SQL: " . $con->error;
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #121212;
            color: #E0E0E0;
        }
        header {
            background-color: #1F1F1F;
            padding: 10px 20px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        header img {
            max-width: 150px;
            margin-right: 20px;
        }
        nav {
            flex: 1;
            display: flex;
            justify-content: center;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 15px;
        }
        nav ul li {
            display: inline;
        }
        nav ul li a {
            text-decoration: none;
            color: white;
            padding: 10px 20px;
            display: block;
            font-size: 1.1em;
        }
        nav ul li a:hover {
            background-color: #333;
        }
        main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            padding: 20px;
        }
        .container {
            width: 80%;
            max-width: 1200px;
            background-color: #1F1F1F;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            margin: 20px 0;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #FFD700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #2c2c2c;
            color: #FFD700;
        }
        tr:nth-child(even) {
            background-color: #2a2a2a;
        }
        tr:nth-child(odd) {
            background-color: #242424;
        }
        tr:hover {
            background-color: #3a3a3a;
        }
        .eliminar {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .eliminar:hover {
            background-color: #c0392b;
        }
        .cantidad {
            width: 60px;
            padding: 5px;
            background-color: #333;
            border: none;
            color: #fff;
            text-align: center;
            border-radius: 5px;
        }
        .total {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
        }
        .finalizar-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            font-size: 1.2em;
            transition: background-color 0.3s;
            margin-top: 20px;
        }
        .finalizar-btn:hover {
            background-color: #27ae60;
        }
        .empty-cart {
            text-align: center;
            padding: 50px;
            background-color: #1F1F1F;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            color: #FFD700;
        }

        .empty-cart-img {
            max-width: 150px;
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            font-size: 2em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .empty-cart p {
            font-size: 1.2em;
        }
        footer {
            background-color: #1F1F1F;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }
        footer p {
            margin: 5px 0;
        }
        .empty-cart {
            text-align: center;
            padding: 50px;
            background-color: #1F1F1F;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            color: #ADD8E6;
        }
        .empty-cart-img {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .empty-cart h2 {
            font-size: 2em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .empty-cart p {
            font-size: 1.2em;
        }
        #modalConfirmacion {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        #modalConfirmacion .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 300px;
        }
        #confirmarEliminar, #cancelarEliminar {
            background-color: #333;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
        }
        #confirmarEliminar {
            background-color: #e74c3c;
        }
        #confirmarEliminar:hover {
            background-color: #c0392b;
        }
        #cancelarEliminar:hover {
            background-color: #555;
        }
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
</head>
<body>
    <?php include('header.php'); ?>
    <main>
        <div class="container">
            <h1>Carrito de Compras</h1>
            <?php if ($pedido_id && $res->num_rows > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($producto = $res->fetch_assoc()) : ?>
                            <?php $subtotal = $producto['cantidad'] * $producto['costo']; ?>
                            <?php $total += $subtotal; ?>
                            <tr>
                                <td><?php echo $producto['nombre']; ?></td>
                                <td>
                                    <input type="number" value="<?php echo $producto['cantidad']; ?>" min="1" class="cantidad" data-id="<?php echo $producto['id']; ?>">
                                </td>
                                <td>$<?php echo number_format($producto['costo'], 2); ?></td>
                                <td class="subtotal">$<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <button class="eliminar" data-id="<?php echo $producto['id']; ?>">Eliminar</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="total">
                    Total: $<span id="total"><?php echo number_format($total, 2); ?></span>
                </div>
                <button class="finalizar-btn" onclick="finalizarPedido()">Finalizar Pedido</button>
            <?php else : ?>
                <div class="empty-cart">
                    <img class="empty-cart-img" src="fotos/carrito.png" alt="Carrito vacío">
                    <h2>No hay productos en el carrito.</h2>
                    <p>¡Parece que aún no has agregado nada! Explora nuestros productos y añade lo que más te guste.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <div id="modalConfirmacion">
        <div class="modal-content">
            <h3>¿Deseas eliminar este producto?</h3>
            <button id="confirmarEliminar">Eliminar</button>
            <button id="cancelarEliminar">Cancelar</button>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            function mostrarMensaje(texto, tipo) {
                var mensajeDiv = $("#mensaje");
                mensajeDiv.text(texto);
                mensajeDiv.removeClass();
                mensajeDiv.addClass(tipo);
                mensajeDiv.show();
                setTimeout(function () {
                    mensajeDiv.hide();
                }, 3000);
            }

            var productoId; // Variable para almacenar el ID del producto a eliminar temporalmente
            var row; // Variable para almacenar la fila del producto

            // Mostrar el modal de confirmación al intentar eliminar un producto
            $(".eliminar").click(function () {
                productoId = $(this).data("id");
                row = $(this).closest("tr");
                $("#modalConfirmacion").fadeIn(); // Mostrar el modal
            });

            // Confirmar eliminación del producto
            $("#confirmarEliminar").click(function () {
                $.ajax({
                    url: 'eliminarProducto.php',
                    type: 'POST',
                    data: { id: productoId },
                    success: function (response) {
                        var data = JSON.parse(response);
                        // Eliminar la fila del producto del DOM
                        row.remove();
                        // Actualizar el total
                        $("#total").text(data.total.toFixed(2));
                        // Mostrar mensaje de éxito
                        mostrarMensaje("Producto eliminado del carrito", "success");
                        // Si no hay más productos, mostrar el mensaje de carrito vacío
                        if ($("tbody tr").length === 0) {
                            $(".container").html('<div class="empty-cart"><img class="empty-cart-img" src="fotos/carrito.png" alt="Carrito vacío"><h2>No hay productos en el carrito.</h2><p>¡Parece que aún no has agregado nada! Explora nuestros productos y añade lo que más te guste.</p></div>');
                        }
                        // Ocultar el modal después de confirmar
                        $("#modalConfirmacion").fadeOut();
                    },
                    error: function () {
                        // En caso de error, también ocultar el modal
                        $("#modalConfirmacion").fadeOut();
                        mostrarMensaje("Hubo un error al eliminar el producto", "error");
                    }
                });
            });

            // Cancelar la eliminación
            $("#cancelarEliminar").click(function () {
                $("#modalConfirmacion").fadeOut(); // Ocultar el modal sin realizar acción
            });

            // Función para actualizar la cantidad de un producto
            $(".cantidad").change(function () {
                var id = $(this).data("id");
                var cantidad = $(this).val();
                $.ajax({
                    url: 'actualizarCantidad.php',
                    type: 'POST',
                    data: { id: id, cantidad: cantidad },
                    success: function (response) {
                        var data = JSON.parse(response);
                        var row = $("input[data-id='" + id + "']").closest("tr");
                        row.find(".subtotal").text("$" + data.subtotal.toFixed(2));
                        $("#total").text(data.total.toFixed(2));
                        // Mostrar mensaje de éxito
                        mostrarMensaje("Cantidad actualizada", "success");
                    }
                });
            });
        });

        // Función para finalizar el pedido
        function finalizarPedido() {
            window.location.href = 'finalizarPedido.php';
        }
    </script>
    <?php include('footer.php'); ?>
</body>
</html>