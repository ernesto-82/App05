# App05 - Calculadora POO con MariaDB

Esta es la evolución final de la aplicación de ejercicios. En esta versión se ha integrado una base de datos relacional (MariaDB) para gestionar usuarios, roles y logs.

## Características Principales
- **Base de Datos MariaDB:** Conexión mediante PDO para la gestión de usuarios.
- **Seguridad:** Contraseñas encriptadas con `password_hash()`.
- **Roles:** Diferenciación entre usuarios normales (`user`) y administradores (`admin`).
- **Gestión de Usuarios:** Panel de administración para ver, editar y borrar usuarios.
- **Perfil de Usuario:** Cada usuario puede ver sus datos y eliminar su cuenta.
- **Logs:** Registro de actividad de los usuarios.
- **Diseño:** Interfaz oscura con Bootstrap 5 y estilos personalizados (bordes sutiles, efecto hover).

## Tecnologías
- PHP 8.5 (PDO)
- MariaDB 11.8
- Bootstrap 5.3
- Nginx (en Ubuntu Server)

## Estructura
- `index.php`: Menú principal y control de sesiones.
- `pags/`: Vistas (formularios, login, perfil, etc.).
- `PHP/`: Backend, lógica de clases y conexión a la BBDD.
- `assets/`: CSS y JS de Bootstrap (local).