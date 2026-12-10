# Tienda IPN — Sistema de Control de Inventario

Proyecto para la Unidad de Aprendizaje **Tecnologías para el Desarrollo de Aplicaciones Web**, grupo 4CM5 (Equipo 1).
Aplicación web con **HTML, CSS y JavaScript (Bootstrap 5.3.3)**, **PHP**, **MySQL/MariaDB** y **Apache** (XAMPP).

## Cómo ponerlo a funcionar

1. Copia la carpeta `ProyectoWEB` dentro de `htdocs`
   (Windows: `C:\xampp\htdocs`; Linux con LAMPP: `/opt/lampp/htdocs`).
2. Inicia **Apache** y **MySQL** desde el panel de control de XAMPP.
3. Entra a `http://localhost/phpmyadmin`, pestaña **Importar**, y selecciona `sql/tienda_ipn.sql`.
   Crea la base `tienda_ipn`, sus tablas, dos usuarios de ejemplo y los 16 productos del catálogo.
   Se puede importar más de una vez sin duplicar datos.
4. Abre `http://localhost/ProyectoWEB/index.php`.
5. Solo en Linux: la carpeta `img/productos` debe permitir escritura al servidor para subir imágenes:
   `sudo chmod -R 777 /opt/lampp/htdocs/ProyectoWEB/img/productos`

Si tu MySQL tiene contraseña para `root`, cámbiala en `config.php`.

## Usuarios de ejemplo

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@escom.ipn.mx` | `Admin123` |
| Encargado de almacén | `almacen@escom.ipn.mx` | `Almacen123` |

Los clientes se registran solos desde **Iniciar Sesión → Regístrate como cliente**
(usuario, correo, contraseña y escuela de procedencia: una escuela del IPN o externa).

## Qué ve cada usuario

- **Usuario (sin sesión):** menú *Inicio*, *Catálogo* e *Iniciar Sesión*. Puede registrarse como cliente.
- **Cliente:** el catálogo y *Cerrar sesión*.
- **Encargado de almacén:** *Panel* con solo los productos de existencias bajas (menos de 10 piezas) y el botón **Registrar producto**, que abre el formulario de registro (también está en el menú). Puede modificar un producto desde la tabla del panel.
- **Administrador:** *Panel* con indicadores (cantidad de productos, piezas, monto invertido y existencias bajas), tabla de inventario con **Modificar** y **Eliminar**, registro de productos y la sección *Usuarios* para consultar, dar de alta (clientes o encargados) y eliminar usuarios.

Los cambios en productos se reflejan de inmediato en el inventario y en el catálogo, porque ambos leen de la misma tabla.

## Flujo de registro (producto y usuario)

1. **Registrar:** el formulario se valida con JavaScript y expresiones regulares; el botón **Limpiar** vacía los campos.
2. Se muestra la pantalla *“Hola, usuario, el producto que estás registrando es: …”* con todos los datos (de la imagen solo el nombre; la contraseña se muestra oculta). Todavía no se guarda nada.
3. **Aceptar:** se guarda en la base de datos y se muestra el mensaje de que los datos se guardaron correctamente.
   **Modificar:** regresa al formulario con los datos precargados (en el registro de usuarios, la contraseña se vuelve a escribir).

Los datos se validan otra vez en el servidor (`validar.php`), por si JavaScript está desactivado.

## Seguridad

- Contraseñas cifradas con `password_hash` y verificadas con `password_verify`.
- Consultas preparadas (`mysqli_prepare`) en todo lo que recibe datos del usuario y `h()` (`htmlspecialchars`) al imprimir texto.
- Acceso por roles con `requiere_rol()`: las páginas del panel, de usuarios y de eliminación solo abren con el rol correspondiente.
- El rol lo decide el servidor: quien se registra por su cuenta siempre queda como cliente, y solo el administrador crea encargados.
- Mientras hay una sesión iniciada, las páginas se envían con `Cache-Control: no-store`, así que al cerrar sesión y presionar “atrás” el navegador no muestra una copia guardada de las páginas protegidas.
- Un cliente o encargado con la sesión abierta no puede usar el registro de usuarios (`usuario_formulario.php`, `usuario_confirmar.php` y `usuario_guardar.php` lo mandan al inicio); solo quien no ha iniciado sesión y el administrador.

## Estructura

```text
ProyectoWEB/
├── index.php                 Inicio (carrusel de ofertas e información del IPN y ESCOM)
├── catalogo.php              Catálogo leído de la base de datos
├── iniciar_sesion.php        Inicio de sesión
├── cerrar_sesion.php
├── panel.php                 Panel del administrador / del encargado de almacén
├── producto_formulario.php   Registrar o modificar un producto
├── producto_confirmar.php    Pantalla con los datos capturados (Aceptar / Modificar)
├── producto_guardar.php      INSERT / UPDATE del producto
├── producto_eliminar.php
├── usuarios.php              Lista de usuarios (administrador)
├── usuario_formulario.php    Registro de cliente o alta de usuario
├── usuario_confirmar.php
├── usuario_guardar.php
├── usuario_eliminar.php
├── config.php                Conexión a la base de datos
├── sesion.php                Sesión, roles, función h() y listas de categorías y escuelas
├── validar.php               Validaciones del servidor (producto y usuario)
├── encabezado.php, pie.php   Encabezado (menú según el rol) y pie compartidos
├── form_producto.php         Formulario de producto (lo carga producto_formulario.php)
├── sql/tienda_ipn.sql        Base de datos, tablas y datos iniciales
├── css/estilos.css
├── js/validaciones.js        Validaciones en el navegador
├── img/                      institucional, logos y productos
├── Evidencias/               Documentación del proyecto
└── vendor/bootstrap/         Bootstrap 5.3.3 (local, funciona sin Internet)
```

## Base de datos `tienda_ipn`

- `usuarios`: id, usuario, correo, contrasena (hash), escuela, origen (IPN o Externa), rol (admin, almacen o cliente), fecha_alta.
- `productos`: codigo, nombre, categoria, precio, existencias, descripcion, imagen (nombre del archivo en `img/productos/`).