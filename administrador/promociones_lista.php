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
    <title>Lista de Promociones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .contenedor {
            width: 80%;
            margin: 50px auto;
        }
        h1 {
            text-align: center;
            color: #004085;
        }
        .tabla {
            width: 100%;
            margin-top: 20px;
        }
        .fila {
            display: flex;
            border-bottom: 1px solid #ddd;
        }
        .fila.header {
            background-color: #004085;
            color: #fff;
        }
        .celda {
            flex: 1;
            padding: 15px;
            text-align: left;
        }
        .celda a {
            color: #004085;
            text-decoration: none;
        }
        .celda a:hover {
            text-decoration: underline;
        }
        .boton {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #004085;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .boton:hover {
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
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        function confirmarEliminacion(id) {
            if (confirm("¿Estás seguro de que deseas eliminar esta promoción?")) {
                $.ajax({
                    url: 'promociones_elimina.php',
                    type: 'POST',
                    data: { id: id },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            alert("Promoción eliminada correctamente.");
                            $("#fila-" + id).remove();
                        } else {
                            alert("Error al eliminar la promoción.");
                        }
                    },
                });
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
    <div class="contenedor">
        <?php
        require "funciones/conecta.php";
        $con = conecta();

        // Consultar promociones activas (no eliminadas)
        $sql = "SELECT * FROM promociones WHERE eliminado = 0";
        $res = $con->query($sql);
        $num = $res->num_rows;

        echo "<h1>Listado de promociones ($num)</h1>";
        echo "<div class='tabla'>";
        echo "<div class='fila header'>
                <div class='celda'>ID</div>
                <div class='celda'>Nombre</div>
                <div class='celda'>Ver detalle</div>
                <div class='celda'>Editar</div>
                <div class='celda'>Eliminar</div>
              </div>";
        
        while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $nombre = $row["nombre"];
            echo "<div class='fila' id='fila-$id'>
                    <div class='celda'>$id</div>
                    <div class='celda'>$nombre</div>
                    <div class='celda'><a href='promociones_detalle.php?id=$id'>Ver detalle</a></div>
                    <div class='celda'><a href='promociones_editar.php?id=$id'>Editar</a></div>
                    <div class='celda'><a href='javascript:void(0);' onclick='confirmarEliminacion($id);'>Eliminar</a></div>
                  </div>";
        }
        echo "</div>";
        echo "<a href='promociones_alta.php' class='boton'>Crear nueva promoción</a>";
        ?>
    </div>
</body>
</html>
