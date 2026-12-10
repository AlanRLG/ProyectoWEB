<?php

    session_start();

    if (isset($_SESSION["rol"])) {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
    }

    require("config.php");

    function h($texto) {
        return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
    }

    function requiere_rol($roles) {
        if (!isset($_SESSION["rol"]) || !in_array($_SESSION["rol"], $roles)) {
            header("Location: iniciar_sesion.php");
            exit;
        }
    }

    $limite_bajo = 10;

    $categorias = array("Ropa", "Accesorios", "Coleccionables", "Papelería");

    $escuelas = array(
        "ESCOM", "ESIME Zacatenco", "ESIME Culhuacán", "ESIME Azcapotzalco", "ESIME Ticomán",
        "ESIA Zacatenco", "ESIA Tecamachalco", "ESIQIE", "UPIICSA", "UPIITA", "ESFM", "ESE", "ESCA",
        "ENCB", "ESM", "CECyT (nivel medio superior)", "Otra escuela del IPN", "Externa al IPN"
    );
?>