# Instalación y configuración

## Requisitos

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- MySQL.
- Extensión PHP `pdo_mysql`.

La aplicación y los tests utilizan MySQL. Los tests usan una base de datos independiente para no modificar los datos de desarrollo.

## Instalación

Desde la raíz del proyecto:

```bash
composer install
npm install
```

Crear el archivo de entorno:

```bash
copy .env.example .env
php artisan key:generate
```

## Configuración de MySQL

Crear una base de datos para CineHub y configurar el `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinehub
DB_USERNAME=root
DB_PASSWORD=
```

La contraseña real debe mantenerse fuera de Git.

Para ejecutar los tests, crea también una base de datos vacía llamada `cinehub_test` en el mismo servidor MySQL. Puedes hacerlo desde tu gestor de bases de datos o ejecutar:

```sql
CREATE DATABASE cinehub_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

PHPUnit usará las credenciales de conexión de `.env`, pero siempre se conectará a `cinehub_test`. Los tests recrean sus tablas, así que nunca asignes a esta variable el nombre de la base de datos de desarrollo ni uses en ella datos que quieras conservar.

## Base de datos y usuarios de prueba

Ejecutar:

```bash
php artisan migrate --seed
```

El seeding ejecuta únicamente `TmdbCatalogSeeder`. Importa películas y series desde TMDB si existen credenciales válidas; no crea usuarios ni datos de demostración.

Para importar desde TMDB, configura `TMDB_API_KEY` o `TMDB_API_TOKEN` en el `.env` local. El proyecto incluye el certificado CA en `storage/certs/cacert.pem`; la ruta se resuelve desde la raíz del proyecto, también si se ejecuta Artisan desde otra carpeta. No hace falta configurar certificados manualmente en PHP ni desactivar la verificación SSL.

La carga automática del catálogo continúa en segundo plano hasta 2040 títulos publicados (20 páginas de 102). Mantén un worker activo con `php artisan queue:work`.

Si las migraciones ya están ejecutadas, se puede ejecutar solo el seeder:

```bash
php artisan db:seed
```

Para reiniciar completamente la base de datos local:

```bash
php artisan migrate:fresh --seed
```

> Este comando elimina todas las tablas y datos existentes. Solo debe utilizarse en desarrollo.

Las cuentas de demostración han sido eliminadas. Crea usuarios mediante el registro de la aplicación.

## Ejecutar la aplicación

Para iniciar la web, Vite y el worker de cola necesarios para la importación automática:

```bash
composer run start
```

Este comando inicia la web, Vite y el worker que procesa los lotes del catálogo en segundo plano. Si se inicia cada servicio por separado, hay que mantener activos `php artisan serve`, `npm run dev` y `php artisan queue:work` en terminales distintas. Los registros de Laravel se guardan en `storage/logs/laravel.log`.

La aplicación estará disponible normalmente en `http://127.0.0.1:8000`.

## Ejecutar los tests

```bash
php artisan test
```

Los tests utilizan la base MySQL independiente `cinehub_test`, configurada en `phpunit.xml`. El usuario de MySQL definido en `.env` debe tener permisos sobre esa base.
