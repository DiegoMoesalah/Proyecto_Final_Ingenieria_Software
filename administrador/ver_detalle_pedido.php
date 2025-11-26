<?php
session_start();
if (!isset($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
$nombreUser = $_SESSION['nombreUser'];
require "funciones/conecta.php";
$con = conecta();

$pedido_id = $_GET['id'];

// Obtener los detalles del pedido
$sql = "SELECT pp.*, p.nombre, p.costo
        FROM pedidos_productos pp
        JOIN productos p ON pp.id_producto = p.id
        WHERE pp.id_pedido = $pedido_id";
$res = $con->query($sql);

// Obtener información del pedido
$sql_pedido = "SELECT * FROM pedidos WHERE id = $pedido_id";
$res_pedido = $con->query($sql_pedido);
$pedido = $res_pedido->fetch_assoc();
$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Pedido</title>
    <style>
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
        /* Contenedor del contenido */
        .container {
            width: 80%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        .container h1 {
            color: #003366;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Estilos de la tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #003366;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:nth-child(odd) {
            background-color: #e6e6e6;
        }
        tr:hover {
            background-color: #ddd;
        }
        .button {
            background-color: #00BFFF; /* Azul claro */
            color: #fff;
            padding: 10px 20px;
            font-size: 1.2em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #0080FF; /* Un poco más oscuro al pasar el ratón */
        }

        /* Centrar el botón */
        .button-container {
            text-align: center;
            margin-top: 20px;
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
    <div class="container">
        <h1>Detalle del Pedido ID: <?php echo $pedido_id; ?></h1>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Costo</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($producto = $res->fetch_assoc()) : ?>
                    <?php $subtotal = $producto['cantidad'] * $producto['costo']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                        <td><?php echo $producto['nombre']; ?></td>
                        <td><?php echo $producto['cantidad']; ?></td>
                        <td>$<?php echo number_format($producto['costo'], 2); ?></td>
                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <h2>Total del Pedido: $<?php echo number_format($total, 2); ?></h2>
        <div class="button-container">
            <a href="pedidos_lista.php" class="button">Volver</a>
        </div>
    </div>
</body>
</html>
