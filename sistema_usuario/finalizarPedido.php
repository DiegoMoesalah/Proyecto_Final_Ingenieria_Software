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

if ($res->num_rows > 0) {
    $pedido = $res->fetch_assoc();
    $pedido_id = $pedido['id'];
} else {
    echo "<p>No hay productos en el carrito.</p>";
    exit();
}

$sql = "SELECT pp.*, p.nombre, p.costo
        FROM pedidos_productos pp
        JOIN productos p ON pp.id_producto = p.id
        WHERE pp.id_pedido = $pedido_id";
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
    <title>Finalizar Pedido</title>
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
        .button {
            background-color: #FFD700;
            color: #121212;
            padding: 10px 20px;
            font-size: 1.2em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: gray;
        }
        .button1 {
            background-color: #45A049;
            color: #121212;
            padding: 10px 20px;
            font-size: 1.2em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .button1:hover {
            background-color: gray;
        }
        .button2 {
            background-color: red;
            color: #121212;
            padding: 10px 20px;
            font-size: 1.2em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .button2:hover {
            background-color: gray;
        }
        footer {
            background-color: #1F1F1F;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
        footer p {
            margin: 5px 0;
        }
        #mensaje {
            text-align: center;
            font-size: 1.2em;
        }
        #mensaje.success {
            background-color: #4CAF50; /* Verde */
            color: white;
        }
        #mensaje.error {
            background-color: #F44336; /* Rojo */
            color: white;
        }
        #modalConfirmacion {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        #modalConfirmacion div {
            background: #1F1F1F;
            color: #FFD700;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 90%;
            max-width: 400px;
        }
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
</head>
<body>
    <?php include('header.php'); ?>
    <main>
        <div class="container">
            <h1>Finalizar Pedido</h1>
            <div id="mensaje" style="display: none;"></div>
            <?php if ($res->num_rows > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($producto = $res->fetch_assoc()) : ?>
                            <?php $subtotal = $producto['cantidad'] * $producto['costo']; ?>
                            <?php $total += $subtotal; ?>
                            <tr>
                                <td><?php echo $producto['nombre']; ?></td>
                                <td><?php echo $producto['cantidad']; ?></td>
                                <td><?php echo $producto['costo']; ?></td>
                                <td class="subtotal"><?php echo $subtotal; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <h2>Total: <span id="total"><?php echo $total; ?></span></h2>
            <?php else : ?>
                <p>No hay productos en el carrito.</p>
            <?php endif; ?>
            <div style="text-align: center;">
                <button class="button" onclick="regresarAlCarrito()">Regresar al Carrito</button>
                <button class="button1" onclick="mostrarModal()">Finalizar Pedido</button>
            </div>
        </div>
    </main>

    <div id="modalConfirmacion">
        <div>
            <p>¿Deseas finalizar el pedido?</p>
            <button class="button" id="btnCancelar">Cancelar</button>
            <button class="button2" id="btnConfirmar">Confirmar</button>
        </div>
    </div>

    <script>
        function regresarAlCarrito() {
            window.location.href = 'carrito.php';
        }

        function mostrarModal() {
            const modal = document.getElementById('modalConfirmacion');
            modal.style.display = 'flex';

            document.getElementById('btnConfirmar').onclick = function () {
                modal.style.display = 'none';
                finalizarPedido();
            };

            document.getElementById('btnCancelar').onclick = function () {
                modal.style.display = 'none';
            };
        }

        function finalizarPedido() {
            $.ajax({
                url: 'finalizarPedidoAccion.php',
                type: 'POST',
                success: function (response) {
                    mostrarMensaje(response, 'success');
                    setTimeout(() => {
                        window.location.href = 'carrito.php';
                    }, 2000);
                },
                error: function () {
                    mostrarMensaje('Hubo un error al finalizar el pedido.', 'error');
                }
            });
        }

        function mostrarMensaje(mensaje, tipo) {
            const contenedor = document.getElementById('mensaje');
            contenedor.textContent = mensaje;
            contenedor.className = tipo;
            contenedor.style.display = 'block';
            setTimeout(() => {
                contenedor.style.display = 'none';
            }, 3000);
        }
    </script>

    <?php include('footer.php'); ?>
</body>
</html>
