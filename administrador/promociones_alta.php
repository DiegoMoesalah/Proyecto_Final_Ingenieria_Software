<?php
session_start();
if (!isset($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
$nombreUser = $_SESSION['nombreUser'];
?>
<html>
<head>
    <title>Alta de Promociones</title>
    <style>
        #mensaje, #codigomensaje {
            color: #F00;
            font-size: 15px;
            font-weight: bold;
            width: 600px;
            height: 15px;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Menú */
        .menu {
            background-color: #003366;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .menu a {
            color: #fff;
            text-decoration: none;
            padding: 14px 20px;
            display: inline-block;
            font-size: 16px;
        }
        .menu a:hover {
            background-color: #002244;
        }
        .menu span.nombre-usuario {
            font-weight: bold;
            color: #00BFFF;
        }

        /* Contenedor del formulario */
        .contenedor-formulario {
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        .contenedor-formulario h1 {
            color: #003366;
            text-align: center;
        }

        /* Estilos de los campos del formulario */
        .contenedor-formulario input[type="text"],
        .contenedor-formulario input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }

        /* Botón de envío */
        .contenedor-formulario input[type="button"] {
            background-color: #003366;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        .contenedor-formulario input[type="button"]:hover {
            background-color: #002244;
        }

        /* Botón de regresar */
        .btn-regresar {
            display: block;
            background-color: #ff6666;
            color: #fff;
            padding: 14px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .btn-regresar:hover {
            background-color: #cc3333;
        }
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        function enviaDatos() {
            var nombre = $('#nombre').val();
            var archivo = $('#archivo').val();

            if (nombre === "" || archivo === "") {
                $('#mensaje').html('Faltan campos por llenar');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else {
                document.forma01.method = 'post';
                document.forma01.action = 'promociones_salva.php';
                document.forma01.submit();
            }
        }
    </script>
</head>
<body>
    <div class="menu">
        <a href="bienvenido.php">Inicio</a>
        <a href="empleados_lista.php">Empleados</a>
        <a href="productos_lista.php">Productos</a>
        <a href="promociones_lista.php">Promociones</a>
        <a href="pedidos_lista.php">Pedidos</a>
        <span class="nombre-usuario">Bienvenido <?php echo $nombreUser; ?></span>
        <a href="salir.php" style="float:right;">Cerrar sesión</a>
    </div>

    <div class="contenedor-formulario">
        <h1>Alta de Promociones</h1>
        <form name="forma01" method="post" action="promociones_salva.php" enctype="multipart/form-data">
            <input type="text" name="nombre" id="nombre" placeholder="Nombre de la promoción" maxlength="128" required /><br><br>
            <input type="file" name="foto" id="foto" accept="image/*" required /><br><br>
            <input type="button" onclick="enviaDatos();" value="Enviar" />
            <div id="mensaje"></div>
        </form>
        <a href="promociones_lista.php" class="btn-regresar">Regresar al listado</a>
    </div>
</body>
</html>
