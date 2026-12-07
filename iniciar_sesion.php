<?php
    require("inc/sesion.php");

    // Si ya inició sesión, se manda a su página
    if (isset($_SESSION["rol"])) {
        header("Location: " . ($_SESSION["rol"] == "cliente" ? "catalogo.php" : "panel.php"));
        exit;
    }

    $error = "";
    $correo = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $correo = trim($_POST["correo"]);
        $contrasena = $_POST["contrasena"];

        $sql = "SELECT id, usuario, contrasena, rol FROM usuarios WHERE correo = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "s", $correo);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_bind_result($consulta, $id, $usuario, $contrasenaH, $rol);
        $existe = mysqli_stmt_fetch($consulta);
        mysqli_stmt_close($consulta);

        // password_verify compara la contraseña escrita contra el hash guardado con password_hash
        if ($existe && password_verify($contrasena, $contrasenaH)) {
            session_regenerate_id(true);
            $_SESSION["id"] = $id;
            $_SESSION["usuario"] = $usuario;
            $_SESSION["rol"] = $rol;
            header("Location: " . ($rol == "cliente" ? "catalogo.php" : "panel.php"));
            exit;
        }
        $error = "Correo o contraseña incorrectos.";
    }

    $titulo = "Iniciar sesión";
    $pagina = "sesion";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <section class="panel-formulario">
                    <div class="text-center mb-4">
                        <img src="img/logos/logo_equipo.png" alt="Logo del Equipo 1" class="rounded shadow-sm"
                            width="100" height="90" style="object-fit: cover;">
                        <h2 class="mt-3 mb-1">Iniciar sesión</h2>
                        <p class="text-muted mb-0">Ingresa con tu correo y contraseña.</p>
                    </div>

<?php if ($error != "") { ?>
                    <div class="alert alert-danger" role="alert"><?php echo h($error); ?></div>
<?php } ?>

                    <form id="formLogin" action="iniciar_sesion.php" method="post" novalidate>
                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                Correo electrónico <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="email" class="form-control" id="correo" name="correo"
                                value="<?php echo h($correo); ?>" placeholder="usuario@dominio.mx"
                                autocomplete="username" aria-describedby="errorCorreo">
                            <p class="mensaje-error" id="errorCorreo" role="alert"></p>
                        </div>

                        <div class="mb-4">
                            <label for="contrasena" class="form-label">
                                Contraseña <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="password" class="form-control" id="contrasena" name="contrasena"
                                autocomplete="current-password" aria-describedby="errorContrasena">
                            <p class="mensaje-error" id="errorContrasena" role="alert"></p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-guinda px-4">Ingresar</button>
                            <button type="button" class="btn btn-outline-secondary px-4" id="btnLimpiar">Limpiar</button>
                        </div>
                    </form>

                    <p class="mt-4 mb-0 text-center">¿Aún no tienes cuenta? <a href="usuario_formulario.php">Regístrate como cliente</a></p>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
