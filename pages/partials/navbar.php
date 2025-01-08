<?php

$request_uri_parts = explode('/', $_SERVER['REQUEST_URI']);
$url_actual = isset($request_uri_parts[3]) ? $request_uri_parts[3] : '';
$name = isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : 'Usuario';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<nav class="navbar navbar-light navbar-expand-sm fixed-top" style="background-color: #b2d1e7;">
    <div class="container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#Navbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="#"><img src="../../assets/images/logo.svg" height="45" alt="Logo"></a>
        <div class="collapse navbar-collapse" id="Navbar">
            <ul class="navbar-nav mr-auto">
                <?php if ($role === "admin") { ?>
                    <li class="nav-item active pr-5" style="font-size: 18px;">
                        <span class="nav-link font-weight-bold text-dark">
                            <a class="nav-link" href="../admin"><?php echo $name; ?></a>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($url_actual === 'usuarios') ? 'active' : ''; ?>" href="../usuarios">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($url_actual === 'servicios') ? 'active' : ''; ?>" href="../servicios">Servicios</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item active pr-5" style="font-size: 18px;">
                        <span class="nav-link font-weight-bold text-dark"><?php echo $name; ?></span>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($url_actual === 'ventas') ? 'active' : ''; ?>" href="../ventas">Ventas</a>
                </li>
            </ul>
            <span class="navbar-text">
                <a href="../login/logout.php" class="openModal">
                    <i class="fa fa-sign-in"></i> Cerrar Sesión
                </a>
            </span>
        </div>
    </div>
</nav>