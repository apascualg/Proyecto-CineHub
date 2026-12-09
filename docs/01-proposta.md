# CineHub

## 1. Descripció del projecte

**CineHub** serà una aplicació web inspirada en Filmaffinity i IMDb per consultar pel·lícules i sèries, valorar continguts i organitzar una biblioteca personal.

L'aplicació permetrà als usuaris descobrir informació sobre pel·lícules i sèries, consultar-ne les fitxes, escriure ressenyes, puntuar continguts i crear llistes personals. No tindrà funcions de recomanació ni cap altra funció d'intel·ligència artificial per a l'usuari final.

La intel·ligència artificial s'utilitzarà únicament com a eina de suport durant el desenvolupament del projecte, per exemple, per ajudar a generar codi, proposar proves, revisar errors i redactar documentació.

El projecte no requereix desplegament a Internet. L'aplicació s'executarà i es demostrarà en un entorn local durant la presentació.

## 2. Objectius

### Objectiu general

Desenvolupar una aplicació web funcional per gestionar i valorar un catàleg de pel·lícules i sèries utilitzant Laravel com a backend, una base de dades relacional i GitHub com a plataforma de control de versions.

### Objectius específics

- Implementar una aplicació amb una arquitectura organitzada i fàcil de mantenir.
- Crear un catàleg de pel·lícules i sèries.
- Permetre la cerca i el filtratge de continguts.
- Implementar l'autenticació d'usuaris.
- Permetre valoracions i ressenyes.
- Permetre la creació de llistes personals.
- Crear un panell d'administració bàsic.
- Aplicar validacions i permisos.
- Utilitzar migracions, seeders, factories i proves de Laravel.
- Mantenir les credencials fora del repositori.
- Documentar la instal·lació, la configuració i l'ús del projecte.

## 3. Requisits tecnològics

### Backend

- Laravel.
- PHP compatible amb la versió de Laravel escollida.
- ORM Eloquent de Laravel.
- Migracions de Laravel.
- Seeders i factories de Laravel.
- Laravel Sanctum si s'exposa una API autenticada.

### Frontend

El frontend serà de lliure elecció. Es proposa una d'aquestes opcions:

- Blade + Livewire, per reduir la complexitat i mantenir-ho tot dins de Laravel.
- Vue + Inertia.js, per obtenir una interfície més dinàmica.

L'opció recomanada per a aquest projecte és **Blade + Livewire**, perquè permet desenvolupar una aplicació completa amb Laravel sense haver de mantenir un frontend i un backend completament separats.

### Base de dades

S'utilitzarà una base de dades relacional. Les opcions vàlides són:

- MySQL.
- PostgreSQL.
- SQLite.

Per al desenvolupament local es recomana **SQLite** per la seva senzillesa. També es pot utilitzar MySQL si es vol demostrar una configuració més propera a un entorn professional.

### Control de versions

El projecte utilitzarà GitHub obligatòriament per a:

- Allotjar el codi font.
- Gestionar branques.
- Registrar els canvis mitjançant commits.
- Crear issues.
- Organitzar la feina.
- Revisar els canvis mitjançant pull requests.
- Executar comprovacions automàtiques amb GitHub Actions.

## 4. Funcionalitats de l'aplicació

### 4.1 Usuaris

- Registre d'usuari.
- Inici de sessió.
- Tancament de sessió.
- Recuperació de contrasenya, si es vol incloure.
- Edició del perfil.
- Consulta de les ressenyes i valoracions realitzades.

### 4.2 Catàleg

Cada contingut podrà ser una pel·lícula o una sèrie.

La fitxa d'un contingut podrà mostrar:

- Títol.
- Títol original.
- Tipus: pel·lícula o sèrie.
- Sinopsi.
- Data d'estrena.
- Durada o nombre de temporades.
- Puntuació mitjana dels usuaris.
- Pòster.
- Imatge de portada.
- Tràiler, si n'hi ha.
- Gèneres.
- Director o creador.
- Repartiment principal.
- Ressenyes dels usuaris.

### 4.3 Cerca i filtres

Els usuaris podran cercar continguts per títol i aplicar filtres per:

- Tipus de contingut.
- Gènere.
- Any d'estrena.
- Puntuació mitjana.
- Estat de publicació.

Els resultats es mostraran paginats per evitar carregar tot el catàleg en una única petició.

### 4.4 Valoracions

Els usuaris autenticats podran puntuar una pel·lícula o una sèrie amb una puntuació de l'1 al 10.

Regles:

- Un usuari només tindrà una valoració activa per contingut.
- Si torna a valorar el mateix contingut, s'actualitzarà la valoració anterior.
- La puntuació mitjana es calcularà a partir de les valoracions existents.
- Les valoracions hauran de pertànyer a usuaris i continguts vàlids.

