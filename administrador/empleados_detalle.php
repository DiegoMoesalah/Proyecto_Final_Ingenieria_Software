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
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .menu {
            background-color: #003366;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
    </style>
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
    $row = $res->fetch_array();

    $nombre_completo = $row["nombre"] . " " . $row["apellidos"];
    $correo = $row["correo"];
    $rol = $row["rol"] == 1 ? "Gerente" : "Ejecutivo";
    $upload_directory = 'fotos/';
    $nombre_imagen = $row["archivo"];

    echo "<div class='detalle'>";
    echo "<h2>Detalle del Empleado</h2>";
    echo "<p><strong>Nombre:</strong> $nombre_completo</p>";
    echo "<p><strong>Correo:</strong> $correo</p>";
    echo "<p><strong>Rol:</strong> $rol</p>";
    echo "<p><strong>Foto:</strong></p>";
        if (!empty($nombre_imagen) && file_exists($upload_directory . $nombre_imagen)) {
            echo "<img src='" . $upload_directory . $nombre_imagen . "' alt='Foto del empleado' style='max-width: 200px;'/>";
        } else {
            echo "<p>No hay foto disponible.</p>";
        }
    echo "<a href='empleados_lista.php' class='boton-regresar'>Regresar</a>";
    echo "</div>";
    ?>
</body>
</html>
