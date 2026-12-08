# Cómo obtener una API de TMDB

1. Crea una cuenta o inicia sesión en [themoviedb.org](https://www.themoviedb.org/).
2. Desde un navegador de escritorio, abre [Configuración de API](https://www.themoviedb.org/settings/api).
3. Solicita una clave de API para uso de desarrollador, completa la información de la aplicación y acepta los términos de uso de TMDB.
4. Copia una de estas credenciales:
   - **API Key (v3)**, o
   - **API Read Access Token (v4)**.

## Configuración en CineHub

Abre el archivo `.env` de CineHub y configura **solo una** de las opciones siguientes:

Para usar la clave v3:

```dotenv
TMDB_API_KEY=tu_clave_v3
TMDB_API_TOKEN=
```

Para usar el token v4:

```dotenv
TMDB_API_KEY=
TMDB_API_TOKEN=tu_token_de_lectura_v4
```

Guarda el archivo y ejecuta el seeder para importar el catálogo:

```bash
php artisan config:clear
php artisan db:seed
```

La importación solo se realiza al ejecutar los seeders. TMDB es opcional: sin credenciales, `TmdbCatalogSeeder` no carga títulos; `UsersSeeder` sí crea las cuentas locales de ejemplo. Para navegar por un catálogo, configura TMDB o añade títulos a la base de datos.

## Seguridad y uso

- No compartas la clave o el token ni los publiques en GitHub. El archivo `.env` contiene secretos y no debe añadirse al repositorio.
- No pongas credenciales reales en `.env.example`, documentación pública, commits o capturas.
- Respeta los [términos de uso de la API de TMDB](https://www.themoviedb.org/documentation/api/terms-of-use) y los requisitos de atribución que establecen.
