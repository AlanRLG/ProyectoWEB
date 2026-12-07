<?php
    require("inc/sesion.php");
    require("inc/validar.php");

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: usuario_formulario.php");
        exit;
    }

    $es_admin = (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin");

    $d = array(
        "usuario" => trim($_POST["usuario"]),
        "correo" => trim($_POST["correo"]),
        "contrasena" => $_POST["contrasena"],
        "rol" => ($es_admin && $_POST["rol"] == "almacen") ? "almacen" : "cliente",
        "escuela" => $_POST["escuela"]
    );

    $errores = validar_usuario($d);
    $guardado = false;

    if (count($errores) == 0) {
        $origen = ($d["escuela"] == "Externa al IPN") ? "Externa" : "IPN";
        $contrasenaH = password_hash($d["contrasena"], PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (usuario, correo, contrasena, escuela, origen, rol) VALUES (?, ?, ?, ?, ?, ?)";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "ssssss", $d["usuario"], $d["correo"], $contrasenaH, $d["escuela"], $origen, $d["rol"]);
        if (mysqli_stmt_execute($consulta)) {
            $guardado = true;
        } else {
            $errores[] = "No se pudo registrar (¿el usuario o el correo ya existen?).";
        }
        mysqli_stmt_close($consulta);
    }

    $titulo = "Usuario guardado";
    $pagina = $es_admin ? "usuarios" : "sesion";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section class="panel-formulario">
<?php if ($guardado) { ?>
                    <div class="alert alert-success" role="status">
                        <strong>Tus datos fueron guardados correctamente.</strong>
                        El usuario <?php echo h($d["usuario"]); ?> ya quedó registrado.
                    </div>
<?php if ($es_admin) { ?>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="usuarios.php" class="btn btn-guinda px-4">Ver usuarios</a>
                        <a href="usuario_formulario.php" class="btn btn-outline-secondary px-4">Dar de alta otro</a>
                    </div>
<?php } else { ?>
                    <a href="iniciar_sesion.php" class="btn btn-guinda px-4">Iniciar sesión</a>
<?php } ?>
<?php } else { ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>No se guardó el usuario:</strong>
                        <ul class="mb-0">
<?php foreach ($errores as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <a href="usuario_formulario.php" class="btn btn-guinda px-4">Volver al formulario</a>
<?php } ?>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
