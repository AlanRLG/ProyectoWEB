<?php
    require("inc/sesion.php");
    requiere_rol(array("admin"));

    $resultado = "prod_error";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sql = "DELETE FROM productos WHERE codigo = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "s", $_POST["codigo"]);
        if (mysqli_stmt_execute($consulta) && mysqli_stmt_affected_rows($consulta) > 0) {
            $resultado = "prod_eliminado";
        }
        mysqli_stmt_close($consulta);
    }
    header("Location: panel.php?msg=" . $resultado);
    exit;
?>
