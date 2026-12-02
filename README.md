# Sistema de Autenticación y Registro en Laravel 13

Este proyecto es una implementación básica y educativa de un módulo de autenticación (inicio de sesión, registro y cierre de sesión) construido con **Laravel 13**. Su objetivo principal es servir como guía práctica para entender cómo se estructuran las rutas, controladores, vistas y validaciones de seguridad sin depender de paquetes externos ocultos.

---

## Requisitos Previos

Antes de ejecutar este proyecto, asegúrate de tener instalado en tu entorno local:

* **PHP** >= 8.3
* **Composer** (Gestor de dependencias de PHP)
* **Base de datos** (MySQL, PostgreSQL o SQLite)
* **Node.js y NPM** (Opcional, si deseas compilar assets con Vite)

---

## Instalación y Configuración

Sigue estos pasos para levantar el proyecto en tu máquina local:

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/ErickDeps/sistema_autenticacion_pedagogico.git
   cd sistema_autenticacion_pedagogico
   ```

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Configurar variables de entorno:**
   Duplica el archivo de ejemplo y genera la llave de encriptación de la aplicación.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos:**
   Abre el archivo `.env` y ajusta las credenciales de tu base de datos (por defecto Laravel 13 utiliza SQLite, pero puedes cambiarlo a MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_auth
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Ejecutar las migraciones:**
   Esto creará las tablas `users`, `sessions` y `password_reset_tokens` en tu base de datos.
   ```bash
   php artisan migrate
   ```

6. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   Abre tu navegador en `http://127.0.0.1:8000`.

---

## Flujo de Funcionamiento

### 1. Rutas (`routes/web.php`)
Las rutas están divididas usando los middlewares nativos de Laravel:
* `guest`: Solo permite el acceso a usuarios **no autenticados** (formularios de login y registro).
* `auth`: Protege las vistas privadas (como `/dashboard`). Si alguien intenta entrar sin sesión, es redirigido al login.

### 2. Registro de Usuarios (`RegisterController.php`)
1. Recibe los datos del formulario (`name`, `email`, `password`).
2. Valida que el correo sea único en la tabla `users` y que la contraseña esté confirmada (`password_confirmation`).
3. Encripta la contraseña automáticamente mediante el cast `'password' => 'hashed'` definido en `app/Models/User.php`.
4. Inicia la sesión del nuevo usuario con `Auth::login($user)` y lo redirige al panel principal.

### 3. Inicio y Cierre de Sesión (`LoginController.php`)
* **Login:** Utiliza `Auth::attempt($credentials)` para verificar el correo y el hash de la contraseña. Si es correcto, regenera el ID de sesión (`$request->session()->regenerate()`) para prevenir ataques de fijación de sesión.
* **Logout:** Cierra la sesión (`Auth::logout()`), invalida la sesión actual y regenera el token CSRF por seguridad.

---

## Rutas Disponibles

| Método | URI | Acción | Middleware | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/register` | `create` | `guest` | Muestra el formulario de registro |
| `POST` | `/register` | `store` | `guest` | Procesa y guarda el nuevo usuario |
| `GET` | `/login` | `create` | `guest` | Muestra el formulario de inicio de sesión |
| `POST` | `/login` | `store` | `guest` | Autentica al usuario |
| `POST` | `/logout` | `destroy` | `auth` | Cierra la sesión activa |
| `GET` | `/dashboard` | `index` | `auth` | Panel privado del usuario autenticado |

---

## Conceptos de Seguridad Incluidos

* **Protección CSRF:** Todos los formularios Blade incluyen la directiva `@csrf` para evitar peticiones falsificadas desde sitios externos.
* **Hashing de Contraseñas:** Nunca se guardan contraseñas en texto plano; se usa Bcrypt/Argon2 por defecto.
* **Validación de Formularios:** Uso de `$request->validate()` para filtrar datos maliciosos y mostrar errores amigables con `@error` en las vistas.

---

## Licencia

Este proyecto es de código abierto y está disponible bajo la [Licencia MIT](https://opensource.org).
