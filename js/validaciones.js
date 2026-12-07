/* Validaciones con expresiones regulares. Si todo es correcto, el formulario se envía a PHP;
   si hay errores, se muestran junto a cada campo y no se envía. */

function mostrarError(campo, mensaje, texto) {
    campo.classList.add("campo-invalido");
    campo.classList.remove("campo-valido");
    mensaje.textContent = texto;
    mensaje.classList.add("visible");
}

function mostrarValido(campo, mensaje) {
    campo.classList.remove("campo-invalido");
    campo.classList.add("campo-valido");
    mensaje.textContent = "";
    mensaje.classList.remove("visible");
}

/* Revisa un campo contra una expresión regular. Devuelve true si es válido. */
function validarRegex(campo, mensaje, valor, regex, textoVacio, textoError) {
    if (valor === "") {
        mostrarError(campo, mensaje, textoVacio);
        return false;
    }
    if (!regex.test(valor)) {
        mostrarError(campo, mensaje, textoError);
        return false;
    }
    mostrarValido(campo, mensaje);
    return true;
}

/* Botón Limpiar: vacía los campos (los de solo lectura se respetan) y quita los mensajes. */
function activarLimpiar(formulario) {
    var boton = document.getElementById("btnLimpiar");
    if (!boton) return;

    boton.onclick = function () {
        var campos = formulario.querySelectorAll("input, select, textarea");
        var mensajes = formulario.querySelectorAll(".mensaje-error");
        var i;

        for (i = 0; i < campos.length; i++) {
            if (campos[i].type === "hidden" || campos[i].readOnly) continue;
            if (campos[i].tagName === "SELECT") {
                campos[i].selectedIndex = 0;
            } else {
                campos[i].value = "";
            }
            campos[i].classList.remove("campo-invalido");
            campos[i].classList.remove("campo-valido");
        }

        for (i = 0; i < mensajes.length; i++) {
            mensajes[i].textContent = "";
            mensajes[i].classList.remove("visible");
        }
    };
}


/* ---------- Formulario de producto ---------- */

var formProducto = document.getElementById("formProducto");

if (formProducto) {
    activarLimpiar(formProducto);

    formProducto.onsubmit = function (evento) {
        var codigo = document.getElementById("codigo");
        var nombre = document.getElementById("nombre");
        var categoria = document.getElementById("categoria");
        var precio = document.getElementById("precio");
        var existencias = document.getElementById("existencias");
        var descripcion = document.getElementById("descripcion");
        var imagen = document.getElementById("imagen");
        var imagenActual = document.getElementById("imagen_actual");

        var valido = true;
        var codigoLimpio = codigo.value.trim().toUpperCase();
        var precioNumero = parseFloat(precio.value);

        if (!validarRegex(codigo, document.getElementById("errorCodigo"), codigoLimpio, /^[A-Z]{3}-[0-9]{3}$/,
                "Escribe el código del producto.", "Usa el formato ESC-017: tres letras, guion y tres dígitos.")) {
            valido = false;
        } else {
            codigo.value = codigoLimpio;
        }

        if (!validarRegex(nombre, document.getElementById("errorNombre"), nombre.value.trim(),
                /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 ]{3,60}$/,
                "Escribe el nombre del producto.", "Usa solo letras, números y espacios (3 a 60 caracteres).")) {
            valido = false;
        }

        if (categoria.value === "") {
            mostrarError(categoria, document.getElementById("errorCategoria"), "Selecciona una categoría.");
            valido = false;
        } else {
            mostrarValido(categoria, document.getElementById("errorCategoria"));
        }

        if (!validarRegex(precio, document.getElementById("errorPrecio"), precio.value.trim(),
                /^[0-9]{1,5}(\.[0-9]{1,2})?$/,
                "Escribe el precio del producto.", "Escribe un precio válido, con hasta 2 decimales.")) {
            valido = false;
        } else if (precioNumero <= 0 || precioNumero > 50000) {
            mostrarError(precio, document.getElementById("errorPrecio"), "El precio debe ser mayor que 0 y menor o igual a 50,000.");
            valido = false;
        }

        if (!validarRegex(existencias, document.getElementById("errorExistencias"), existencias.value.trim(),
                /^[0-9]{1,4}$/,
                "Escribe la cantidad disponible.", "Escribe un número entero entre 0 y 9,999.")) {
            valido = false;
        }

        if (!validarRegex(descripcion, document.getElementById("errorDescripcion"), descripcion.value.trim(),
                /^[^<>]{10,200}$/,
                "Escribe la descripción del producto.", "La descripción debe tener entre 10 y 200 caracteres y no puede llevar < ni >.")) {
            valido = false;
        }

        /* La imagen es obligatoria, salvo que se esté modificando un producto que ya tiene una. */
        if (imagen.files.length === 0) {
            if (imagenActual.value === "") {
                mostrarError(imagen, document.getElementById("errorImagen"), "Selecciona una imagen del producto.");
                valido = false;
            } else {
                mostrarValido(imagen, document.getElementById("errorImagen"));
            }
        } else if (!/\.(jpg|jpeg|png|svg|webp)$/i.test(imagen.files[0].name)) {
            mostrarError(imagen, document.getElementById("errorImagen"), "Selecciona un archivo JPG, JPEG, PNG, SVG o WEBP.");
            valido = false;
        } else {
            mostrarValido(imagen, document.getElementById("errorImagen"));
        }

        if (valido === false) {
            evento.preventDefault();
        }
    };
}


