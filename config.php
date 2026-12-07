<?php
    $servidor="localhost";
    $usr="root";
    $pass="";
    $db="tienda_ipn";
    // Que mysqli no lance excepciones: los errores se revisan con if, como en clase
    mysqli_report(MYSQLI_REPORT_OFF);
    $conexion=mysqli_connect($servidor,$usr,$pass,$db);
    if (mysqli_connect_errno()) die ("Error fatal: no se pudo conectar a la base de datos. Importa sql/tienda_ipn.sql");
    mysqli_set_charset($conexion, "utf8mb4");
?>
