<?php
    require("inc/sesion.php");
    requiere_rol(array("admin"));

    $resultado = "usr_error";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Los administradores no se pueden eliminar desde aquí
        $sql = "DELETE FROM usuarios WHERE id = ? AND rol <> 'admin'";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "i", $_POST["id"]);
        if (mysqli_stmt_execute($consulta) && mysqli_stmt_affected_rows($consulta) > 0) {
            $resultado = "usr_eliminado";
        }
        mysqli_stmt_close($consulta);
    }
    header("Location: panel.php?msg=" . $resultado);
    exit;
?>
