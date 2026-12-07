<?php
    // Se incluye al inicio de cada página: abre la sesión y la conexión a la BD
    session_start();
    require(__DIR__ . "/../config.php");

    // Escapa texto antes de imprimirlo en HTML
    function h($texto) {
        return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
    }

    // Solo deja pasar a los usuarios con alguno de los roles indicados
    function requiere_rol($roles) {
        if (!isset($_SESSION["rol"]) || !in_array($_SESSION["rol"], $roles)) {
            header("Location: iniciar_sesion.php");
            exit;
        }
    }

    // Un producto tiene existencias bajas cuando le quedan menos de 10 piezas
    $limite_bajo = 10;

    $categorias = array("Ropa", "Accesorios", "Coleccionables", "Papelería");

    $escuelas = array(
        "ESCOM", "ESIME Zacatenco", "ESIME Culhuacán", "ESIME Azcapotzalco", "ESIME Ticomán",
        "ESIA Zacatenco", "ESIA Tecamachalco", "ESIQIE", "UPIICSA", "UPIITA", "ESFM", "ESE", "ESCA",
        "ENCB", "ESM", "CECyT (nivel medio superior)", "Otra escuela del IPN", "Externa al IPN"
    );
?>
