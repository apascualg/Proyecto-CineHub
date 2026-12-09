# Instal·lació local

## Requisits

- PHP 8.3 o superior i les extensions indicades al [README](../README.md).
- Composer, Node.js `^20.19.0` o `>=22.12.0`, i npm.
- MySQL en execució i una base de dades local.
- Credencial TMDB v3 o v4 només si es vol importar el catàleg extern.

## Passos

1. Obre un terminal a la carpeta pare on vulguis desar el projecte. No cal crear abans un projecte Laravel ni una carpeta `Proyecto-CineHub`: el repositori ja conté l'aplicació. Executa les ordres següents des d'aquesta carpeta pare; `git clone` crearà la carpeta del projecte:

   ```bash
   git clone https://github.com/apascualg/Proyecto-CineHub.git
   cd Proyecto-CineHub
   ```

2. Instal·la dependències:

   ```bash
   composer install
   npm install
   ```

3. Crea la configuració local:

   ```powershell
   Copy-Item .env.example .env
   ```

   A macOS o Linux, fes servir `cp .env.example .env`. Configura a `.env` la base de dades MySQL, per exemple `DB_DATABASE=cinehub`, `DB_USERNAME` i `DB_PASSWORD`. Si faràs servir TMDB, configura només una credencial, `TMDB_API_KEY` o `TMDB_API_TOKEN`.

4. Genera la clau de l'aplicació, crea l'esquema i executa els seeders:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

   Els seeders creen els comptes locals de mostra. Si TMDB està configurat, també s'importa un primer lot. Sense credencials, cal afegir títols des de l'administració o configurar TMDB per tenir contingut al catàleg.

5. Inicia l'aplicació i els serveis necessaris:

   ```bash
   composer run start
   ```

   L'script inicia el servidor Laravel, el worker de cua i Vite. Obre `http://127.0.0.1:8000`. No cal executar `php artisan serve` ni `npm run dev` en altres terminals.

## Base de dades de proves

PHPUnit configura `DB_DATABASE=cinehub_test` i força les credencials TMDB buides. Crea aquesta base de dades a MySQL abans d'executar `php artisan test`; no apuntis les proves a una base de dades amb dades que vulguis conservar.

## Comandes útils

- `php artisan migrate`: aplica migracions pendents sense esborrar dades.
- `php artisan db:seed`: torna a executar els seeders.
- `php artisan migrate:fresh --seed`: elimina totes les taules i dades de la base seleccionada i les recrea; només per a desenvolupament.
- `php artisan route:list`: mostra les rutes registrades.
