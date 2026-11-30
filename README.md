# CineHub

## Guía de instalación

### Requisitos previos
- [API de TMDB](./docs/obtener-api.md)
- PHP 8.3 o superior, con las extensiones `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml` y `pdo_mysql`.
- Composer.
- Node.js `^20.19.0` o `>=22.12.0` y npm.
- MySQL en ejecución.

### Instalar y configurar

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

Genera la clave de la aplicación y prepara la base de datos con los datos de demostración:

```bash
php artisan key:generate
php artisan migrate --seed
# La importación desde TMDB puede tardar unos minutos.
```

Otros comandos para la base de datos:

```bash
php artisan migrate
```

Aplica las migraciones pendientes sin borrar los datos existentes. Para reiniciar por completo la base de datos local y volver a cargar los datos de demostración:

```bash
php artisan migrate:fresh --seed
```

> **Atención:** `migrate:fresh` elimina todas las tablas y sus datos antes de crearlas de nuevo. Úsalo solo en desarrollo y cuando quieras reiniciar la base de datos.

Si Git muestra un error de `dubious ownership`, puedes marcar como seguro el directorio concreto del repositorio:

```bash
git config --global --add safe.directory E:/IA/Projecte-Vibecoding
```

La ruta debe ser la ruta absoluta de la carpeta del repositorio en tu equipo. Este ajuste confía ese repositorio para Git; no indica que todo el dispositivo sea seguro. No lo añadas si Git no muestra ese error.

Para iniciar la aplicación, Laravel, el servidor de Vite y el worker de colas, ejecuta:

```bash
composer run start
```

Este script inicia el servidor de Laravel, el worker de colas y Vite. Abre `http://127.0.0.1:8000` en el navegador. Si prefieres iniciar solo el servidor de Laravel, ejecuta `php artisan serve` y, en otra terminal, `npm run dev`. Para generar los recursos frontend antes de iniciar la aplicación, ejecuta `npm run build`. La integración con TMDB es opcional; solo se necesita configurar una clave o token en `.env` para importar su catálogo.

## 1. Descripción del proyecto

**CineHub** es una aplicación web inspirada en Filmaffinity e IMDb para consultar películas y series, valorar contenidos y organizar una biblioteca personal.

La aplicación permite a los usuarios descubrir información sobre películas y series, consultar sus fichas, escribir reseñas, puntuar contenidos y crear listas personales. No ofrece funciones de recomendación ni ninguna otra función de inteligencia artificial para el usuario final.


El proyecto no requiere despliegue en Internet. La aplicación se ejecuta y se demuestra en un entorno local durante la presentación.

## 2. Objetivos

### Objetivo general

Desarrollar una aplicación web funcional para gestionar y valorar un catálogo de películas y series utilizando Laravel como backend, una base de datos relacional y GitHub como plataforma de control de versiones.

### Objetivos específicos

- Implementar una aplicación con arquitectura organizada y mantenible.
- Crear un catálogo de películas y series.
- Permitir la búsqueda y filtrado de contenidos.
- Implementar autenticación de usuarios.
- Permitir valoraciones y reseñas.
- Permitir la creación de listas personales.
- Crear un panel de administración básico.
- Aplicar validaciones y permisos.
- Utilizar migraciones, seeders, factories y tests de Laravel.
- Mantener las credenciales fuera del repositorio.
- Documentar la instalación, configuración y uso del proyecto.

## 3. Funcionalidades de la aplicación

### 3.1 Usuarios

- Registro de usuario.
- Inicio de sesión.
- Cierre de sesión.
- Recuperación de contraseña, si se desea incluir.
- Edición del perfil.
- Consulta de las reseñas y valoraciones realizadas.

### 3.2 Catálogo

Cada contenido puede ser una película o una serie.

La ficha de un contenido muestra:

- Título.
- Título original.
- Tipo: película o serie.
- Sinopsis.
- Fecha de estreno.
- Duración o número de temporadas.
- Puntuación media de los usuarios.
- Póster.
- Imagen de portada.
- Tráiler, si existe.
- Géneros.
- Director o creador.
- Reparto principal.
- Reseñas de los usuarios.

### 3.3 Búsqueda y filtros

Los usuarios pueden buscar contenidos por título y aplicar filtros por:

- Tipo de contenido.
- Género.
- Año de estreno.
- Puntuación media.
- Estado de publicación.

Los resultados se muestran paginados para evitar cargar todo el catálogo en una única petición.

### 3.4 Valoraciones

Los usuarios autenticados pueden puntuar una película o serie con una puntuación de 1 a 10.

Reglas:

- Un usuario solo tiene una valoración activa por contenido.
- Si vuelve a valorar el mismo contenido, se actualiza la valoración anterior.
- La puntuación media se calcula a partir de las valoraciones existentes.
- Las valoraciones pertenecen a usuarios y contenidos válidos.

### 3.5 Reseñas y comentarios

Los usuarios autenticados pueden escribir una reseña sobre una película o serie.

La reseña tiene:

- Título opcional.
- Texto.
- Fecha de publicación.
- Fecha de modificación.
- Estado de moderación.

El usuario puede editar o eliminar sus propias reseñas. El administrador puede ocultar o eliminar reseñas que incumplen las normas de la aplicación.

### 3.6 Listas personales

Cada usuario puede organizar contenidos mediante listas como:

- Favoritos.
- Pendientes de ver.
- Vistos.

Para evitar duplicados, un mismo contenido no aparece más de una vez en la misma lista del mismo usuario.

El usuario también puede crear listas personalizadas, por ejemplo, “Películas para el verano” o “Series pendientes”.

### 3.7 Panel de administración

El administrador puede:

- Crear películas y series.
- Editar contenidos.
- Eliminar o desactivar contenidos.
- Gestionar géneros.
- Gestionar personas del reparto.
- Consultar usuarios.
- Moderar reseñas.
- Revisar estadísticas básicas del catálogo.

El acceso al panel está protegido mediante roles y middleware de autorización.

## 4. Funciones que no incluye el proyecto

Para mantener claramente definido el alcance, CineHub no incluye:

- Recomendaciones generadas por inteligencia artificial.
- Chatbot.
- Búsqueda semántica.
- Resúmenes generados automáticamente.
- Clasificación automática de películas.
- Análisis automático de sentimientos.
- Funciones de IA visibles para los usuarios.
- Despliegue obligatorio en Internet.

## Fuente de datos del catálogo

CineHub permite importar el catálogo desde TMDB cuando se configuran credenciales. Para ello, utiliza una clave v3 (`TMDB_API_KEY`) o un token de lectura v4 (`TMDB_API_TOKEN`) en `.env`. La integración con TMDB es opcional y no constituye una función de inteligencia artificial.

El archivo `.env` está incluido en `.gitignore`; el repositorio solo contiene `.env.example`. No incluyas credenciales reales en commits, issues ni documentación pública. Consulta la [guía para obtener una API de TMDB](./docs/obtener-api.md).

## Importación de catálogo

La aplicación puede importar el catálogo desde TMDB. Después de configurar MySQL y las credenciales de TMDB, ejecutar:

```bash
php artisan migrate --seed
```

Si las migraciones ya están ejecutadas:

```bash
php artisan db:seed
```

Si `TMDB_API_KEY` o
`TMDB_API_TOKEN` están configurados en `.env`, también se importa el catálogo
de películas y series desde TMDB.

Al abrir inicio o catálogo, CineHub importa títulos automáticamente en lotes de 102 hasta alcanzar un máximo de 2040. La importación se ejecuta en segundo plano. Mantén un worker de cola activo:

```bash
php artisan queue:work
```
