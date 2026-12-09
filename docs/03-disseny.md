# Disseny tècnic

## Arquitectura

CineHub és una aplicació web monolítica Laravel: les rutes web dirigeixen les peticions a controladors, els models Eloquent accedeixen a MySQL i les vistes Blade renderitzen HTML. La validació i l'autorització es fan al servidor; Vite compila els recursos frontend.

```mermaid
flowchart LR
    Browser[Navegador] --> Routes[Rutes web]
    Routes --> Middleware[Middleware auth i admin]
    Middleware --> Controllers[Controladors]
    Controllers --> Models[Models Eloquent]
    Models --> DB[(MySQL)]
    Controllers --> Views[Vistes Blade]
    Views --> Browser
    Controllers --> TMDB[Servei TMDB opcional]
    TMDB --> API[API de TMDB]
    Controllers --> Queue[Cua Laravel]
    Queue --> Jobs[Importació en lots]
```

Les rutes són a `routes/web.php`; els controladors s'organitzen en `Auth`, `Admin` i `User`. El middleware `auth` protegeix les funcions personals i `admin` protegeix el panell. La importació progressiva usa `AutoloadTmdbCatalog` a la cua configurada a Laravel.

## Diagrama entitat-relació

```mermaid
erDiagram
    USERS ||--o{ RATINGS : dona
    USERS ||--o{ REVIEWS : escriu
    USERS ||--o{ COMMENTS : escriu
    USERS ||--o{ WATCHLISTS : te
    TITLES ||--o{ RATINGS : rep
    TITLES ||--o{ REVIEWS : te
    TITLES ||--o{ CREDITS : inclou
    TITLES ||--o{ GENRE_TITLE : classifica
    GENRES ||--o{ GENRE_TITLE : agrupa
    PEOPLE ||--o{ CREDITS : participa
    REVIEWS ||--o{ COMMENTS : rep
    WATCHLISTS ||--o{ WATCHLIST_TITLE : conte
    TITLES ||--o{ WATCHLIST_TITLE : apareix
```

### Entitats i restriccions

- `users`: comptes, rol `user`/`admin` i dades de perfil.
- `titles`: pel·lícules i sèries, estat, dades de TMDB i proveïdors de streaming.
- `genres` i `genre_title`: gèneres i relació molts-a-molts amb títols.
- `people` i `credits`: persones i participació amb tipus de crèdit, personatge i ordre.
- `ratings`: puntuació d'1 a 10; restricció única per `user_id` i `title_id`.
- `reviews` i `comments`: ressenyes moderables i comentaris vinculats a una ressenya.
- `watchlists` i `watchlist_title`: llistes personals i continguts, sense duplicats per llista.

Les claus foranes eliminen en cascada les interaccions associades quan s'elimina el registre pare. Els camps i índexs exactes són a `database/migrations/`.

## Interfície web i contracte de rutes

El projecte no exposa una API REST JSON independent: el contracte públic és el de les rutes web i els formularis HTML.

| Àmbit | Mètode i ruta | Accés | Operació |
|---|---|---|---|
| Inici | `GET /` | Públic | Portada |
| Catàleg | `GET /explore` | Públic | Cerca i filtres |
| Fitxa pública | `GET /explore/{title}` | Públic | Detall publicat |
| Sorpresa | `GET /surprise` | Públic | Selecció de títol |
| Registre | `GET, POST /register` | Visitant | Crear compte |
| Sessió | `GET, POST /login`; `POST /logout` | Visitant / autenticat | Entrar i sortir |
| Recuperació de contrasenya | `GET, POST /forgot-password`; `GET /reset-password/{token}`; `POST /reset-password` | Visitant | Sol·licitar i completar restabliment |
| Perfil | `GET, PUT /profile` | Autenticat | Consultar i actualitzar |
| Suggeriments | `GET /catalog/suggestions` | Autenticat | Consultar suggeriments de catàleg |
| Fitxa autenticada | `GET /titles/{title}` | Autenticat | Consultar detall i interaccions |
| Interaccions | `POST /titles/{title}/rating`; `POST /titles/{title}/reviews` | Autenticat | Puntuar i ressenyar |
| Ressenyes i comentaris | `PUT, DELETE /reviews/{review}`; `POST /reviews/{review}/comments`; `PUT, DELETE /comments/{comment}` | Autenticat | Gestionar ressenyes i comentaris propis |
| Llistes | `GET, POST /my-lists`; `DELETE /my-lists/{watchlist}`; `POST, DELETE /titles/{title}/lists` | Autenticat | Gestionar llistes personals |
| Administració | `/admin/*` | `auth` + `admin` | CRUD de catàleg, usuaris i moderació |
| Importació | `GET /admin/tmdb`; `POST /admin/tmdb/import` | `auth` + `admin` | Cerca i importació manual |

El detall complet i les rutes de recursos es poden consultar amb `php artisan route:list`.

## Integració TMDB

`TmdbService` configura l'accés amb `TMDB_API_KEY` (v3) o `TMDB_API_TOKEN` (v4). `TmdbTitleImporter` importa i actualitza títols, gèneres, persones, crèdits i proveïdors de reproducció. El seeder importa el primer lot; quan hi ha credencials, la navegació pot encolar lots posteriors, amb un màxim de 2.040 títols i lots de 102. La importació necessita un worker de cua actiu.

## Configuració sensible

Les credencials es guarden al `.env`, que no s'ha de publicar. `.env.example` conté només valors de mostra. Les instruccions de configuració són a [obtenir-api.md](./obtener-api.md).