### 4.5 Ressenyes i comentaris

Els usuaris autenticats podran escriure una ressenya sobre una pel·lícula o una sèrie.

La ressenya tindrà:

- Títol opcional.
- Text.
- Data de publicació.
- Data de modificació.
- Estat de moderació.

L'usuari podrà editar o eliminar les seves pròpies ressenyes. L'administrador podrà ocultar o eliminar ressenyes que incompleixin les normes de l'aplicació.

### 4.6 Llistes personals

Cada usuari podrà organitzar continguts mitjançant llistes com ara:

- Preferits.
- Pendents de veure.
- Vistos.

Per evitar duplicats, un mateix contingut no podrà aparèixer dues vegades a la mateixa llista del mateix usuari.

També es podrà permetre que l'usuari creï llistes personalitzades, per exemple, «Pel·lícules per a l'estiu» o «Sèries pendents».

### 4.7 Panell d'administració

L'administrador podrà:

- Crear pel·lícules i sèries.
- Editar continguts.
- Eliminar o desactivar continguts.
- Gestionar gèneres.
- Gestionar persones del repartiment.
- Consultar usuaris.
- Moderar ressenyes.
- Revisar estadístiques bàsiques del catàleg.

L'accés al panell es protegirà mitjançant rols i middleware d'autorització.

## 5. Funcions que no tindrà el projecte

Per mantenir l'abast ben definit, CineHub no inclourà:

- Recomanacions generades per intel·ligència artificial.
- Xatbot.
- Cerca semàntica.
- Resums generats automàticament.
- Classificació automàtica de pel·lícules.
- Anàlisi automàtica de sentiments.
- Funcions d'IA visibles per als usuaris.
- Desplegament obligatori a Internet.

La intel·ligència artificial només s'utilitzarà durant el desenvolupament com a eina d'assistència.

## 6. Font de dades del catàleg

Es poden utilitzar dues estratègies:

### Opció A: catàleg propi

L'administrador introduirà les pel·lícules, les sèries, els gèneres i les persones des del panell d'administració. Aquesta opció no necessita cap API externa i simplifica la gestió de credencials.

### Opció B: importació des de TMDB

Es podrà utilitzar l'API de TMDB per importar dades cinematogràfiques. En aquest cas:

- La clau es desarà al fitxer `.env`.
- El fitxer `.env` s'inclourà a `.gitignore`.
- El repositori només tindrà un fitxer `.env.example`.
- No s'inclourà mai una clau real en commits, issues o documentació pública.

La integració amb TMDB serà opcional i no constituirà una funció d'intel·ligència artificial.

## 7. Disseny de la base de dades

Es proposa utilitzar una taula comuna anomenada `titles` per representar pel·lícules i sèries. El camp `type` indicarà si el contingut és una pel·lícula o una sèrie.

Aquest disseny evita duplicar taules i permet que les valoracions, les ressenyes, les llistes i els gèneres funcionin de la mateixa manera per als dos tipus de contingut.

### 7.1 Taula `users`

Emmagatzema els comptes dels usuaris.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador de l'usuari |
| `name` | VARCHAR(255) | Nom visible |
| `email` | VARCHAR(255), UNIQUE | Adreça electrònica |
| `password` | VARCHAR(255) | Contrasenya xifrada |
| `role` | VARCHAR(30) | `user` o `admin` |
| `avatar_path` | VARCHAR(255), NULL | Ruta de l'avatar |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

La contrasenya no s'emmagatzemarà mai en text pla. Laravel la desarà mitjançant hashing.

### 7.2 Taula `titles`

Emmagatzema pel·lícules i sèries.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador del contingut |
| `type` | VARCHAR(20) | `movie` o `series` |
| `title` | VARCHAR(255) | Títol que es mostra |
| `original_title` | VARCHAR(255), NULL | Títol original |
| `slug` | VARCHAR(255), UNIQUE | Identificador llegible per a les URL |
| `synopsis` | TEXT, NULL | Sinopsi |
| `release_date` | DATE, NULL | Data d'estrena |
| `duration_minutes` | INTEGER, NULL | Durada d'una pel·lícula |
| `seasons_count` | INTEGER, NULL | Nombre de temporades |
| `episodes_count` | INTEGER, NULL | Nombre d'episodis |
| `poster_path` | VARCHAR(255), NULL | Ruta del pòster |
| `backdrop_path` | VARCHAR(255), NULL | Ruta de la imatge de portada |
| `trailer_url` | VARCHAR(500), NULL | URL del tràiler |
| `status` | VARCHAR(30) | `draft`, `published` o `archived` |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.3 Taula `genres`

