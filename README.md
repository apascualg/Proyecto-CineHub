# CineHub

## Descripció

CineHub és una aplicació web per explorar i gestionar un catàleg de pel·lícules i sèries. Cada títol disposa d'una fitxa amb informació com la sinopsi, els gèneres, el repartiment, les valoracions i les plataformes de reproducció disponibles.

Els visitants poden consultar el catàleg públic, cercar títols i aplicar filtres. En crear un compte, poden puntuar pel·lícules i sèries, escriure ressenyes i comentaris, editar el perfil i organitzar els títols en llistes personals. Les ressenyes passen per moderació abans de mostrar-se públicament.

El personal administrador pot gestionar el catàleg, els gèneres, les persones, els crèdits i els usuaris, a més de moderar les ressenyes. Els títols es poden afegir des del panell o importar opcionalment des de TMDB. CineHub s'executa i es presenta en local; no ofereix funcions d'intel·ligència artificial als usuaris.

| Dada | Informació |
|---|---|
| Desplegament | No hi ha cap URL pública: l'aplicació s'executa i es presenta en local. |
| Tecnologies | Laravel 13, PHP 8.3 o superior, Blade, MySQL, Vite, Tailwind CSS 4 i Node.js. |
| Eines d'IA | GitHub Copilot s'ha utilitzat com a eina d'assistència durant el desenvolupament i la documentació. CineHub no ofereix funcions d'IA als usuaris. |
| Autors | Adrián i Eric. |

## Captures

| Inici públic | Catàleg autenticat | Administració |
|---|---|---|
| ![Inici públic de CineHub](./docs/img/inicio-usuario-invitado.png) | ![Catàleg autenticat amb filtres](./docs/img/filtros2.png) | ![Panell d'administració](./docs/img/adminstracion2.png) |

El [manual d'usuari](./docs/05-manual-usuari.md) inclou instruccions i captures per als diferents rols.

## Funcionalitats principals

- Catàleg públic de pel·lícules i sèries amb cerca, filtres i paginació.
- Fitxes de títols amb informació, crèdits i plataformes de reproducció disponibles.
- Comptes d'usuari, perfil, valoracions, ressenyes moderables, comentaris i llistes personals.
- Panell d'administració per gestionar el catàleg i moderar ressenyes.
- Importació opcional de dades des de TMDB.

## Documentació

- [Proposta inicial](./docs/01-proposta.md)
- [Requisits i criteris d'acceptació](./docs/02-requisits.md)
- [Disseny tècnic, diagrama ER i rutes](./docs/03-disseny.md)
- [Instal·lació local](./docs/04-installacio.md)
- [Manual d'usuari](./docs/05-manual-usuari.md)
- [Proves i resultats](./docs/06-proves.md)
- [Registre d'ús d'IA](./docs/registre-ia.md)
- [Configuració de TMDB](./docs/obtener-api.md)
- [Registre de versions](./CHANGELOG.md)

## Instal·lació ràpida

### Requisits

- PHP 8.3 o superior, Composer i les extensions `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `session`, `tokenizer` i `xml`.
- Node.js `^20.19.0` o `>=22.12.0` i npm.
- MySQL en execució.
- Credencials de TMDB només si vols importar-ne el catàleg.

### Preparació

Obre un terminal i situa't a la carpeta on vulguis que es creï `Proyecto-CineHub` (per exemple, la carpeta on deses els teus projectes). Executa-hi aquestes ordres:

```bash
git clone https://github.com/apascualg/Proyecto-CineHub.git
cd Proyecto-CineHub
```

No cal crear abans un projecte Laravel ni una carpeta `Proyecto-CineHub`: el repositori ja conté l'aplicació i `git clone` crea la carpeta del projecte.

Instal·la les dependències:

```bash
composer install
npm install
```

Crea el fitxer `.env`. A PowerShell:

```powershell
Copy-Item .env.example .env
```

A macOS o Linux:

```bash
cp .env.example .env
```

Crea una base de dades MySQL anomenada `cinehub` i configura les credencials a `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinehub
DB_USERNAME=root
DB_PASSWORD=
```

Genera la clau de l'aplicació i prepara la base de dades:

```bash
php artisan key:generate
php artisan migrate --seed
```

TMDB és opcional. Si configures `TMDB_API_KEY` o `TMDB_API_TOKEN`, el seeder pot importar títols. Consulta la [guia de configuració de TMDB](./docs/obtener-api.md).

### Execució

Inicia Laravel, Vite i el worker de la cua amb:

```bash
composer run start
```

Obre `http://127.0.0.1:8000` al navegador. Per compilar els recursos frontend per a producció, executa `npm run build`.

Per executar les proves, prepara a MySQL una base de dades anomenada `cinehub_test` i executa:

```bash
php artisan test
```

> **Atenció:** `php artisan migrate:fresh --seed` elimina totes les taules i les seves dades abans de tornar-les a crear. Fes-lo servir només en una base de dades de desenvolupament.

## Usuaris de mostra

Després d'executar `php artisan migrate --seed`, pots iniciar sessió amb aquests comptes:

| Rol | Correu electrònic | Contrasenya |
|---|---|---|
| Administrador | `admin@cinehub.test` | `password` |
| Administrador root | `root@cinehub.test` | `root` |
| Usuari | `user@cinehub.test` | `password` |

Aquests comptes són només per a demostracions locals. No els utilitzis en un entorn públic o de producció.

