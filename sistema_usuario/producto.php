<?php session_start(); // Inicia la sesión para verificar si el usuario está logueado ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Plataforma de Pedidos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Estilos CSS */
        body {
            font-family: Arial, sans-serif;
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
            padding: 20px;
            min-height: 80vh;
        }
        #productos {
            margin-bottom: 20px;
        }
        h1 {
            text-align: center;
            font-size: 2.0em;
            margin-bottom: 40px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .reticula-productos {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .producto {
            background-color: #1F1F1F;
            padding: 20px;
            box-shadow: 0 0 15px rgba(255,255,255,0.2);
            text-align: center;
            width: calc(33% - 40px);
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .producto:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 25px rgba(255,255,255,0.4);
        }
        .producto img {
            max-width: 100%;
            height: auto;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
        }
        .producto h2 {
            font-size: 1.4em;
            margin: 15px 0;
            cursor: pointer;
        }
        .producto p {
            margin: 10px 0;
        }
        .producto .btn-agregar {
            padding: 12px 25px;
            background-color: #8A2BE2;
            color: #FFF;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
            display: none; /* Se oculta por defecto */
            font-size: 1.2em;
        }
        .producto .btn-agregar:hover {
            background-color: #6A0DAD;
        }
        .producto input[type="number"] {
            padding: 10px;
            background-color: #FFF;
            color: #000;
            border: 1px solid #8A2BE2;
            border-radius: 5px;
            width: 60px;
            margin: 10px 0;
            text-align: center;
            font-size: 1.2em;
        }
        .mensaje-exito {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4caf50;
            color: white;
            padding: 10px;
            border-radius: 5px;
            z-index: 1000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        // Mostrar los elementos solo si hay cliente logueado
    function verificarLogin(id_producto, stock) {
        <?php if (isset($_SESSION['cliente'])) { ?>
            var cantidadInput = document.getElementById('cantidad_' + id_producto);
            var btnAgregar = document.getElementById('btn_agregar_' + id_producto);
            cantidadInput.style.display = 'inline-block';
            btnAgregar.style.display = 'inline-block';
            // Establecer el máximo del input de cantidad al stock disponible
            cantidadInput.setAttribute('max', stock);  // Aquí se actualiza el maximo del input
            cantidadInput.setAttribute('min', 1);      // Mínimo 1
            cantidadInput.value = 1; // Reinicia la cantidad por defecto a 1
        <?php } ?>
    }

        function redirigirDetalle(id_producto) {
            window.location.href = 'producto_detalle.php?id=' + id_producto;
        }

        // Función para agregar al carrito con validación de cantidad
    function agregarAlCarrito(id_producto) {
        var cantidad = parseInt(document.getElementById('cantidad_' + id_producto).value);
        var stock = parseInt(document.getElementById('cantidad_' + id_producto).max);

        // Validar que la cantidad sea un número entero y no mayor al stock disponible
        if (isNaN(cantidad) || cantidad <= 0 || cantidad > stock) {
            // Mostrar mensaje de error dentro de la interfaz en lugar de una alerta
            var mensajeError = document.createElement('div');
            mensajeError.className = 'mensaje-exito';
            mensajeError.style.backgroundColor = '#f44336'; // Rojo para error
            mensajeError.innerText = 'La cantidad debe ser un número entre 1 y ' + stock + '.';
            document.body.appendChild(mensajeError);
            setTimeout(function() {
                mensajeError.style.display = 'none';
            }, 5000); // Ocultar mensaje después de 5 segundos
            return;
        }

        // Enviar la solicitud AJAX para agregar al carrito
        $.ajax({
            url: 'insertarProducto.php',
            type: 'POST',
            data: { id_producto: id_producto, cantidad: cantidad },
            success: function(response) {
                // Mostrar mensaje de éxito sin usar alertas
                var mensaje = document.createElement('div');
                mensaje.className = 'mensaje-exito';
                mensaje.innerText = 'Producto agregado al carrito con éxito.';
                document.body.appendChild(mensaje);
                setTimeout(function() {
                    mensaje.style.display = 'none';
                }, 5000); // Ocultar mensaje después de 5 segundos
            }
        });
    }
    </script>
</head>
<body>
    <?php include('header.php'); ?>

    <main>
        <section id="productos">
            <h1>Productos</h1>
            <div class="reticula-productos">
                <?php
                require "funciones/conecta.php";
                $con = conecta();

                $query = "SELECT * FROM productos WHERE eliminado = 0";
                $result = mysqli_query($con, $query);
                while ($producto = mysqli_fetch_assoc($result)) {
                    $upload_directory = '../administrador/fotos/';
                    $nombre_imagen = $producto["archivo"];

                    echo "<div class='producto'>
                    <img src='" . $upload_directory . $nombre_imagen . "' alt='{$producto['nombre']}' onclick='redirigirDetalle({$producto['id']})' />
                    <h2 onclick='redirigirDetalle({$producto['id']})'>{$producto['nombre']}</h2>
                    <p>Código: {$producto['codigo']}</p>
                    <p>Descripción: {$producto['descripcion']}</p>
                    <p>Precio: \${$producto['costo']}</p>
                    <p>Stock: {$producto['stock']}</p>
                    <input type='number' id='cantidad_{$producto['id']}' value='1' min='1' style='display:none;'>
                    <button class='btn-agregar' id='btn_agregar_{$producto['id']}' onclick='agregarAlCarrito({$producto['id']})'>Agregar al Carrito</button>
                    <script>verificarLogin({$producto['id']}, {$producto['stock']});</script>
                    </div>";
                }
                ?>
            </div>
        </section>
    </main>

    <?php include('footer.php'); ?>
</body>
</html>
