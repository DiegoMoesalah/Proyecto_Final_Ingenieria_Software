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
    <title>Edición de productos</title>
    <style>
        #mensaje {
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
        .contenedor-formulario input[type="number"],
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
        var codigoValido = true;

        function enviaDatos() {
            var nombre = $('#nombre').val();
            var codigo = $('#codigo').val();
            var descripcion = $('#descripcion').val();
            var costo = $('#costo').val();
            var stock = $('#stock').val();
            var foto = $('#foto').val();

            if (nombre === "" || codigo === "" || descripcion === "" || costo === "" || stock === "") {
                $('#mensaje').html('Faltan campos por llenar');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else if (!codigoValido) {
                $('#mensaje').html('El código ya existe. No se puede enviar el formulario.');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else {
                document.formEditar.method = 'post';
                document.formEditar.action = 'productos_actualiza.php';
                document.formEditar.submit();
            }
        }

        function validaCodigo() {
            var codigo = $('#codigo').val();
            $.ajax({
                url: 'valida_codigo.php',
                type: 'post',
                data: { codigo: codigo, id: $('#id').val() },
                success: function(response) {
                    if (response === 'existe') {
                        $('#mensaje').html('El código ' + codigo + ' ya existe.');
                        codigoValido = false;
                        setTimeout(function() { $('#mensaje').html(''); }, 5000);
                    } else {
                        codigoValido = true;
                        $('#mensaje').html('');
                    }
                }
            });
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

    <?php
    require "funciones/conecta.php";
    $con = conecta();
    $id = $_GET['id'];
    $sql = "SELECT * FROM productos WHERE id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_assoc();
    ?>
    
    <div class="contenedor-formulario">
        <h1>Edición de productos</h1>
        <form name="formEditar" method="post" action="productos_actualiza.php" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" value="<?php echo $row['id']; ?>"/>
            <input type="text" name="nombre" id="nombre" value="<?php echo $row['nombre']; ?>" placeholder="Nombre del producto"/><br>
            <input type="text" onblur="validaCodigo();" name="codigo" id="codigo" value="<?php echo $row['codigo']; ?>" placeholder="Código del producto"/><br><br>
            <div id="mensaje"></div>
            <input type="text" name="descripcion" id="descripcion" value="<?php echo $row['descripcion']; ?>" placeholder="Descripción"/><br>
            <input type="number" name="costo" id="costo" value="<?php echo $row['costo']; ?>" placeholder="Costo"/><br>
            <input type="number" name="stock" id="stock" value="<?php echo $row['stock']; ?>" placeholder="Stock"/><br>
            <input type="file" name="foto" id="foto" accept="image/*"/><br><br>
            <input type="button" onclick="enviaDatos();" value="Guardar cambios"/>
        </form>
        <a href="productos_lista.php" class="btn-regresar">Regresar al listado</a>
    </div>
</body>
</html>
