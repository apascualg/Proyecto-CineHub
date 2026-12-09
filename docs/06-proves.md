# Proves i resultats

## Execució

Des de l'arrel del repositori:

```bash
php artisan test
```

PHPUnit executa les suites `Unit` i `Feature` definides a `phpunit.xml`. La configuració de proves selecciona MySQL amb la base `cinehub_test`, fa servir la cua síncrona i buida les credencials TMDB. Crea prèviament aquesta base de dades, tal com indica [instal·lació](./04-installacio.md).

## Fluxos de proves d'acceptació

| Flux | Passos representatius | Resultat esperat |
|---|---|---|
| Visitant | Obrir `/`, cercar a `/explore`, filtrar i obrir un títol | Només es mostren continguts publicats; els resultats conserven filtres i paginació |
| Usuari | Registrar-se, iniciar sessió, puntuar i tornar a puntuar un títol | Rol `user`; una sola puntuació per títol i la segona tramesa l'actualitza |
| Ressenya i comentaris | Crear una ressenya, consultar-la com a autor i afegir comentaris quan sigui visible | La ressenya nova queda pendent; no es pot gestionar contingut d'altres usuaris |
| Llistes | Afegir un títol a una llista, repetir l'acció i retirar-lo | No hi ha duplicats i només el propietari pot gestionar les seves llistes |
| Administrador | Entrar a `/admin`, gestionar el catàleg i moderar una ressenya | Admin autoritzat; usuari normal rep HTTP 403 |
| TMDB | Executar seeders amb credencials buides i respostes HTTP simulades | Sense credencials no hi ha peticions externes; les respostes simulades importen sense duplicar |

Els fluxos també estan coberts per proves unitàries i funcionals de control d'accés, validació, catàleg, interaccions, llistes, administració, seeders i importació de TMDB.

## Resultats registrats

Execució completa del **9 de desembre de 2026**:

```text
91 proves superades
394 assercions
```

Les comprovacions addicionals inclouen les rutes (`php artisan route:list`), les vistes (`php artisan view:cache`) i els recursos frontend (`npm run build`). Consulta el [registre d'IA](./registre-ia.md) per al context de canvis anteriors.
