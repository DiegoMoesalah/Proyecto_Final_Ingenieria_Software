<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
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
        footer {
            background-color: #1F1F1F;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
        footer p {
            margin: 5px 0;
        }
        /* Formulario de contacto */
        #form-contacto {
            max-width: 600px;
            margin: 0 auto;
            background-color: #1F1F1F;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
        }

        #form-contacto label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        #form-contacto input,
        #form-contacto textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #1F1F1F;
            color: #E0E0E0;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }

        #form-contacto input:focus,
        #form-contacto textarea:focus {
            border-color: #8A2BE2;
        }

        #form-contacto button {
            width: 100%;
            padding: 10px 20px;
            background-color: #8A2BE2;
            color: #FFF;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            text-transform: uppercase;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        #form-contacto button:hover {
            background-color: #6A0DAD;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        /* Estilo para el mensaje de éxito/error */
        .mensaje {
            text-align: center;
            margin-top: 30px;  /* Espacio adicional */
            padding: 15px;
            background-color: #333;
            color: #FFF;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .mensaje.exito {
            background-color: #4CAF50; /* Color verde para éxito */
        }

        .mensaje.error {
            background-color: #F44336; /* Color rojo para error */
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include('header.php'); ?>

    <!-- Contenido principal -->
    <main>
        <h1>Contacto</h1>

        <!-- Mostrar mensaje de éxito o error -->
        <?php
        if (isset($_SESSION['mensaje'])) {
            // Determinamos el tipo de mensaje (éxito o error) y asignamos la clase correspondiente
            $mensaje_class = strpos($_SESSION['mensaje'], 'correctamente') !== false ? 'exito' : 'error';
            echo '<div class="mensaje ' . $mensaje_class . '">' . $_SESSION['mensaje'] . '</div>';
            // Limpiar mensaje después de mostrarlo
            unset($_SESSION['mensaje']);
        }
        ?>

        <form action="contacto_envia.php" method="POST" id="form-contacto">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" required>

            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="5" required></textarea>

            <button type="submit">Enviar</button>
        </form>
    </main>

    <!-- Footer -->
    <?php include('footer.php'); ?>
</body>
</html>
