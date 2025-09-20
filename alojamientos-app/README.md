# Alojamiento App

## Descripción
Alojamiento App es una aplicación web que permite a los usuarios gestionar alojamientos mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar). Los usuarios pueden registrarse, iniciar sesión y administrar sus alojamientos, mientras que un usuario administrador puede agregar nuevos alojamientos a la base de datos.

## Estructura del Proyecto
El proyecto está organizado en las siguientes carpetas y archivos:

- **src/**: Contiene la lógica de la aplicación.
  - **controllers/**: Controladores que manejan la lógica de negocio.
    - `AuthController.php`: Maneja el registro e inicio de sesión de usuarios.
    - `UserController.php`: Maneja la vista de cuenta de usuario y eliminación de alojamientos.
    - `AdminController.php`: Maneja la adición de nuevos alojamientos y el panel de administración.
  - **models/**: Modelos que representan los datos de la aplicación.
    - `User.php`: Modelo de usuario.
    - `Alojamiento.php`: Modelo de alojamiento.
  - **views/**: Vistas que contienen el HTML y PHP para la interfaz de usuario.
    - `landing.php`: Página principal que muestra los alojamientos.
    - `login.php`: Formulario de inicio de sesión.
    - `register.php`: Formulario de registro de usuario.
    - `user_account.php`: Vista de cuenta de usuario.
    - `admin_panel.php`: Panel de administración para agregar alojamientos.
  - **config/**: Configuración de la aplicación.
    - `database.php`: Configuración de conexión a la base de datos.

- **public/**: Contiene archivos accesibles públicamente.
  - `index.php`: Punto de entrada de la aplicación.
  - **assets/**: Archivos estáticos como CSS.
    - `style.css`: Estilos para la aplicación.

- `README.md`: Documentación del proyecto.
- `composer.json`: Configuración de Composer para las dependencias del proyecto.

## Instalación
1. Clona el repositorio en tu máquina local.
2. Asegúrate de tener PHP y MySQL instalados.
3. Configura la base de datos en `src/config/database.php`.
4. Ejecuta `composer install` para instalar las dependencias.
5. Accede a la aplicación a través de `public/index.php`.

## Uso
- Los usuarios pueden registrarse y luego iniciar sesión para gestionar sus alojamientos.
- Los administradores pueden agregar nuevos alojamientos a la base de datos.
- Los usuarios pueden eliminar alojamientos de su cuenta.

## Contribuciones
Las contribuciones son bienvenidas. Si deseas contribuir, por favor abre un issue o un pull request en el repositorio.