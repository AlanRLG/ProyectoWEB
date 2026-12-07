<?php
    // Validación en el servidor (las mismas expresiones regulares que js/validaciones.js).
    // Devuelven un arreglo con los mensajes de error; si está vacío, todo es válido.

    function validar_producto($d) {
        global $categorias;
        $errores = array();
        if (!preg_match('/^[A-Z]{3}-[0-9]{3}$/', $d["codigo"]))
            $errores[] = "El código debe tener el formato ESC-017.";
        if (!preg_match('/^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 ]{3,60}$/u', $d["nombre"]))
            $errores[] = "El nombre solo puede tener letras, números y espacios (3 a 60 caracteres).";
        if (!in_array($d["categoria"], $categorias))
            $errores[] = "Selecciona una categoría válida.";
        if (!preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/', $d["precio"]) || $d["precio"] <= 0 || $d["precio"] > 50000)
            $errores[] = "El precio debe ser mayor que 0 y de máximo 50,000.";
        if (!preg_match('/^[0-9]{1,4}$/', $d["existencias"]))
            $errores[] = "Las existencias deben ser un número entero entre 0 y 9,999.";
        if (!preg_match('/^[^<>]{10,200}$/u', $d["descripcion"]))
            $errores[] = "La descripción debe tener de 10 a 200 caracteres y no puede llevar < ni >.";
        if (!preg_match('/^[A-Za-z0-9._-]+\.(jpg|jpeg|png|svg|webp)$/i', $d["imagen"]))
            $errores[] = "Selecciona una imagen JPG, JPEG, PNG, SVG o WEBP.";
        return $errores;
    }

    function validar_usuario($d) {
        global $escuelas;
        $errores = array();
        if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $d["usuario"]))
            $errores[] = "El usuario debe tener de 4 a 20 caracteres: letras, números o guion bajo.";
        if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $d["correo"]) || strlen($d["correo"]) > 80)
            $errores[] = "Escribe un correo con formato válido.";
        if (!preg_match('/^(?=.*[A-Za-z])(?=.*[0-9]).{8,20}$/', $d["contrasena"]))
            $errores[] = "La contraseña debe tener de 8 a 20 caracteres, con al menos una letra y un número.";
        if (!in_array($d["escuela"], $escuelas))
            $errores[] = "Selecciona tu escuela de procedencia.";
        if (!in_array($d["rol"], array("cliente", "almacen")))
            $errores[] = "Rol no válido.";
        return $errores;
    }
?>
