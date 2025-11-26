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
    <title>Edición de empleados</title>
    <style>
        #mensaje, #mensajeCorreo {
            color: #F00;
            font-size: 15px;
            font-weight: bold;
            width: 600px;
            height: 15px;
            margin-top: 10px;
        }

        /* Estilos generales */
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
        .contenedor-formulario input[type="password"],
        .contenedor-formulario select,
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
        .contenedor-formulario input[type="submit"] {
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
        .contenedor-formulario input[type="submit"]:hover {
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
        var correoValido = true;

        $(document).ready(function() {
            $("#formEditar").submit(function(event) {
                event.preventDefault();
                enviaDatos();
            });
            $("#correo").blur(function() {
                validaCorreo();
            });
        });

        function enviaDatos() {
            var nombre = $('#nombre').val();
            var apellidos = $('#apellidos').val();
            var correo = $('#correo').val();
            var rol = $('#rol').val();
            if (nombre === "" || apellidos === "" || correo === "" || rol === "0") {
                $('#mensaje').html('Faltan campos por llenar');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else if (!correoValido) {
                $('#mensaje').html('El correo ya existe. No se puede enviar el formulario.');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else {
                var formData = new FormData($("#formEditar")[0]);
                $.ajax({
                    url: 'empleados_actualiza.php',
                    type: 'post',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        window.location.href = "empleados_lista.php";
                    }
                });
            }
        }

        function validaCorreo() {
            var correo = $('#correo').val();
            $.ajax({
                url: 'valida_correo.php',
                type: 'post',
                data: { correo: correo, id: $('#id').val() },
                success: function(response) {
                    if (response === 'existe') {
                        $('#mensaje').html('El correo ' + correo + ' ya existe.');
                        correoValido = false;
                        setTimeout(function() { $('#mensaje').html(''); }, 5000);
                    } else {
                        correoValido = true;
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
    $sql = "SELECT * FROM empleados WHERE id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_assoc();
    ?>
    
    <div class="contenedor-formulario">
        <h1>Edición de empleados</h1>
        <form id="formEditar" name="formEditar" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" value="<?php echo $row['id']; ?>"/>
            <input type="text" name="nombre" id="nombre" value="<?php echo $row['nombre']; ?>" placeholder="Escribe tu nombre"/><br>
            <input type="text" name="apellidos" id="apellidos" value="<?php echo $row['apellidos']; ?>" placeholder="Escribe tus apellidos"/><br>
            <input type="text" name="correo" id="correo" value="<?php echo $row['correo']; ?>" placeholder="Escribe tu correo"/><br>
            <input type="password" name="pass" id="pass" placeholder="Escribe tu password (opcional)"/><br>
            <select name="rol" id="rol">
                <option value="0">Selecciona</option>
                <option value="1" <?php if ($row['rol'] == 1) echo 'selected'; ?>>Gerente</option>
                <option value="2" <?php if ($row['rol'] == 2) echo 'selected'; ?>>Ejecutivo</option>
            </select><br><br>
            <input type="file" name="foto" id="foto" accept="image/*"/><br><br>
            <input type="submit" value="Guardar cambios"/>
            <div id="mensaje"></div>
            <div id="mensajeCorreo"></div>
        </form>
        <a href="empleados_lista.php" class="btn-regresar">Regresar al listado</a>
    </div>
</body>
</html>
