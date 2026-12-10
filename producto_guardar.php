<?php
    require("sesion.php");
    require("validar.php");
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
    $guardado = false;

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
            $guardado = true;
        } else {
            $errores[] = "No se pudo guardar el producto (¿el código ya existe?).";
        }
        mysqli_stmt_close($consulta);
    }

    if ($guardado) {
        $_SESSION["mensaje_producto"] = "El producto " . $d["codigo"] . " se guardó correctamente.";
        header("Location: panel.php", true, 303);
        exit;
    }

    $titulo = "Error al guardar producto";
    $pagina = "producto";
    require("encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section class="panel-formulario">
                    <div class="alert alert-danger" role="alert">
                        <strong>No se guardó el producto:</strong>
                        <ul class="mb-0">
<?php foreach ($errores as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <a href="producto_formulario.php" class="btn btn-guinda px-4">Volver al formulario</a>
                </section>
            </div>
        </div>

    </main>

<?php require("pie.php"); ?>
