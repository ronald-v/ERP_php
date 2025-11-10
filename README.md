# 🚀 API Backend - ERP MiEmpresa

Este proyecto es un **backend en Laravel** diseñado para gestionar autenticación, usuarios, terceros y empresas, con enfoque en **escalabilidad, seguridad y buenas prácticas RESTful**.

---

## 📌 Requisitos Previos

Antes de iniciar asegúrate de tener instalado:

- [PHP ^8.1](https://www.php.net/downloads.php)  
- [Composer](https://getcomposer.org/)  
- [MySQL ^8.0](https://dev.mysql.com/downloads/)  
- [Laravel ^10.x](https://laravel.com/docs/10.x)  

---

## ⚙️ Instalación

1. Clona este repositorio:

   `git clone https://github.com/usuario/erp-backend.git`
   `cd erp-backend`

2. Instala las dependencias:

    `composer install`

3. Copia el archivo .env.example a .env y configura:

    `cp .env.example .env`
    - Configura al menos estas variables:

    - `APP_NAME=api`
    - `APP_ENV=local`
    - `APP_KEY=base64:GENERADO_AQUI`
    - `APP_DEBUG=true`
    - `APP_URL=http://127.0.0.1:8000`
    - `DB_CONNECTION=mysql`
    - `DB_HOST=127.0.0.1`
    - `DB_PORT=3306`
    - `DB_DATABASE=erpmiempresa`
    - `DB_USERNAME=root`
    - `DB_PASSWORD=tu_password`

4. Genera la clave de la aplicación:

php artisan key:generate


Ejecuta migraciones y seeders (si están definidos):

php artisan migrate --seed

▶️ Ejecución

Levanta el servidor local:

php artisan serve


La API estará disponible en:

http://127.0.0.1:8000/api/v1

🔑 Autenticación

Se utiliza JWT (JSON Web Token) para proteger los endpoints.
Instala el paquete:

composer require tymon/jwt-auth


Genera la clave secreta:

php artisan jwt:secret


Agrega el token en los headers de Postman o cliente HTTP:

Authorization: Bearer TU_TOKEN
Accept: application/json

📚 Endpoints Disponibles
✅ Auth

GET /api/v1/auth/ping → Prueba de conexión a la API.

POST /api/v1/auth/login → Retorna un token JWT.

{
  "email": "usuario@miempresa.com",
  "password": "123456",
  "business": "900509601"
}


POST /api/v1/auth/refresh → Refresca el token.

POST /api/v1/auth/logout → Invalida el token.

✅ Business

GET /api/v1/businesses → Lista todas las empresas.

GET /api/v1/businesses/{id} → Consulta por ID.

GET /api/v1/businesses/{email} → Consulta por email.

✅ Users

GET /api/v1/users/{email}/business/{business} → Obtiene datos de usuario + empresa.

✅ Thirds

POST /api/v1/thirds/cu → Crea o actualiza tercero dinámicamente.

GET /api/v1/thirds/list/{opt}/{nit} → Lista terceros por filtros.

🛡️ Seguridad

Autenticación con JWT.

Middleware para rate-limit (throttle:60,1).

Encabezados de seguridad (secure.headers).

Soporte para HTTPS en despliegue.

🚀 Despliegue

Configura en tu hosting (ejemplo: Hostinger o VPS)

Sube el proyecto vía Git o FTP.

Ejecuta:

composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache


Configura la carpeta public/ como raíz del dominio o subdominio.

📂 Estructura del Proyecto
app/
 ├── Http/
 │   ├── Controllers/   # Controladores REST
 │   ├── Middleware/    # Middlewares personalizados
 │   └── Requests/      # Validaciones
 ├── Models/            # Modelos Eloquent
 └── Services/          # Lógica de negocio
routes/
 ├── api.php            # Rutas de la API
 └── web.php            # Rutas web