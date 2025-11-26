<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id_cliente = $_SESSION['cliente_id'];

// Obtener los productos del carrito
$sql = "SELECT pp.id, p.nombre, p.costo, pp.cantidad, p.stock FROM pedidos_productos pp 
        JOIN productos p ON pp.id_producto = p.id 
        JOIN pedidos pe ON pp.id_pedido = pe.id 
        WHERE pe.id_cliente = $id_cliente AND pe.status = 0";
$res = $con->query($sql);
$productos = [];
while ($row = $res->fetch_assoc()) {
    $productos[] = $row;
}

$total = 0;
foreach ($productos as $producto) {
    $total += $producto['costo'] * $producto['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <style>
        /* Estilos del Modal */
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
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        button {
            margin: 5px;
            padding: 10px;
            cursor: pointer;
        }

        .confirmarEliminar, .confirmarFinalizar {
            background-color: green;
            color: white;
        }

        .cancelarEliminar, .cancelarFinalizar {
            background-color: red;
            color: white;
        }

        #total {
            font-weight: bold;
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
    </style>
</head>
<body>
<?php include('header.php'); ?>
<div id="carrito">
    <h2>Carrito de Compras</h2>
    <ul>
        <?php foreach ($productos as $producto): ?>
            <li>
                <span><?php echo $producto['nombre']; ?></span>
                <span class="precio">Precio: $<?php echo $producto['costo']; ?></span> <!-- Precio en dólares -->
                <input type="number" value="<?php echo $producto['cantidad']; ?>" class="cantidad" 
                    data-id="<?php echo $producto['id']; ?>" data-stock="<?php echo $producto['stock']; ?>" min="1" max="<?php echo $producto['stock']; ?>">
                <span class="stock" id="stock_<?php echo $producto['id']; ?>">Stock disponible: <?php echo $producto['stock']; ?></span>
                <span class="subtotal" id="subtotal_<?php echo $producto['id']; ?>">$<?php echo $producto['costo'] * $producto['cantidad']; ?></span> <!-- Subtotal en dólares -->
                <button class="eliminar" data-id="<?php echo $producto['id']; ?>">Eliminar</button>
            </li>
        <?php endforeach; ?>
    </ul>

    <div id="total">Total: $<?php echo $total; ?></div> <!-- Total en dólares -->
    
    <button id="finalizarPedido">Finalizar Pedido</button>
</div>

<!-- Modal de Confirmación de Eliminación -->
<div id="modalEliminar" class="modal">
    <div class="modal-content">
        <h4>Confirmación</h4>
        <p>¿Estás seguro de eliminar este producto del carrito?</p>
        <button id="confirmarEliminar" class="confirmarEliminar">Eliminar</button>
        <button id="cancelarEliminar" class="cancelarEliminar">Cancelar</button>
    </div>
</div>

<!-- Modal de Confirmación de Finalización del Pedido -->
<div id="modalFinalizar" class="modal">
    <div class="modal-content">
        <h4>Confirmación</h4>
        <p>¿Deseas finalizar tu pedido?</p>
        <button id="confirmarFinalizar" class="confirmarFinalizar">Finalizar</button>
        <button id="cancelarFinalizar" class="cancelarFinalizar">Cancelar</button>
    </div>
</div>

<script>
// Modal de Confirmación de Eliminación
let idProductoEliminar = null;

document.querySelectorAll('.eliminar').forEach(function(button) {
    button.addEventListener('click', function() {
        idProductoEliminar = this.dataset.id;
        document.getElementById('modalEliminar').style.display = 'block';
    });
});

document.getElementById('confirmarEliminar').addEventListener('click', function() {
    fetch('eliminarProducto.php', {
        method: 'POST',
        body: new URLSearchParams({ 'id': idProductoEliminar })
    })
    .then(response => response.json())
    .then(data => {
        // Eliminar el producto del carrito
        const producto = document.querySelector('#subtotal_' + idProductoEliminar).parentElement;
        producto.remove();
        document.querySelector('#total').textContent = 'Total: $' + data.total; // Actualizar total con el signo $
        document.getElementById('modalEliminar').style.display = 'none';
    });
});

document.getElementById('cancelarEliminar').addEventListener('click', function() {
    document.getElementById('modalEliminar').style.display = 'none';
});

// Modal de Confirmación de Finalización de Pedido
document.getElementById('finalizarPedido').addEventListener('click', function() {
    document.getElementById('modalFinalizar').style.display = 'block';
});

document.getElementById('confirmarFinalizar').addEventListener('click', function() {
    // Aquí puedes agregar la lógica para redirigir a una página de pago
    window.location.href = "finalizarPedido.php";
});

document.getElementById('cancelarFinalizar').addEventListener('click', function() {
    document.getElementById('modalFinalizar').style.display = 'none';
});

// Actualización de cantidad con AJAX
document.querySelectorAll('.cantidad').forEach(function(input) {
    input.addEventListener('change', function() {
        const id = this.dataset.id;
        let cantidad = parseInt(this.value); // Convertir a número
        const stock = parseInt(this.dataset.stock); // Convertir a número

        // Validar que la cantidad no sea mayor al stock
        if (cantidad > stock) {
            cantidad = stock;  // Ajustamos la cantidad al stock disponible
            this.value = stock; // Actualizamos el campo de entrada
        } else if (cantidad < 1) {
            cantidad = 1; // No se puede ingresar un valor menor que 1
            this.value = 1; // Ajustamos el campo de entrada a 1
        }

        // Realizar la actualización de la cantidad en la base de datos
        fetch('actualizarCantidad.php', {
            method: 'POST',
            body: new URLSearchParams({
                'id': id,
                'cantidad': cantidad
            })
        })
        .then(response => response.json())
        .then(data => {
            // Actualizar el subtotal del producto
            document.querySelector('#subtotal_' + id).textContent = '$' + data.subtotal; // Mostrar en dólares
            // Actualizar el total general
            document.querySelector('#total').textContent = 'Total: $' + data.total; // Mostrar en dólares
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
<?php include('footer.php'); ?>
</body>
</html>
