# Com obtenir credencials de TMDB

1. Crea un compte o inicia sessió a [themoviedb.org](https://www.themoviedb.org/).
2. Des d'un navegador d'escriptori, obre la [configuració de l'API](https://www.themoviedb.org/settings/api).
3. Sol·licita una credencial per a ús de desenvolupament, completa la informació de l'aplicació i accepta les condicions d'ús de TMDB.
4. Copia una de les credencials següents:
   - **API Key (v3)**, o bé
   - **API Read Access Token (v4)**.

## Configuració a CineHub

Obre el fitxer `.env` de CineHub i configura **només una** de les opcions següents.

Per utilitzar la clau v3:

```dotenv
TMDB_API_KEY=la_teva_clau_v3
TMDB_API_TOKEN=
```

Per utilitzar el token v4:

```dotenv
TMDB_API_KEY=
TMDB_API_TOKEN=el_teu_token_de_lectura_v4
```

Desa el fitxer i executa el seeder per iniciar la importació:

```bash
php artisan config:clear
php artisan db:seed
```

La importació s'executa en iniciar els seeders. TMDB és opcional: sense credencials, `TmdbCatalogSeeder` no importa títols, però `UsersSeeder` crea els comptes locals de mostra. Per disposar de contingut al catàleg, configura TMDB o afegeix títols des del panell d'administració.

## Seguretat i condicions d'ús

- No comparteixis la clau ni el token, ni els publiquis a GitHub.
- El fitxer `.env` conté secrets i no s'ha d'afegir al repositori.
- No incloguis credencials reals a `.env.example`, a la documentació pública, als commits ni a les captures.
- Respecta les [condicions d'ús de l'API de TMDB](https://www.themoviedb.org/documentation/api/terms-of-use) i els requisits d'atribució que estableixen.

