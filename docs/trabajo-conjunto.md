# Treball conjunt

## Resultat

CineHub és una aplicació Laravel amb vistes Blade i MySQL, preparada per executar-se i demostrar-se en local. No té desplegament públic obligatori.

Inclou autenticació i rols, catàleg amb filtres, administració, importació opcional de TMDB, valoracions, ressenyes moderables, comentaris i llistes personals.

## Aportacions

- **Adrián:** autenticació, rols, catàleg, administració, dades inicials i integració amb TMDB.
- **Eric:** interfície, fitxes, valoracions, ressenyes, comentaris, llistes i perfil.
- **Conjunt:** integració de les rutes, revisió de permisos, proves i documentació.

Les rutes integrades es defineixen a `routes/web.php`. Els requisits, el disseny, la instal·lació i els resultats de proves són als documents vinculats des del [README](../README.md).

## Verificació

L'última execució completa, el 9 de desembre de 2026, va superar 91 proves i 394 assertions. Els detalls són al [document de proves](./06-proves.md).
