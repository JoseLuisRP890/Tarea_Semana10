# Manejo de Estado, Cookies y Sesiones en PHP

Proyecto académico desarrollado para la asignatura **Desarrollo de Aplicaciones Web**.

## Descripción

La aplicación demuestra el manejo de estado en PHP mediante tres ejercicios:

1. Preferencias de usuario con cookies.
2. Registro temporal de navegación con sesiones.
3. Login básico con sesión y página protegida.

## Funcionalidades

### Cookies
- Registro del nombre del usuario.
- Selección de tema claro, oscuro o azul.
- Creación de cookies con `setcookie()`.
- Lectura de cookies con `$_COOKIE`.
- Eliminación de cookies.

### Sesiones
- Registro temporal del nombre del visitante.
- Uso de `session_start()` y `$_SESSION`.
- Contador de visitas durante la sesión actual.
- Cierre y destrucción de sesión.
- Restricción de acceso al panel sin sesión activa.

### Login
- Formulario enviado mediante `POST`.
- Validación de usuario y contraseña.
- Creación de una sesión autenticada.
- Acceso a `dashboard.php`.
- Bloqueo del acceso directo sin sesión.
- Cierre de sesión.

## Tecnologías utilizadas

- PHP
- HTML5
- CSS3
- XAMPP
- Apache

## Estructura del proyecto

```text
tarea_semana10/
│
├── index.php
├── README.md
│
├── css/
│   └── estilos.css
│
├── cookies/
│   ├── index.php
│   ├── guardar_preferencia.php
│   ├── ver_preferencia.php
│   └── eliminar_cookie.php
│
├── sesiones/
│   ├── index.php
│   ├── iniciar_sesion.php
│   ├── panel.php
│   └── cerrar_sesion.php
│
└── login/
    ├── index.php
    ├── login.php
    ├── validar.php
    ├── dashboard.php
    └── logout.php
```

## Instalación

1. Instale XAMPP.
2. Copie la carpeta del proyecto dentro de:

```text
C:\xampp\htdocs\
```

3. Inicie Apache desde XAMPP.
4. Abra en el navegador:

```text
http://localhost/tarea_semana10/
```

## Credenciales de prueba

```text
Usuario: admin
Contraseña: 12345
```

## Archivos principales

- `index.php`: menú principal.
- `cookies/guardar_preferencia.php`: crea las cookies.
- `cookies/ver_preferencia.php`: lee las cookies.
- `cookies/eliminar_cookie.php`: elimina las cookies.
- `sesiones/iniciar_sesion.php`: inicia la sesión.
- `sesiones/panel.php`: muestra el nombre y contador.
- `sesiones/cerrar_sesion.php`: destruye la sesión.
- `login/validar.php`: valida las credenciales.
- `login/dashboard.php`: página protegida.
- `login/logout.php`: cierra la sesión.

## Seguridad básica

- Validación de campos obligatorios.
- Uso de `POST` para credenciales.
- Uso de `htmlspecialchars()`.
- Uso de `session_regenerate_id(true)`.
- Protección de páginas internas.
- Eliminación de datos de sesión al cerrar sesión.

## Autor

**Jose Luis Rivadeneira Polo**

## Uso académico

Proyecto desarrollado con fines educativos para demostrar el funcionamiento de cookies, sesiones y autenticación básica en PHP.
