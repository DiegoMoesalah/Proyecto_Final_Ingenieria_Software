<?php
session_start(); // Inicia la sesión para verificar si el usuario está logueado
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <link rel="stylesheet" href="styles.css">
    <style>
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
        }
        .producto-detalle {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .producto-detalle img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: cover;
        }
        .producto-detalle h2 {
            font-size: 2em;
            margin: 20px 0;
        }
        .producto-detalle p {
            font-size: 1.2em;
            margin: 10px 0;
        }
        .producto-detalle .precio {
            font-size: 1.5em;
            margin: 10px 0;
        }
        .producto-detalle .boton-regresar {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .producto-detalle .boton-regresar:hover {
            background-color: #555;
        }
        .producto-detalle .btn-agregar {
            padding: 12px 25px;
            background-color: #8A2BE2;
            color: #FFF;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .producto-detalle .btn-agregar:hover {
            background-color: #6A0DAD;
        }
        .producto-detalle .cantidad-container {
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .producto-detalle input[type="number"] {
            padding: 10px;
            width: 80px;
            font-size: 1.1em;
            border: 2px solid #8A2BE2;
            border-radius: 5px;
            background-color: white;
            color: black;
            text-align: center;
        }
        .producto-detalle input[type="number"]:focus {
            border-color: #6A0DAD;
            outline: none;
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
</head>
<body>
    <?php include('header.php'); ?>

    <main>
        <section class="producto-detalle">
            <?php
            require "funciones/conecta.php";
            $con = conecta();

            $id = $_GET['id'];
            $sql = "SELECT * FROM productos WHERE id = $id AND eliminado = 0";
            $res = $con->query($sql);
            if ($row = $res->fetch_assoc()) {
                $nombre = $row["nombre"];
                $codigo = $row["codigo"];
                $descripcion = $row["descripcion"];
                $costo = $row["costo"];
                $stock = $row["stock"];
                $upload_directory = '../administrador/fotos/';
                $nombre_imagen = $row["archivo"];

                echo "<img src='" . $upload_directory . $nombre_imagen . "' alt='$nombre'>";
                echo "<h2>$nombre</h2>";
                echo "<p>Código: $codigo</p>";
                echo "<p>Descripción: $descripcion</p>";
                echo "<p class='precio'>Precio: \$$costo</p>";
                echo "<p>Stock: $stock</p>";

                // Mostrar el botón solo si hay cliente logueado
                if (isset($_SESSION['cliente'])) {
                    echo "<div class='cantidad-container'>
                    <input type='number' id='cantidad_{$row['id']}' value='1' min='1' max='{$row['stock']}'>
                    <button class='btn-agregar' onclick='agregarAlCarrito({$row['id']})'>Agregar al Carrito</button>
                  </div>";
            
                }
                echo "<a href='producto.php' class='boton-regresar'>Regresar</a>";
            } else {
                echo "<p>Producto no encontrado.</p>";
                echo "<a href='producto.php' class='boton-regresar'>Regresar</a>";
            }
            ?>
        </section>
    </main>

    <?php include('footer.php'); ?>
</body>
</html>
