<?php
session_start(); // Inicia la sesión para verificar si el usuario está logueado
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Plataforma de Pedidos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #121212; /* Fondo negro */
            color: #E0E0E0; /* Color del texto ajustado para contraste */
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
            padding: 20px;
            min-height: 80vh;
        }
        #banner {
            margin-bottom: 20px;
            text-align: center;
        }
        #productos-aleatorios {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
        }
        .producto {
            background-color: #1F1F1F; /* Fondo oscuro para productos */
            padding: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .producto:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .producto img {
            max-width: 100%;
            height: auto;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .producto h2 {
            font-size: 1.4em;
            margin: 15px 0;
            color: #E0E0E0; /* Color del texto ajustado para contraste */
        }
        .producto p {
            font-size: 1em;
            margin: 10px 0;
            color: #B0B0B0; /* Color del texto ajustado para contraste */
        }
        .producto .precio {
            font-size: 1.2em;
            font-weight: bold;
            margin: 10px 0;
            color: #e57373;
        }
        .producto .stock {
            color: #388e3c;
            margin: 5px 0;
        }
        .producto .btn-agregar {
            padding: 12px 25px;
            background-color: #8A2BE2;
            color: #FFF;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
            font-size: 1.1em;
        }
        .producto .btn-agregar:hover {
            background-color: #6A0DAD;
            transform: scale(1.05);
        }
        .producto .cantidad {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .producto .cantidad input {
            padding: 8px;
            font-size: 1em;
            width: 50px;
            text-align: center;
            border-radius: 5px;
            border: 1px solid #ddd;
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
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
</head>
<body>
    <?php include('header.php'); ?>
    <main>
        <section id="banner">
            <?php
            require "funciones/conecta.php";
            $con = conecta();

            // Mostrar una promoción al azar
            $promo_query = "SELECT archivo FROM promociones ORDER BY RAND() LIMIT 1";
            $promo_result = mysqli_query($con, $promo_query);
            if ($promo_row = mysqli_fetch_assoc($promo_result)) {
                $promo_image = $promo_row['archivo'];
                $promo_directory = '../administrador/promociones/';
                echo "<img src='" . $promo_directory . $promo_image . "' alt='Promoción' />";
            }
            ?>
        </section>

        <section id="productos-aleatorios">
            <?php
            // Mostrar seis productos al azar
            $product_query = "SELECT * FROM productos WHERE eliminado = 0 ORDER BY RAND() LIMIT 6";
            $product_result = mysqli_query($con, $product_query);
            while ($producto = mysqli_fetch_assoc($product_result)) {
                $upload_directory = '../administrador/fotos/';
                $nombre_imagen = $producto["archivo"];
                echo "<div class='producto'>";
                echo "<img src='" . $upload_directory . $nombre_imagen . "' alt='{$producto['nombre']}' />";
                echo "<h2>{$producto['nombre']}</h2>";
                echo "<p>Código: {$producto['codigo']}</p>";
                echo "<p>Descripción: {$producto['descripcion']}</p>";
                echo "<p class='precio'>\${$producto['costo']}</p>";
                echo "<p class='stock'>Stock: {$producto['stock']}</p>";
                
                // Mostrar solo si el usuario está logueado
                if (isset($_SESSION['cliente'])) {
                    echo "<div class='cantidad'>
                            <input type='number' id='cantidad_{$producto['id']}' value='1' min='1' max='{$producto['stock']}'>
                            <button class='btn-agregar' onclick='agregarAlCarrito({$producto['id']})'>Agregar al Carrito</button>
                          </div>";
                }
                
                echo "</div>";
            }
            ?>
        </section>
    </main>
    <?php include('footer.php'); ?>

    <script>
        function agregarAlCarrito(id_producto) {
            var cantidad = document.getElementById('cantidad_' + id_producto).value;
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
</body>
</html>