Emmagatzema els gèneres disponibles.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador del gènere |
| `name` | VARCHAR(100), UNIQUE | Nom del gènere |
| `slug` | VARCHAR(120), UNIQUE | Nom per a les URL |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

Exemples: acció, comèdia, drama, ciència-ficció, terror, animació i documental.

### 7.4 Taula `genre_title`

Taula intermèdia per relacionar continguts i gèneres.

| Camp | Tipus | Descripció |
|---|---|---|
| `title_id` | BIGINT, FK | Contingut relacionat |
| `genre_id` | BIGINT, FK | Gènere relacionat |

La clau primària serà composta pels camps `title_id` i `genre_id`.

### 7.5 Taula `people`

Emmagatzema les persones relacionades amb els continguts.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador de la persona |
| `name` | VARCHAR(255) | Nom |
| `biography` | TEXT, NULL | Biografia |
| `birth_date` | DATE, NULL | Data de naixement |
| `photo_path` | VARCHAR(255), NULL | Fotografia |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.6 Taula `credits`

Relaciona persones amb pel·lícules o sèries.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador de la relació |
| `title_id` | BIGINT, FK | Contingut |
| `person_id` | BIGINT, FK | Persona |
| `role_type` | VARCHAR(30) | `actor`, `director`, `creator` o `writer` |
| `character_name` | VARCHAR(255), NULL | Personatge interpretat |
| `billing_order` | INTEGER, NULL | Ordre d'aparició |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.7 Taula `ratings`

Emmagatzema la puntuació que cada usuari dona a un contingut.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador |
| `user_id` | BIGINT, FK | Usuari que puntua |
| `title_id` | BIGINT, FK | Contingut puntuat |
| `score` | TINYINT o SMALLINT | Valor entre 1 i 10 |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

Hi haurà d'haver una restricció única sobre `user_id` i `title_id`.

### 7.8 Taula `reviews`

Emmagatzema les ressenyes escrites pels usuaris.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador |
| `user_id` | BIGINT, FK | Autor |
| `title_id` | BIGINT, FK | Contingut ressenyat |
| `headline` | VARCHAR(255), NULL | Títol de la ressenya |
| `body` | TEXT | Text |
| `status` | VARCHAR(30) | `pending`, `published` o `hidden` |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.9 Taula `watchlists`

Representa les llistes d'un usuari.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador |
| `user_id` | BIGINT, FK | Propietari |
| `name` | VARCHAR(100) | Nom de la llista |
| `type` | VARCHAR(30) | `favorites`, `watch_later`, `watched` o `custom` |
| `description` | TEXT, NULL | Descripció |
| `is_public` | BOOLEAN | Indica si altres usuaris la poden veure |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.10 Taula `watchlist_title`

Relaciona continguts amb llistes.

| Camp | Tipus | Descripció |
|---|---|---|
| `watchlist_id` | BIGINT, FK | Llista |
| `title_id` | BIGINT, FK | Contingut |
| `added_at` | TIMESTAMP | Data en què s'hi ha afegit |

La clau primària serà composta pels camps `watchlist_id` i `title_id`.

### 7.11 Taula `comments`

Aquesta taula és opcional. Es pot utilitzar si es vol permetre fer comentaris sobre les ressenyes.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador |
| `user_id` | BIGINT, FK | Autor |
| `review_id` | BIGINT, FK | Ressenya comentada |
| `body` | TEXT | Text del comentari |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

### 7.12 Taula `personal_access_tokens`

Laravel Sanctum pot crear aquesta taula si s'utilitza autenticació mitjançant tokens per a una API.

| Camp | Tipus | Descripció |
|---|---|---|
| `id` | BIGINT, PK | Identificador |
| `tokenable_type` | VARCHAR(255) | Tipus de model |
| `tokenable_id` | BIGINT | Identificador del model |
| `name` | VARCHAR(255) | Nom del token |
| `token` | VARCHAR(64), UNIQUE | Token xifrat |
| `abilities` | TEXT, NULL | Permisos |
| `last_used_at` | TIMESTAMP, NULL | Darrer ús |
| `expires_at` | TIMESTAMP, NULL | Data de caducitat |
| `created_at` | TIMESTAMP | Data de creació |
| `updated_at` | TIMESTAMP | Data de modificació |

## 8. Relacions principals

- Un usuari pot tenir moltes valoracions.
- Un usuari pot escriure moltes ressenyes.
- Un usuari pot tenir moltes llistes.
- Una pel·lícula o una sèrie pot tenir moltes valoracions.
- Una pel·lícula o una sèrie pot tenir moltes ressenyes.
- Una pel·lícula o una sèrie pot pertànyer a molts gèneres.
- Un gènere pot estar associat a moltes pel·lícules i sèries.
- Una pel·lícula o una sèrie pot tenir moltes persones relacionades.
- Una persona pot participar en molts continguts.
- Una llista pot contenir molts continguts.
- Un contingut pot aparèixer en moltes llistes.

