## Guía de instalación
### Requisitos previos
- API de TMDB (opcional): [guía de configuración](./obtener-api.md)
- PHP 8.3 o superior, con las extensiones `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml` y `pdo_mysql`.
- Node.js `^20.19.0` o `>=22.12.0`.
- MySQL en ejecución.

### Instalar y configurar

Descargamos este proyecto con la siguiente comanda:
```bash
git clone https://github.com/apascualg/Proyecto-CineHub.git
```
Desde la carpeta raíz del proyecto, instala las dependencias de PHP y JavaScript:

```bash
composer install
npm install
```

Crea el archivo de entorno. En PowerShell:

```powershell
Copy-Item .env.example .env
```

En macOS o Linux:

```bash
cp .env.example .env
```

Crea una base de datos MySQL llamada `cinehub` y configura en `.env` sus credenciales:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinehub
DB_USERNAME=root
DB_PASSWORD=
```

Genera la clave, crea las tablas y ejecuta el seeder. Si configuras credenciales de TMDB en `.env`, este importa títulos desde TMDB:

```bash
php artisan key:generate
php artisan migrate --seed
# La importación desde TMDB puede tardar unos minutos.
```

Para aplicar solo las migraciones, sin ejecutar el seeder:

```bash
php artisan migrate
```

`php artisan migrate` aplica las migraciones pendientes sin borrar los datos existentes. Para reconstruir la base de datos local y volver a ejecutar el seeder:

```bash
php artisan migrate:fresh --seed
```

> **Atención:** `migrate:fresh` elimina todas las tablas y sus datos antes de crearlas de nuevo. Úsalo solo en desarrollo. La importación de títulos requiere credenciales de TMDB.

Si Git muestra un error de `dubious ownership`, puedes marcar como seguro el directorio concreto del repositorio:

```bash
git config --global --add safe.directory "D:/ruta/al/repositorio"
```

La ruta debe ser la ruta absoluta de la carpeta del repositorio en tu equipo. Este ajuste confía ese repositorio para Git; no indica que todo el dispositivo sea seguro. No lo añadas si Git no muestra ese error.

Para iniciar la aplicación, Laravel, el servidor de Vite y el worker de colas, ejecuta:

```bash
composer run start
```

Este script inicia el servidor de Laravel, el worker de colas y Vite. Abre `http://127.0.0.1:8000` en el navegador. Si prefieres iniciar solo el servidor de Laravel, ejecuta `php artisan serve` y, en otra terminal, `npm run dev`. Para generar los recursos frontend antes de iniciar la aplicación, ejecuta `npm run build`. La integración con TMDB es opcional; solo se necesita configurar una clave o token en `.env` para importar su catálogo.
