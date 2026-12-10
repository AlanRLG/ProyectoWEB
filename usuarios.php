<?php
    require("sesion.php");
    requiere_rol(array("admin"));

    $usuarios = mysqli_query($conexion, "SELECT id, usuario, correo, escuela, origen, rol, fecha_alta FROM usuarios
        ORDER BY rol, usuario");
    $nombres_rol = array("admin" => "Administrador", "almacen" => "Encargado de almacén", "cliente" => "Cliente");

    $mensajes = array(
    "usr_eliminado" => array("success", "El usuario fue eliminado."),
    "usr_error" => array("danger", "No se pudo eliminar el usuario.")
);
    $msg = (isset($_GET["msg"]) && isset($mensajes[$_GET["msg"]])) ? $mensajes[$_GET["msg"]] : null;
    
    $titulo = "Usuarios registrados";
    $pagina = "usuarios";
    require("encabezado.php");
?>

    <main class="container pb-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="mb-0">Usuarios</h2>
            <a href="usuario_formulario.php" class="btn btn-guinda">Dar de alta usuario</a>
        </div>

<?php if (isset($_SESSION["mensaje_alta_usuario"])) { ?>
        <p class="alert alert-success" role="status"><?php echo h($_SESSION["mensaje_alta_usuario"]); ?></p>
<?php unset($_SESSION["mensaje_alta_usuario"]); ?>
<?php } ?>

<?php if ($msg) { ?>
        <p class="alert alert-<?php echo $msg[0]; ?>" role="status"><?php echo h($msg[1]); ?></p>
<?php } ?>

        <div class="table-responsive shadow-sm rounded bg-white">
            <table class="table table-striped table-hover align-middle mb-0 tabla-inventario">
                <caption class="px-3 pb-3">Clientes, encargados de almacén y administradores.</caption>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Escuela de procedencia</th>
                        <th scope="col" class="text-center">Origen</th>
                        <th scope="col" class="text-center">Rol</th>
                        <th scope="col">Alta</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
<?php while ($u = mysqli_fetch_assoc($usuarios)) { ?>
                    <tr>
                        <th scope="row"><?php echo h($u["usuario"]); ?></th>
                        <td><?php echo h($u["correo"]); ?></td>
                        <td><?php echo h($u["escuela"]); ?></td>
                        <td class="text-center"><?php echo h($u["origen"]); ?></td>
                        <td class="text-center"><?php echo h($nombres_rol[$u["rol"]]); ?></td>
                        <td><?php echo h(substr($u["fecha_alta"], 0, 10)); ?></td>
                        <td class="text-center">
<?php if ($u["rol"] != "admin") { ?>
                            <form action="usuario_eliminar.php" method="post" class="d-inline"
                                onsubmit="return confirm('¿Eliminar al usuario <?php echo h($u["usuario"]); ?>?');">
                                <input type="hidden" name="id" value="<?php echo (int)$u["id"]; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
<?php } else { ?>
                            <span class="text-muted small">—</span>
<?php } ?>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>

    </main>

<?php require("pie.php"); ?>
