<?php
    require("sesion.php");

    if (isset($_SESSION["rol"]) && $_SESSION["rol"] != "admin") {
        header("Location: index.php");
        exit;
    }
    require("validar.php");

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

    if (count($errores) == 0) {
        $sql = "SELECT usuario, correo FROM usuarios WHERE usuario = ? OR correo = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "ss", $d["usuario"], $d["correo"]);
        mysqli_stmt_execute($consulta);
        $resultado = mysqli_stmt_get_result($consulta);
        while ($cuenta = mysqli_fetch_assoc($resultado)) {
            if (strtolower($cuenta["usuario"]) == strtolower($d["usuario"])) $errores[] = "Ese nombre de usuario ya está registrado.";
            if (strtolower($cuenta["correo"]) == strtolower($d["correo"])) $errores[] = "Ese correo ya está registrado.";
        }
        mysqli_stmt_close($consulta);
    }

    $origen = ($d["escuela"] == "Externa al IPN") ? "Externa al IPN" : "Instituto Politécnico Nacional";
    $nombres_rol = array("cliente" => "Cliente", "almacen" => "Encargado de almacén");

    $id_confirmacion = "";
    if (count($errores) == 0) {
        $id_confirmacion = bin2hex(random_bytes(16));
        $registro = $d;
        $registro["contrasena"] = password_hash($d["contrasena"], PASSWORD_DEFAULT);
        $_SESSION["registro_usuario"] = $registro;
        $_SESSION["id_confirmacion_usuario"] = $id_confirmacion;
    }

    $ocultos = "";
    foreach (array("usuario", "correo", "rol", "escuela") as $campo) {
        $ocultos .= '<input type="hidden" name="' . $campo . '" value="' . h($d[$campo]) . '">' . "\n";
    }

    $titulo = "Confirmar datos del usuario";
    $pagina = $es_admin ? "usuarios" : "sesion";
    require("encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <section id="resultado" class="panel-formulario">
<?php if (count($errores) > 0) { ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>No se pudo continuar:</strong>
                        <ul class="mb-0">
<?php foreach (array_unique($errores) as $error) { ?>
                            <li><?php echo h($error); ?></li>
<?php } ?>
                        </ul>
                    </div>
                    <form action="usuario_formulario.php" method="post">
                        <?php echo $ocultos; ?>
                        <button type="submit" class="btn btn-guinda px-4">Modificar</button>
                    </form>
<?php } else { ?>
                    <h2 class="mb-3">Hola “<?php echo h($d["usuario"]); ?>”, los datos que estás registrando son:</h2>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-4">
                            <tbody>
                                <tr><th scope="row" class="w-50">Usuario</th><td><?php echo h($d["usuario"]); ?></td></tr>
                                <tr><th scope="row">Correo</th><td><?php echo h($d["correo"]); ?></td></tr>
                                <tr><th scope="row">Contraseña</th><td><?php echo str_repeat("•", strlen($d["contrasena"])); ?></td></tr>
                                <tr><th scope="row">Escuela de procedencia</th><td><?php echo h($d["escuela"]); ?></td></tr>
                                <tr><th scope="row">Origen</th><td><?php echo h($origen); ?></td></tr>
                                <tr><th scope="row">Tipo de usuario</th><td><?php echo h($nombres_rol[$d["rol"]]); ?></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <form action="usuario_guardar.php" method="post">
                            <input type="hidden" name="id_confirmacion" value="<?php echo h($id_confirmacion); ?>">
                            <button type="submit" class="btn btn-guinda px-4">Aceptar</button>
                        </form>
                        <form action="usuario_formulario.php" method="post">
                            <?php echo $ocultos; ?>
                            <button type="submit" class="btn btn-outline-secondary px-4">Modificar</button>
                        </form>
                    </div>
<?php } ?>
                </section>
            </div>
        </div>

    </main>

<?php require("pie.php"); ?>