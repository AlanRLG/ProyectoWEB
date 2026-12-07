<?php
    require("inc/sesion.php");

    $es_admin = (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin");

    $u = array("usuario" => "", "correo" => "", "contrasena" => "", "escuela" => "", "rol" => "cliente");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Regresó desde la pantalla de confirmación con el botón Modificar
        foreach ($u as $campo => $valor) {
            if (isset($_POST[$campo])) $u[$campo] = $_POST[$campo];
        }
    }

    $titulo = $es_admin ? "Alta de usuario" : "Registro de cliente";
    $pagina = $es_admin ? "usuarios" : "sesion";
    require("inc/encabezado.php");
?>

    <main class="container pb-4">

        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">
                <section class="panel-formulario">
                    <h2 class="mb-3">Datos del usuario</h2>

                    <form id="formUsuario" action="usuario_confirmar.php" method="post" novalidate>

<?php if ($es_admin) { ?>
                        <div class="mb-3">
                            <label for="rol" class="form-label">
                                Tipo de usuario <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <select class="form-select" id="rol" name="rol">
                                <option value="cliente"<?php if ($u["rol"] == "cliente") echo " selected"; ?>>Cliente</option>
                                <option value="almacen"<?php if ($u["rol"] == "almacen") echo " selected"; ?>>Encargado de almacén</option>
                            </select>
                        </div>
<?php } else { ?>
                        <input type="hidden" name="rol" id="rol" value="cliente">
<?php } ?>

                        <div class="mb-3">
                            <label for="usuario" class="form-label">
                                Nombre de usuario <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="text" class="form-control" id="usuario" name="usuario"
                                value="<?php echo h($u["usuario"]); ?>" placeholder="Ej: burrito_ipn"
                                autocomplete="username" aria-describedby="errorUsuario ayudaUsuario">
                            <div id="ayudaUsuario" class="form-text">De 4 a 20 caracteres: letras, números o guion bajo.</div>
                            <p class="mensaje-error" id="errorUsuario" role="alert"></p>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                Correo electrónico <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="email" class="form-control" id="correo" name="correo"
                                value="<?php echo h($u["correo"]); ?>" placeholder="usuario@dominio.mx"
                                aria-describedby="errorCorreo">
                            <p class="mensaje-error" id="errorCorreo" role="alert"></p>
                        </div>

                        <div class="mb-3">
                            <label for="contrasena" class="form-label">
                                Contraseña <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="password" class="form-control" id="contrasena" name="contrasena"
                                value="<?php echo h($u["contrasena"]); ?>" autocomplete="new-password"
                                aria-describedby="errorContrasena ayudaContrasena">
                            <div id="ayudaContrasena" class="form-text">De 8 a 20 caracteres, con al menos una letra y un número.</div>
                            <p class="mensaje-error" id="errorContrasena" role="alert"></p>
                        </div>

                        <div class="mb-4">
                            <label for="escuela" class="form-label">
                                Escuela de procedencia <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <select class="form-select" id="escuela" name="escuela" aria-describedby="errorEscuela ayudaEscuela">
                                <option value="">-- Selecciona tu escuela --</option>
<?php foreach ($escuelas as $e) { ?>
                                <option value="<?php echo h($e); ?>"<?php if ($u["escuela"] == $e) echo " selected"; ?>><?php echo h($e); ?></option>
<?php } ?>
                            </select>
                            <div id="ayudaEscuela" class="form-text">Elige “Externa al IPN” si vienes de otra institución.</div>
                            <p class="mensaje-error" id="errorEscuela" role="alert"></p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-guinda px-4">Registrar</button>
                            <button type="button" class="btn btn-outline-secondary px-4" id="btnLimpiar">Limpiar</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>

    </main>

<?php require("inc/pie.php"); ?>
