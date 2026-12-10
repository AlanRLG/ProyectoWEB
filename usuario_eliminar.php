<?php
    require("sesion.php");
    requiere_rol(array("admin"));

    $resultado = "usr_error";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $sql = "DELETE FROM usuarios WHERE id = ? AND rol <> 'admin'";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "i", $_POST["id"]);
        if (mysqli_stmt_execute($consulta) && mysqli_stmt_affected_rows($consulta) > 0) {
            $resultado = "usr_eliminado";
        }
        mysqli_stmt_close($consulta);
    }
    header("Location: usuarios.php?msg=" . $resultado);
    exit;
?>
