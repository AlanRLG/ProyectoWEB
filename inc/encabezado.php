<?php
    // Antes de incluirlo, cada página define:
    //   $titulo  -> texto de la pestaña y del encabezado (si no se define $sin_encabezado)
    //   $pagina  -> nombre del enlace del menú que se marca como activo
    if (!isset($pagina)) $pagina = "";
    $rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Equipo 1 - 4CM5">
    <title><?php echo h($titulo); ?> | Tienda IPN</title>

    <link rel="icon" href="img/logos/logo_equipo.png" type="image/png">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="img/logos/logo_equipo.png" alt="Logo del Equipo 1">
                <span class="ms-2 fs-5 fw-bold d-none d-sm-block">Tienda IPN</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Mostrar u ocultar la navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "inicio") echo " activo"; ?>" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "catalogo") echo " activo"; ?>" href="catalogo.php">Catálogo</a></li>
<?php if ($rol == "admin" || $rol == "almacen") { ?>
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "panel") echo " activo"; ?>" href="panel.php">Panel</a></li>
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "producto") echo " activo"; ?>" href="producto_formulario.php">Registrar producto</a></li>
<?php } ?>
<?php if ($rol == "admin") { ?>
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "usuarios") echo " activo"; ?>" href="usuarios.php">Usuarios</a></li>
<?php } ?>
<?php if ($rol == "") { ?>
                    <li class="nav-item"><a class="nav-link<?php if ($pagina == "sesion") echo " activo"; ?>" href="iniciar_sesion.php">Iniciar Sesión</a></li>
<?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="cerrar_sesion.php">Cerrar sesión (<?php echo h($_SESSION["usuario"]); ?>)</a></li>
<?php } ?>
                </ul>
            </div>
        </div>
    </nav>
<?php if (!isset($sin_encabezado)) { ?>

    <header class="encabezado-pagina">
        <div class="container">
            <h1><?php echo h($titulo); ?></h1>
        </div>
    </header>
<?php } ?>
