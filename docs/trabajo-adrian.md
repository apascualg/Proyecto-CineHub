# Aportacions d'Adrián

## Àmbit

Backend del catàleg, autenticació, permisos, panell d'administració i importació de dades.

## Treball lliurat

- Registre, inici i tancament de sessió, perfil i rols `user` i `admin`.
- Catàleg públic amb cerca, filtres i paginació.
- Administració de títols, gèneres, persones, crèdits, usuaris i moderació.
- Integració opcional de TMDB amb importació incremental i deduplicació.
- Migracions, models, factories, seeders i proves relacionades.

Les rutes estan integrades a `routes/web.php`; l'arquitectura i els requisits es descriuen a [disseny](./03-disseny.md) i [requisits](./02-requisits.md).
