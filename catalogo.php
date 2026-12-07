<?php
    require("inc/sesion.php");
    $titulo = "Catálogo de productos";
    $pagina = "catalogo";
    require("inc/encabezado.php");

    // Los productos se leen de la base de datos, agrupados por categoría
    $resultado = mysqli_query($conexion, "SELECT codigo, nombre, categoria, precio, existencias, descripcion, imagen
        FROM productos ORDER BY FIELD(categoria, 'Ropa', 'Accesorios', 'Coleccionables', 'Papelería'), categoria, codigo");
    $categoria_actual = "";
    $contador = 0;
?>

    <main class="container pb-4">
<?php while ($p = mysqli_fetch_assoc($resultado)) { ?>
<?php if ($p["categoria"] != $categoria_actual) { ?>
<?php if ($categoria_actual != "") { ?>
            </div>
        </section>

<?php } ?>
<?php $categoria_actual = $p["categoria"]; $contador++; ?>
        <section id="categoria-<?php echo $contador; ?>" class="mb-5">
            <h2 class="mb-3"><?php echo h($categoria_actual); ?></h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">

<?php } ?>
                <div class="col">
                    <article class="card tarjeta-producto">
                        <img src="img/productos/<?php echo h($p["imagen"]); ?>" class="card-img-top" alt="<?php echo h($p["nombre"]); ?>" width="600" height="600" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <p class="codigo-producto mb-1"><?php echo h($p["codigo"]); ?></p>
                            <h3 class="h6 card-title"><?php echo h($p["nombre"]); ?></h3>
                            <p class="card-text small flex-grow-1"><?php echo h($p["descripcion"]); ?></p>
                            <p class="precio-producto mb-1">$<?php echo number_format($p["precio"], 2); ?></p>
                            <p class="mb-0">
<?php if ($p["existencias"] == 0) { ?>
                                <span class="badge text-bg-secondary">Agotado</span>
<?php } elseif ($p["existencias"] < $limite_bajo) { ?>
                                <span class="badge text-bg-danger"><?php echo $p["existencias"]; ?> en existencia</span>
<?php } else { ?>
                                <span class="badge text-bg-success"><?php echo $p["existencias"]; ?> en existencia</span>
<?php } ?>
                            </p>
                        </div>
                    </article>
                </div>

<?php } ?>
<?php if ($categoria_actual != "") { ?>
            </div>
        </section>
<?php } else { ?>
        <p class="text-muted">Todavía no hay productos registrados.</p>
<?php } ?>

    </main>

<?php require("inc/pie.php"); ?>
