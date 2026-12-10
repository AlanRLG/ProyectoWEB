<?php
    require("sesion.php");

    if (isset($_SESSION["rol"]) && $_SESSION["rol"] != "admin") {
        header("Location: index.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: usuario_formulario.php");
        exit;
    }

    $es_admin = (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin");

    $errores = array();
    $guardado = false;

    if (!isset($_POST["id_confirmacion"], $_SESSION["id_confirmacion_usuario"], $_SESSION["registro_usuario"])
        || $_POST["id_confirmacion"] !== $_SESSION["id_confirmacion_usuario"]) {
        $errores[] = "Vuelve al formulario y confirma los datos del usuario.";
    } else {
        $d = $_SESSION["registro_usuario"];
        if ($d["rol"] == "almacen" && !$es_admin) {
            $errores[] = "Solo un administrador puede registrar encargados de almacén.";
        } else {
            $origen = "IPN";
            if ($d["escuela"] == "Externa al IPN") {
                $origen = "Externa";
            }
            $sql = "INSERT INTO usuarios (usuario, correo, contrasena, escuela, origen, rol) VALUES (?, ?, ?, ?, ?, ?)";
            $consulta = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($consulta, "ssssss", $d["usuario"], $d["correo"], $d["contrasena"], $d["escuela"], $origen, $d["rol"]);
            if (mysqli_stmt_execute($consulta)) {
                $guardado = true;
                unset($_SESSION["registro_usuario"], $_SESSION["id_confirmacion_usuario"]);
            } else {
                $errores[] = "No se pudo registrar. Revisa si el usuario o el correo ya existen.";
            }
            mysqli_stmt_close($consulta);
        }
    }

    if ($guardado) {
        if ($es_admin) {
            $_SESSION["mensaje_alta_usuario"] = "El usuario se registró correctamente.";
            header("Location: usuarios.php", true, 303);
        } else {
            $_SESSION["mensaje_registro"] = "Tu cuenta se registró correctamente. Ya puedes iniciar sesión.";
            header("Location: iniciar_sesion.php", true, 303);
        }
        exit;
    }

    $titulo = "Error de registro";
    $pagina = $es_admin ? "usuarios" : "sesion";
    require("encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section class="panel-formulario">
                    <div class="alert alert-danger" role="alert">
                        <strong>No se guardó el usuario:</strong>
                        <ul class="mb-0">
<?php foreach ($errores as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <a href="usuario_formulario.php" class="btn btn-guinda px-4">Volver al formulario</a>
                </section>
            </div>
        </div>

    </main>

<?php require("pie.php"); ?>