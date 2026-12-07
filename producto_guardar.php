<?php
    require("inc/sesion.php");
    require("inc/validar.php");
    requiere_rol(array("admin", "almacen"));

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: panel.php");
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

    $errores = validar_producto($d);
    $mensaje = "";

    if (count($errores) == 0) {
        if ($d["modo"] == "alta") {
            $sql = "INSERT INTO productos (codigo, nombre, categoria, precio, existencias, descripcion, imagen)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $consulta = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($consulta, "sssdiss", $d["codigo"], $d["nombre"], $d["categoria"],
                $d["precio"], $d["existencias"], $d["descripcion"], $d["imagen"]);
        } else {
            $sql = "UPDATE productos SET nombre = ?, categoria = ?, precio = ?, existencias = ?, descripcion = ?, imagen = ?
                    WHERE codigo = ?";
            $consulta = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($consulta, "ssdisss", $d["nombre"], $d["categoria"], $d["precio"],
                $d["existencias"], $d["descripcion"], $d["imagen"], $d["codigo"]);
        }
        if (mysqli_stmt_execute($consulta)) {
            $mensaje = "Tus datos fueron guardados correctamente.";
        } else {
            $errores[] = "No se pudo guardar el producto (¿el código ya existe?).";
        }
        mysqli_stmt_close($consulta);
    }

    $titulo = "Producto guardado";
    $pagina = "producto";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section class="panel-formulario">
<?php if ($mensaje != "") { ?>
                    <div class="alert alert-success" role="status">
                        <strong><?php echo h($mensaje); ?></strong>
                        El producto <?php echo h($d["codigo"]); ?> ya aparece en el inventario y en el catálogo.
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="panel.php" class="btn btn-guinda px-4">Ir al panel</a>
                        <a href="producto_formulario.php" class="btn btn-outline-secondary px-4">Registrar otro producto</a>
                        <a href="catalogo.php" class="btn btn-link">Ver catálogo</a>
                    </div>
<?php } else { ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>No se guardó el producto:</strong>
                        <ul class="mb-0">
<?php foreach ($errores as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <a href="producto_formulario.php" class="btn btn-guinda px-4">Volver al formulario</a>
<?php } ?>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
