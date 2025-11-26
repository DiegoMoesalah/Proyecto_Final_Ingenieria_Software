<?php
session_start();
if (isset($_SESSION['nombreUser'])) {
    header("Location: bienvenido.php");
    exit();
}
?>
<html>
<head>
    <title>Formulario de Login</title>
    <style>
        /* Estilos generales */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #1c1c1c;
            font-family: Arial, sans-serif;
        }
        /* Estilos del formulario */
        .login-container {
            background-color: #333333;
            width: 350px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        .login-container h2 {
            color: #f2f2f2;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #555;
            border-radius: 5px;
            font-size: 16px;
            background-color: #222;
            color: #f2f2f2;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #555;
            color: #f2f2f2;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #444;
        }
        #mensaje {
            color: #ff6666;
            font-size: 15px;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        function envia() {
            var correo = $('#correo').val();
            var pass = $('#pass').val();
            if (correo === "" || pass === "") {
                $('#mensaje').html('Faltan campos por llenar');
                setTimeout(function() { $('#mensaje').html(''); }, 5000);
            } else {
                $.ajax({
                    url: 'validaEmpleado.php',
                    type: 'POST',
                    data: {
                        correo: correo,
                        pass: pass
                    },
                    success: function(res) {
                        if (res.trim() == 'existe') {
                            window.location.href = 'bienvenido.php';
                        } else {
                            $('#mensaje').html('Datos incorrectos o el usuario no está activo');
                            setTimeout(function() { $('#mensaje').html(''); }, 5000);
                        }
                    }
                });
            }
        }
    </script>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form name="forma01" method="post" action="recibe.php">
            <input type="text" name="correo" id="correo" placeholder="Escribe tu correo" />
            <input type="password" name="pass" id="pass" placeholder="Escribe tu contraseña" />
            <input onclick="envia(); return false;" type="submit" value="Ingresar" />
            <div id="mensaje"></div>
        </form>
    </div>
</body>
</html>
