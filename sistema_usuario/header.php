

<header>
    <img src="fotos/logo.jpg" alt="Logotipo" style="max-width: 150px; margin: 10px auto; display: block;">
    <nav>
        <!-- Menú para usuarios no logueados -->
        <ul id="menu-before-login" style="list-style: none; padding: 0; margin: 0; text-align: center; display: flex; justify-content: center; align-items: center; <?php echo isset($_SESSION['cliente']) ? 'display: none;' : ''; ?>">
            <li style="display: inline; margin: 0 10px;"><a href="index.php">Home</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="producto.php">Productos</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="contacto_formulario.php">Contacto</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="login.php">Login</a></li>
        </ul>

        <!-- Menú para usuarios logueados -->
        <ul id="menu-after-login" style="list-style: none; padding: 0; margin: 0; text-align: center; display: flex; justify-content: center; align-items: center; <?php echo isset($_SESSION['cliente']) ? '' : 'display: none;'; ?>">
            <li style="display: inline; margin: 0 10px;"><a href="index.php">Home</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="producto.php">Productos</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="contacto_formulario.php">Contacto</a></li>
            <li style="display: inline; margin: 0 10px;"><a href="carrito.php" style="color: #1E90FF; font-weight: bold; transition: color 0.3s ease;">Ver carrito</a></li>
            <!-- Mostrar bienvenido solo si el usuario está logueado -->
            <li style="display: inline; margin: 0 10px; font-weight: bold; color: #8A2BE2;"><span>Bienvenido, <?php echo isset($_SESSION['cliente']) ? $_SESSION['cliente'] : ''; ?></span></li>
            <!-- Enlace Salir en rojo y a la derecha -->
            <li style="display: inline; margin-left: auto;">
                <a href="logout.php" style="color: red; font-weight: bold;">Cerrar sesión</a>
            </li>
        </ul>
    </nav>
</header>