## 9. Rutes principals

### Rutes públiques

```text
GET  /
GET  /titles
GET  /titles/{title}
GET  /genres/{genre}
GET  /search
```

### Rutes autenticades

```text
GET    /profile
PUT    /profile
POST   /titles/{title}/ratings
PUT    /titles/{title}/ratings
POST   /titles/{title}/reviews
PUT    /reviews/{review}
DELETE /reviews/{review}
POST   /watchlists
POST   /watchlists/{watchlist}/titles
DELETE /watchlists/{watchlist}/titles/{title}
```

### Rutes d'administració

```text
GET    /admin
GET    /admin/titles
POST   /admin/titles
PUT    /admin/titles/{title}
DELETE /admin/titles/{title}
GET    /admin/users
GET    /admin/reviews
PUT    /admin/reviews/{review}/status
```

## 10. Seguretat i gestió de secrets

El repositori no haurà de contenir contrasenyes, claus d'API ni tokens reals.

Mesures obligatòries:

- Incloure `.env` a `.gitignore`.
- Afegir un fitxer `.env.example` sense valors secrets.
- Utilitzar el sistema de hashing de Laravel per a les contrasenyes.
- Validar tots els formularis mitjançant Form Requests o regles de validació.
- Utilitzar l'autorització mitjançant middleware, policies o gates.
- Escapar correctament el contingut que es mostra a les vistes.
- Protegir les rutes d'administració.
- No desar claus al codi font.
- Revisar l'historial de Git abans de publicar el repositori.

Exemple de `.env.example`:

```env
APP_NAME=CineHub
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinehub
DB_USERNAME=root
DB_PASSWORD=

TMDB_API_KEY=
```

El valor real d'`APP_KEY`, les contrasenyes i qualsevol clau externa es crearan únicament a l'entorn local.

## 11. Organització recomanada de GitHub

El repositori es pot organitzar amb:

- Branca `main` per a les versions estables.
- Branca `develop` per a la integració.
- Branques de funcionalitat, per exemple `feature/catalogo` o `feature/valoraciones`.
- Issues per a cada funcionalitat.
- Pull requests per integrar canvis.
- Etiquetes com `backend`, `frontend`, `database`, `testing` i `documentation`.
- Un README amb instruccions clares.
- GitHub Actions per executar proves i comprovacions bàsiques.

Exemples d'issues:

1. Crear el projecte Laravel.
2. Dissenyar les migracions de la base de dades.
3. Implementar l'autenticació.
4. Crear el catàleg de pel·lícules i sèries.
5. Afegir la cerca i els filtres.
6. Implementar les valoracions.
7. Implementar les ressenyes.
8. Crear les llistes personals.
9. Crear el panell d'administració.
10. Afegir proves i documentació.

## 12. Proves recomanades

Es crearan proves per comprovar:

- El registre i l'inici de sessió.
- L'accés restringit als usuaris autenticats.
- L'accés restringit al panell d'administració.
- La creació i l'edició de continguts.
- La cerca i els filtres.
- Les valoracions entre 1 i 10.
- La prevenció de valoracions duplicades.
- La creació de ressenyes.
- L'edició exclusiva de les ressenyes pròpies.
- La incorporació i la retirada de continguts de les llistes.
- Les relacions entre models.

## 13. Demostració final

La demostració es farà localment i podrà seguir aquest ordre:

1. Mostrar el repositori de GitHub.
2. Explicar l'estructura de Laravel.
3. Executar l'aplicació en local.
4. Registrar-se o iniciar sessió amb un usuari.
5. Consultar el catàleg.
6. Utilitzar la cerca i els filtres.
7. Obrir la fitxa d'una pel·lícula o una sèrie.
8. Puntuar el contingut.
9. Escriure una ressenya.
10. Afegir el contingut als preferits o a una llista.
11. Accedir al panell d'administració.
12. Mostrar les migracions, els seeders i les proves.
13. Ensenyar que les credencials no estan publicades a GitHub.

## 14. Resultat esperat

El resultat serà una aplicació Laravel funcional, documentada i versionada a GitHub que permetrà consultar i valorar pel·lícules i sèries, gestionar ressenyes i organitzar llistes personals.

El projecte complirà els requisits principals:

- Backend desenvolupat amb Laravel.
- Frontend de lliure elecció.
- Ús d'una base de dades compatible.
- Sense contrasenyes ni claus d'API al repositori.
- Ús obligatori de GitHub.
- Aplicació executable i demostrable en local.
- Sense funcionalitats d'intel·ligència artificial per als usuaris.
- Sense necessitat de desplegament.
