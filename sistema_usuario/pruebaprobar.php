<?php
session_start();
require "funciones/conecta.php";
$con = conecta();

$id_cliente = $_SESSION['cliente_id'];
require_once 'carritofunciones.php'; // Incluir las funciones necesarias
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <style>
    /* Estilos generales */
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

    /* Estilos del carrito */
    #carrito {
        padding: 40px;  /* Aumentar padding para más espacio */
        max-width: 1400px; /* Aumentar el tamaño máximo */
        margin: 40px auto; /* Aumentar el margen */
        background-color: #1F1F1F;
        border-radius: 10px;
    }

    #carrito h2 {
        text-align: center;
        font-size: 2.5em;  /* Aumentar el tamaño del título */
        margin-bottom: 30px;  /* Aumentar el margen inferior */
        color: yellow;
    }

    #carrito ul {
        list-style: none;
        padding: 0;
    }

    #carrito ul li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #333;
        margin: 20px 0;  /* Aumentar margen entre los productos */
        padding: 20px;  /* Aumentar el padding */
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); /* Aumentar sombra */
    }

    #carrito ul li span {
        color: #E0E0E0;
        font-size: 1.2em; /* Aumentar tamaño de fuente */
    }

    .precio {
        font-weight: bold;
    }

    .cantidad {
        width: 80px;  /* Aumentar el tamaño del campo cantidad */
        padding: 8px;  /* Aumentar padding */
        border-radius: 5px;
        border: 1px solid #E0E0E0;
        background-color: #2E2E2E;
        color: #E0E0E0;
    }

    .stock {
        font-size: 1em;  /* Aumentar tamaño de fuente */
        color: #757575;
    }

    .subtotal {
        font-weight: bold;
        color: #81C784;
    }

    .eliminar {
        background-color: red;
        color: white;
        border: none;
        padding: 12px 20px;  /* Aumentar padding */
        cursor: pointer;
        border-radius: 5px;
    }

    .eliminar:hover {
        background-color: #B71C1C;
    }

    #total {
        font-size: 1.8em;  /* Aumentar el tamaño total */
        font-weight: bold;
        text-align: center;
        margin-top: 30px;  /* Aumentar el margen superior */
    }

    #finalizarPedido {
        display: block;
        margin: 30px auto;  /* Aumentar margen */
        background-color: #4CAF50;
        color: white;
        padding: 20px 40px;  /* Aumentar padding */
        border: none;
        font-size: 1.5em;  /* Aumentar el tamaño del botón */
        cursor: pointer;
        border-radius: 5px;
    }

    #finalizarPedido:hover {
        background-color: #388E3C;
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
        background-color: rgba(0, 0, 0, 0.6);  /* Cambio a un fondo más oscuro */
        padding-top: 60px;
    }

    .modal-content {
        background-color: #333;
        margin: 5% auto;
        padding: 40px;  /* Aumentar padding para un mejor efecto */
        border: 1px solid #888;
        width: 50%;  /* Reducción del tamaño para hacer más elegante */
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); /* Sombra sutil */
        color: #E0E0E0;
        text-align: center;
    }

    .modal-content h4 {
        font-size: 1.8em;
        margin-bottom: 20px;
        color: #FFD700;  /* Amarillo dorado para el título */
    }

    .modal-content p {
        font-size: 1.2em;
        margin-bottom: 20px;
    }

    .modal-content button {
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 1.1em;
        margin: 0 15px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .confirmarEliminar, .confirmarFinalizar {
        background-color: #4CAF50;
        color: white;
        border: none;
    }

    .cancelarEliminar, .cancelarFinalizar {
        background-color: #F44336;
        color: white;
        border: none;
    }

    .confirmarEliminar:hover, .confirmarFinalizar:hover {
        background-color: #388E3C;  /* Verde oscuro al pasar */
    }

    .cancelarEliminar:hover, .cancelarFinalizar:hover {
        background-color: #D32F2F;  /* Rojo oscuro al pasar */
    }

    /* Estilos cuando el modal está visible */
    .modal.show {
        display: block;
    }

    /* Estilos del pie de página */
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
        color: #FFD700;
    }
    .empty-cart-img {
        max-width: 200px;
        margin-bottom: 20px;
    }
    .empty-cart h2 {
        font-size: 2em;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }
    .empty-cart p {
        font-size: 1.3em;
        color: #B0B0B0;
        margin-bottom: 30px;
    }  
</style>

</head>
<body>
<?php include('header.php'); ?>

<div id="carrito">
    <h2>Carrito de Compras</h2>
    <?php if (empty($productos)): ?>
        <div class="empty-cart">
            <img class="empty-cart-img" src="fotos/carrito.png" alt="Carrito vacío">
            <a href="finalizarPedido.php"></a>
            <p>¡Parece que aún no has agregado nada! Explora nuestros productos y añade lo que más te guste.</p>
        </div>
    <?php else : ?>
    <ul>
        <?php foreach ($productos as $producto): ?>
            <li>
                <span><?php echo $producto['nombre']; ?></span>
                <span class="precio">Precio: $<?php echo $producto['costo']; ?></span>
                <input type="number" value="<?php echo $producto['cantidad']; ?>" class="cantidad" 
                    data-id="<?php echo $producto['id']; ?>" data-stock="<?php echo $producto['stock']; ?>" min="1" max="<?php echo $producto['stock']; ?>">
                <span class="stock" id="stock_<?php echo $producto['id']; ?>">Stock disponible: <?php echo $producto['stock']; ?></span>
                <span class="subtotal" id="subtotal_<?php echo $producto['id']; ?>">$<?php echo $producto['costo'] * $producto['cantidad']; ?></span>
                <button class="eliminar" data-id="<?php echo $producto['id']; ?>">Eliminar</button>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <div id="total">Total: $<?php echo $total; ?></div>
    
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
        const producto = document.querySelector('#subtotal_' + idProductoEliminar).parentElement;
        producto.remove();
        document.querySelector('#total').textContent = 'Total: $' + data.total;
        document.getElementById('modalEliminar').style.display = 'none';
    });
});

document.getElementById('cancelarEliminar').addEventListener('click', function() {
    document.getElementById('modalEliminar').style.display = 'none';
});

document.getElementById('finalizarPedido').addEventListener('click', function() {
    document.getElementById('modalFinalizar').style.display = 'block';
});

document.getElementById('confirmarFinalizar').addEventListener('click', function() {
    window.location.href = "finalizarPedido.php";
});

document.getElementById('cancelarFinalizar').addEventListener('click', function() {
    document.getElementById('modalFinalizar').style.display = 'none';
});

document.querySelectorAll('.cantidad').forEach(function(input) {
    input.addEventListener('change', function() {
        const id = this.dataset.id;
        const cantidad = this.value;
        fetch('actualizarCantidad.php', {
            method: 'POST',
            body: new URLSearchParams({ 'id': id, 'cantidad': cantidad })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('subtotal_' + id).textContent = '$' + data.subtotal;
            document.querySelector('#total').textContent = 'Total: $' + data.total;
        });
    });
});
</script>
<?php include('footer.php'); ?>
</body>
</html>
