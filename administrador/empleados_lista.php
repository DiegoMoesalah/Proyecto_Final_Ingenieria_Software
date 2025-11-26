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
    <title>Lista de Empleados</title>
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
            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                $.ajax({
                    url: 'empleados_elimina.php',
                    type: 'POST',
                    data: { id: id },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            alert("Empleado eliminado correctamente.");
                            $("#fila-" + id).remove();
                        } else {
                            alert("Error al eliminar el empleado.");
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

        $sql = "SELECT * FROM empleados WHERE eliminado = 0";
        $res = $con->query($sql);
        $num = $res->num_rows;

        echo "<h1>Listado de empleados ($num)</h1>";
        echo "<div class='tabla'>";
        echo "<div class='fila header'>
                <div class='celda'>ID</div>
                <div class='celda'>Nombre completo</div>
                <div class='celda'>Correo</div>
                <div class='celda'>Rol</div>
                <div class='celda'>Ver detalle</div>
                <div class='celda'>Editar</div>
                <div class='celda'>Eliminar</div>
              </div>";
        
        while ($row = $res->fetch_array()) {
            $id = $row["id"];
            $nombre_completo = $row["nombre"] . " " . $row["apellidos"];
            $correo = $row["correo"];
            $rol = $row["rol"] == 1 ? "Gerente" : "Ejecutivo";
            echo "<div class='fila'>
                    <div class='celda'>$id</div>
                    <div class='celda'>$nombre_completo</div>
                    <div class='celda'>$correo</div>
                    <div class='celda'>$rol</div>
                    <div class='celda'><a href='empleados_detalle.php?id=$id'>Ver detalle</a></div>
                    <div class='celda'><a href='empleados_editar.php?id=$id'>Editar</a></div>
                    <div class='celda'><a href='javascript:void(0);' onclick='confirmarEliminacion($id);'>Eliminar</a></div>
                  </div>";
        }
        echo "</div>";
        echo "<a href='empleados_alta.php' class='boton'>Crear nuevo registro</a>";
        ?>
    </div>
</body>
</html>
