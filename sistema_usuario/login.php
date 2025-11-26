<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Plataforma de Pedidos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #E0E0E0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #1F1F1F;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255,255,255,0.2);
            width: 300px;
            text-align: center;
        }
        .login-container h1 {
            color: #8A2BE2; /* Color morado */
            margin-bottom: 20px;
        }
        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #333;
            color: #FFF;
            box-sizing: border-box; /* Asegurar que el padding no cause desplazamiento */
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #8A2BE2; /* Color morado */
            color: #FFF;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .login-container button:hover {
            background-color: #6A0DAD; /* Tono más oscuro de morado */
        }
        .login-container p {
            color: #8A2BE2; /* Color morado */
        }
        .login-container .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #8A2BE2; /* Color morado */
            color: #FFF;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .login-container .back-button:hover {
            background-color: #6A0DAD; /* Tono más oscuro de morado */
        }
        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
    <script>
        function hideErrorMessage() {
            const errorMessage = document.getElementById('error-message');
            if (errorMessage) {
                setTimeout(() => {
                    errorMessage.style.display = 'none';
                }, 3000); // Ocultar después de 5 segundos
            }
        }
        window.onload = hideErrorMessage;
    </script>
</head>
<body>
    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <form action="login.php" method="post">
            <input type="text" name="correo" placeholder="Correo" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
        <a href="index.php" class="back-button">Regresar</a>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            require "funciones/conecta.php";
            $con = conecta();

            if (session_status() == PHP_SESSION_NONE) {
                session_start(); // Solo iniciar la sesión si no está ya iniciada
            }

            $correo = $con->real_escape_string($_POST["correo"]);
            $pass = $con->real_escape_string($_POST["pass"]);  // No se encripta la contraseña

            // Consulta con la validación del campo "eliminado"
            $sql = "SELECT * FROM clientes WHERE correo='$correo' AND pass='$pass' AND eliminado=0";
            $res = $con->query($sql);

            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                // Guardar en la sesión los datos del cliente
                $_SESSION['cliente'] = $row['nombre'] . ' ' . $row['apellidos'];
                $_SESSION['cliente_id'] = $row['id'];
                header("Location: index.php");
                exit();
            } else {
                echo "<p class='error-message' id='error-message'>Correo o contraseña incorrectos, o cuenta eliminada.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
