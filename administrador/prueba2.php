<html>
<head>
    <title>Detalle del Empleado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }
        .detalle {
            width: 50%;
            margin: 50px auto;
            background-color: #add8e6;
            padding: 20px;
            border-radius: 40px;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.3);
        }
        .detalle h2 {
            text-align: center;
            color: #333;
        }
        .detalle p {
            font-size: 20px;
            color: #333;
            line-height: 1.6;
        }
        .boton-regresar {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #004085;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
        }
        .boton-regresar:hover {
            background-color: #002752;
        }
    </style>
</head>
<body>
    <?php
    require "funciones/conecta.php";
    $con = conecta();

    $id = $_GET['id'];
    $sql = "SELECT * FROM empleados WHERE id = $id";
    $res = $con->query($sql);
    $row = $res->fetch_array();

    $nombre_completo = $row["nombre"] . " " . $row["apellidos"];
    $correo = $row["correo"];
    $rol = $row["rol"] == 1 ? "Gerente" : "Ejecutivo";

    echo "<div class='detalle'>";
    echo "<h2>Detalle del Empleado</h2>";
    echo "<p><strong>Nombre:</strong> $nombre_completo</p>";
    echo "<p><strong>Correo:</strong> $correo</p>";
    echo "<p><strong>Rol:</strong> $rol</p>";
    echo "<a href='empleados_lista.php' class='boton-regresar'>Regresar</a>";
    echo "</div>";
    ?>
</body>
</html>
