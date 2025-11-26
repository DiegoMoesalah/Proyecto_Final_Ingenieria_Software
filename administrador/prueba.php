<html>
<head>
    <title>Lista de Empleados</title>
    <style>
        .tabla {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        .fila {
            display: table-row;
        }
        .celda {
            display: table-cell;
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .encabezado {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .celda a {
            text-decoration: none;
        }
        .nuevo-registro {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #004085;
            text-decoration: none;
            border: 1px solid #004085;
            border-radius: 10px;
        }
        .nuevo-registro:hover {
            background-color: #002752;
        }
        h1 {
            text-align: center;
        }
    </style>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        function confirmarEliminacion(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                $.ajax({
                    url: 'empleados_elimina.php', type: 'POST', data: { id: id },
                    success: function(response) {
                        alert("Empleado eliminado correctamente.");
                        window.location.reload();
                    },
                });
            }
        }
    </script>
</head>
<body>
    <?php
    require "funciones/conecta.php";
    $con = conecta();

    $sql = "SELECT * FROM empleados WHERE eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;

    echo "<h1>Listado de empleados ($num)</h1>";
    echo "<div class='tabla'>";
    echo "<div class='fila encabezado'>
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
    echo "<br><a href=\"empleados_alta.php\" class=\"nuevo-registro\">Crear nuevo registro</a>";
    ?>
</body>
</html>
