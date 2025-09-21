<?php
//    session_start();
?>

<html>
<head>
    <link rel="stylesheet" href="estilos/styles.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="imagenes/osoLogo.jpeg" alt="Logo de la empresa" />
        </div>
        <nav id="menu">
            <!-- Menú antes del login -->
            <?php if (isset($_SESSION['usuario'])) { ?>
                <ul class="nav-menu" id="nav-after-login">
                <li><a href="#">Bienvenido <?php echo $_SESSION['usuario']; ?></a></li>    
                <li><a href="http://localhost/Pro-Internet/Proyecto/">Home</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/productos.php">Productos</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/contacto.php">Contacto</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/carrito.php">Ver carrito</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/salir.php">Salir</a></li>
                   
                </ul>
            <?php } else { ?>
                <!-- Menú antes del login -->
                <ul class="nav-menu" id="nav-before-login">
                    <li><a href="http://localhost/Pro-Internet/Proyecto/">Home</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/productos.php">Productos</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/contacto.php">Contacto</a></li>
                    <li><a href="http://localhost/Pro-Internet/Proyecto/login.php">Login</a></li>
                </ul>
            <?php } ?>
        </nav>
    </header>
</body>
</html>