/* ---------- Formulario de usuario (registro de cliente y alta por el administrador) ---------- */

var formUsuario = document.getElementById("formUsuario");

if (formUsuario) {
    activarLimpiar(formUsuario);

    formUsuario.onsubmit = function (evento) {
        var usuario = document.getElementById("usuario");
        var correo = document.getElementById("correo");
        var contrasena = document.getElementById("contrasena");
        var escuela = document.getElementById("escuela");
        var valido = true;

        if (!validarRegex(usuario, document.getElementById("errorUsuario"), usuario.value.trim(),
                /^[A-Za-z0-9_]{4,20}$/,
                "Escribe el nombre de usuario.", "Usa de 4 a 20 caracteres: letras, números o guion bajo.")) {
            valido = false;
        }

        if (!validarRegex(correo, document.getElementById("errorCorreo"), correo.value.trim(),
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                "Escribe el correo electrónico.", "Escribe un correo con formato válido, por ejemplo usuario@dominio.mx.")) {
            valido = false;
        }

        if (!validarRegex(contrasena, document.getElementById("errorContrasena"), contrasena.value,
                /^(?=.*[A-Za-z])(?=.*[0-9]).{8,20}$/,
                "Escribe la contraseña.", "Debe tener de 8 a 20 caracteres, con al menos una letra y un número.")) {
            valido = false;
        }

        if (escuela.value === "") {
            mostrarError(escuela, document.getElementById("errorEscuela"), "Selecciona tu escuela de procedencia.");
            valido = false;
        } else {
            mostrarValido(escuela, document.getElementById("errorEscuela"));
        }

        if (valido === false) {
            evento.preventDefault();
        }
    };
}


/* ---------- Formulario de inicio de sesión ---------- */

var formLogin = document.getElementById("formLogin");

if (formLogin) {
    activarLimpiar(formLogin);

    formLogin.onsubmit = function (evento) {
        var correo = document.getElementById("correo");
        var contrasena = document.getElementById("contrasena");
        var valido = true;

        if (!validarRegex(correo, document.getElementById("errorCorreo"), correo.value.trim(),
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                "Escribe el correo electrónico.", "Escribe un correo con formato válido, por ejemplo usuario@dominio.mx.")) {
            valido = false;
        }

        if (!validarRegex(contrasena, document.getElementById("errorContrasena"), contrasena.value,
                /^.{8,20}$/,
                "Escribe la contraseña.", "La contraseña tiene de 8 a 20 caracteres.")) {
            valido = false;
        }

        if (valido === false) {
            evento.preventDefault();
        }
    };
}
