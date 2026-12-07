<?php
    require("inc/sesion.php");
    requiere_rol(array("admin", "almacen"));

    $es_admin = ($_SESSION["rol"] == "admin");

    $mensajes = array(
        "prod_eliminado" => array("success", "El producto fue eliminado."),
        "prod_error" => array("danger", "No se pudo eliminar el producto."),
        "usr_eliminado" => array("success", "El usuario fue eliminado."),
        "usr_error" => array("danger", "No se pudo eliminar el usuario.")
    );
    $msg = (isset($_GET["msg"]) && isset($mensajes[$_GET["msg"]])) ? $mensajes[$_GET["msg"]] : null;

    // Indicadores calculados con lo que hay en la base de datos
    $sql = "SELECT COUNT(*), COALESCE(SUM(existencias), 0), COALESCE(SUM(precio * existencias), 0),
                   COALESCE(SUM(existencias < " . (int)$limite_bajo . "), 0) FROM productos";
    $fila = mysqli_fetch_row(mysqli_query($conexion, $sql));
    $total_productos = $fila[0];
    $total_piezas = $fila[1];
    $monto_invertido = $fila[2];
    $total_bajos = $fila[3];

    if ($es_admin) {
        $productos = mysqli_query($conexion, "SELECT * FROM productos ORDER BY codigo");
    } else {
        $productos = mysqli_query($conexion, "SELECT * FROM productos WHERE existencias < " . (int)$limite_bajo . " ORDER BY existencias, codigo");
    }

    $titulo = $es_admin ? "Panel del administrador" : "Panel del encargado de almacén";
    $pagina = "panel";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <p class="lead">Hola, <strong><?php echo h($_SESSION["usuario"]); ?></strong>.</p>

<?php if ($msg) { ?>
        <div class="alert alert-<?php echo $msg[0]; ?>" role="status"><?php echo h($msg[1]); ?></div>
<?php } ?>

<?php if ($es_admin) { ?>
        <section id="resumen" class="mb-4">
            <h2 class="mb-3">Indicadores</h2>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="card tarjeta-indicador">
                        <div class="card-body">
                            <p class="etiqueta-indicador mb-1">Cantidad de productos</p>
                            <p class="valor-indicador mb-0"><?php echo $total_productos; ?></p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="card tarjeta-indicador acento-azul">
                        <div class="card-body">
                            <p class="etiqueta-indicador mb-1">Piezas totales</p>
                            <p class="valor-indicador mb-0"><?php echo number_format($total_piezas); ?></p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="card tarjeta-indicador acento-dorado">
                        <div class="card-body">
                            <p class="etiqueta-indicador mb-1">Monto invertido</p>
                            <p class="valor-indicador mb-0">$<?php echo number_format($monto_invertido, 2); ?></p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="card tarjeta-indicador acento-roja">
                        <div class="card-body">
                            <p class="etiqueta-indicador mb-1">Existencias bajas</p>
                            <p class="valor-indicador mb-0"><?php echo $total_bajos; ?></p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="tabla-general" class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="mb-0">Inventario general</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="producto_formulario.php" class="btn btn-guinda">Registrar producto</a>
                    <a href="usuarios.php" class="btn btn-outline-secondary">Administrar usuarios</a>
                </div>
            </div>
<?php } else { ?>
        <section id="bajas" class="mb-5">
            <h2 class="mb-3">Productos con existencias bajas (<?php echo $total_bajos; ?>)</h2>
<?php } ?>

            <div class="table-responsive shadow-sm rounded bg-white">
                <table class="table table-striped table-hover align-middle mb-0 tabla-inventario">
                    <caption class="px-3 pb-3"><?php echo $es_admin ? "Inventario general y existencias." : "Productos con menos de " . $limite_bajo . " piezas."; ?></caption>
                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Categoría</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col" class="text-center">Existencias</th>
                            <th scope="col" class="text-end">Valor en almacén</th>
                            <th scope="col" class="text-center">Estado</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
<?php while ($p = mysqli_fetch_assoc($productos)) { ?>
                        <tr<?php if ($p["existencias"] < $limite_bajo) echo ' class="fila-existencia-baja"'; ?>>
                            <th scope="row" class="codigo-producto"><?php echo h($p["codigo"]); ?></th>
                            <td><?php echo h($p["nombre"]); ?></td>
                            <td><?php echo h($p["categoria"]); ?></td>
                            <td class="text-end">$<?php echo number_format($p["precio"], 2); ?></td>
                            <td class="text-center"><?php echo $p["existencias"]; ?></td>
                            <td class="text-end">$<?php echo number_format($p["precio"] * $p["existencias"], 2); ?></td>
                            <td class="text-center">
<?php if ($p["existencias"] < $limite_bajo) { ?>
                                <span class="badge text-bg-danger">Existencia baja</span>
<?php } else { ?>
                                <span class="badge text-bg-success">Disponible</span>
<?php } ?>
                            </td>
                            <td class="text-center text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="producto_formulario.php?codigo=<?php echo urlencode($p["codigo"]); ?>">Modificar</a>
<?php if ($es_admin) { ?>
                                <form action="producto_eliminar.php" method="post" class="d-inline"
                                    onsubmit="return confirm('¿Eliminar el producto <?php echo h($p["codigo"]); ?>?');">
                                    <input type="hidden" name="codigo" value="<?php echo h($p["codigo"]); ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
<?php } ?>
                            </td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
<?php if (!$es_admin && $total_bajos == 0) { ?>
            <p class="text-muted mt-3">No hay productos con existencias bajas.</p>
<?php } ?>
        </section>

<?php if (!$es_admin) { ?>
        <section id="alta-producto" class="panel-formulario">
            <h2 class="mb-3">Registrar producto</h2>
<?php
    $p = array("modo" => "alta", "codigo" => "", "nombre" => "", "categoria" => "", "precio" => "",
               "existencias" => "", "descripcion" => "", "imagen_actual" => "");
    require("inc/form_producto.php");
?>
        </section>
<?php } ?>

    </main>

<?php require("inc/pie.php"); ?>
