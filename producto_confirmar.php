<?php
    require("inc/sesion.php");
    require("inc/validar.php");
    requiere_rol(array("admin", "almacen"));

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: producto_formulario.php");
        exit;
    }

    $d = array(
        "modo" => ($_POST["modo"] == "editar") ? "editar" : "alta",
        "codigo" => strtoupper(trim($_POST["codigo"])),
        "nombre" => trim($_POST["nombre"]),
        "categoria" => $_POST["categoria"],
        "precio" => trim($_POST["precio"]),
        "existencias" => trim($_POST["existencias"]),
        "descripcion" => trim($_POST["descripcion"]),
        "imagen" => trim($_POST["imagen_actual"])
    );

    // Imagen: si se eligió un archivo, se sube a img/productos/ y solo se guarda su nombre
    $errores = array();
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == UPLOAD_ERR_OK) {
        $nombre_imagen = preg_replace('/[^A-Za-z0-9._-]/', "_", basename($_FILES["imagen"]["name"]));
        if (!preg_match('/\.(jpg|jpeg|png|svg|webp)$/i', $nombre_imagen)) {
            $d["imagen"] = "";   // validar_producto() avisará que la imagen no es válida
        } elseif (!move_uploaded_file($_FILES["imagen"]["tmp_name"], "img/productos/" . $nombre_imagen)) {
            $errores[] = "No se pudo subir la imagen. Revisa que la carpeta img/productos tenga permiso de escritura.";
        } else {
            $d["imagen"] = $nombre_imagen;
        }
    }

    $errores = array_merge($errores, validar_producto($d));

    if ($d["modo"] == "alta" && count($errores) == 0) {
        $sql = "SELECT codigo FROM productos WHERE codigo = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "s", $d["codigo"]);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);
        if (mysqli_stmt_num_rows($consulta) > 0) $errores[] = "Ya existe un producto con el código " . $d["codigo"] . ".";
        mysqli_stmt_close($consulta);
    }

    // Campos ocultos para pasar los datos al siguiente paso (Aceptar) o de regreso al formulario (Modificar)
    $ocultos = "";
    foreach (array("modo", "codigo", "nombre", "categoria", "precio", "existencias", "descripcion") as $campo) {
        $ocultos .= '<input type="hidden" name="' . $campo . '" value="' . h($d[$campo]) . '">' . "\n";
    }
    $ocultos .= '<input type="hidden" name="imagen_actual" value="' . h($d["imagen"]) . '">' . "\n";

    $titulo = "Confirmar datos del producto";
    $pagina = "producto";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section id="resultado" class="panel-formulario">
<?php if (count($errores) > 0) { ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>No se pudo continuar:</strong>
                        <ul class="mb-0">
<?php foreach ($errores as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <form action="producto_formulario.php" method="post">
                        <?php echo $ocultos; ?>
                        <button type="submit" class="btn btn-guinda px-4">Modificar</button>
                    </form>
<?php } else { ?>
                    <h2 class="mb-3">Hola “<?php echo h($_SESSION["usuario"]); ?>”, el producto que estás <?php echo ($d["modo"] == "editar") ? "modificando" : "registrando"; ?> es:</h2>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-4">
                            <tbody>
                                <tr><th scope="row" class="w-50">Código</th><td><?php echo h($d["codigo"]); ?></td></tr>
                                <tr><th scope="row">Nombre</th><td><?php echo h($d["nombre"]); ?></td></tr>
                                <tr><th scope="row">Categoría</th><td><?php echo h($d["categoria"]); ?></td></tr>
                                <tr><th scope="row">Precio</th><td>$<?php echo number_format($d["precio"], 2); ?></td></tr>
                                <tr><th scope="row">Existencias</th><td><?php echo h($d["existencias"]); ?></td></tr>
                                <tr><th scope="row">Descripción</th><td><?php echo h($d["descripcion"]); ?></td></tr>
                                <tr><th scope="row">Imagen</th><td><?php echo h($d["imagen"]); ?></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <form action="producto_guardar.php" method="post">
                            <?php echo $ocultos; ?>
                            <button type="submit" class="btn btn-guinda px-4">Aceptar</button>
                        </form>
                        <form action="producto_formulario.php" method="post">
                            <?php echo $ocultos; ?>
                            <button type="submit" class="btn btn-outline-secondary px-4">Modificar</button>
                        </form>
                    </div>
<?php } ?>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
