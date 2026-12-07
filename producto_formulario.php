<?php
    require("inc/sesion.php");
    requiere_rol(array("admin", "almacen"));

    $p = array("modo" => "alta", "codigo" => "", "nombre" => "", "categoria" => "", "precio" => "",
               "existencias" => "", "descripcion" => "", "imagen_actual" => "");
    $aviso = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Regresó desde la pantalla de confirmación con el botón Modificar: se precargan sus datos
        foreach ($p as $campo => $valor) {
            if (isset($_POST[$campo])) $p[$campo] = $_POST[$campo];
        }
    } elseif (isset($_GET["codigo"])) {
        // Editar un producto que ya existe
        $sql = "SELECT codigo, nombre, categoria, precio, existencias, descripcion, imagen FROM productos WHERE codigo = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "s", $_GET["codigo"]);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_bind_result($consulta, $codigo, $nombre, $categoria, $precio, $existencias, $descripcion, $imagen);
        if (mysqli_stmt_fetch($consulta)) {
            $p = array("modo" => "editar", "codigo" => $codigo, "nombre" => $nombre, "categoria" => $categoria,
                       "precio" => $precio, "existencias" => $existencias, "descripcion" => $descripcion,
                       "imagen_actual" => $imagen);
        } else {
            $aviso = "No se encontró el producto solicitado.";
        }
        mysqli_stmt_close($consulta);
    }

    $titulo = ($p["modo"] == "editar") ? "Modificar producto" : "Registro de productos";
    $pagina = "producto";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section id="alta-producto" class="panel-formulario">
                    <h2 class="mb-3">Datos del producto</h2>
<?php if ($aviso != "") { ?>
                    <div class="alert alert-warning" role="alert"><?php echo h($aviso); ?></div>
<?php } ?>
<?php require("inc/form_producto.php"); ?>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
