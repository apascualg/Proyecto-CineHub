# Registre de prompts (`docs/registre-ia.md`)

## Registre 1

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-10 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Analitzar la proposta de CineHub i definir l'estructura de dades necessària per al projecte Laravel. |
| Prompt | Analitza el fitxer `docs/01-proposta.md` i crea les bases de dades necessàries per al meu projecte Laravel. |
| Resultat | Es va analitzar la proposta i es va definir l'estructura de les taules del catàleg, els usuaris, els gèneres, les persones, els crèdits, les valoracions, les ressenyes, les llistes i els comentaris. |
| Commit / PR | [v1.0](https://github.com/apascualg/Proyecto-CineHub/commit/253cc02a50a5be52ccb66f1fada7e1eb54f2e51a) |

## Registre 2

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-10 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Crear les taules del projecte amb les migracions i els models d'Eloquent corresponents. |
| Prompt | Crea totes aquestes taules, però no facis una migració per a cadascuna: crea les migracions i els models d'Eloquent corresponents. |
| Resultat | Es van crear les migracions i els models d'Eloquent de CineHub, incloses les relacions entre títols, gèneres, persones, valoracions, ressenyes, llistes i comentaris. Les migracions i les proves es van validar correctament. |
| Commit / PR | [v1.0](https://github.com/apascualg/Proyecto-CineHub/commit/253cc02a50a5be52ccb66f1fada7e1eb54f2e51a) |

## Registre 3

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-16 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Implementar l'autenticació d'usuaris, els rols i l'autorització dels administradors. |
| Prompt | Crea els controladors, les sol·licituds de validació, el control d'accés d'administració, les vistes i les proves. Modifica també les rutes, `bootstrap/app.php`, els inicialitzadors de dades i la factoria d'usuaris, i fes els passos intermedis necessaris. |
| Resultat | Es van crear el registre, l'inici i el tancament de sessió, l'edició del perfil, el control d'accés `admin`, les vistes Blade, els usuaris de prova i les proves d'autenticació i autorització. Les rutes i la configuració del control d'accés es van validar correctament, i Pint no va detectar errors de format. Les proves no es van poder executar perquè PHP no tenia habilitat el controlador `pdo_sqlite`, necessari per a la configuració de PHPUnit. |
| Commit / PR | [Autenticació i rols](https://github.com/apascualg/Proyecto-CineHub/commit/253cc02a50a5be52ccb66f1fada7e1eb54f2e51a) |

## Registre 4

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-16 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Implementar la fitxa de cada pel·lícula o sèrie, les valoracions i les ressenyes dels usuaris. |
| Prompt | El disseny, la base de dades i l'autenticació ja estan preparats. Crea una fitxa de títol amb valoracions de l'1 al 10, permet actualitzar una valoració existent i crear, editar i eliminar les meves ressenyes; deixa les ressenyes noves pendents de moderació. |
| Resultat | Es va crear `TitleInteractionController`, la vista de detall del títol i les rutes protegides per consultar títols, desar o actualitzar valoracions i crear, editar o eliminar les ressenyes pròpies. També es van enllaçar les targetes del catàleg amb les fitxes i s'hi van mostrar la mitjana, el nombre de valoracions, les ressenyes aprovades i l'estat de moderació de la ressenya de l'usuari. Es van validar la sintaxi PHP, les rutes, la compilació de les vistes Blade i `npm run build`. |
| Commit / PR | [Valoracions i ressenyes](https://github.com/apascualg/Proyecto-CineHub/commit/6cc3d094feae36b956a95bd17ab91b125817c6f1) |

## Registre 5

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-24 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Carregar el catàleg de TMDB progressivament, en lloc d'importar-lo tot durant la inicialització de la base de dades. |
| Prompt | Resum de les peticions: mostra 102 títols per pàgina i importa nous lots de TMDB en segon pla a mesura que es navega pel catàleg; prepara també la càrrega de les pàgines següents sense importar tot el catàleg de cop. |
| Resultat | Es va implementar una importació incremental amb un marcador de continuació persistent, deduplicació i tasques en cua. La càrrega automàtica encadena lots de 102 títols i es limita a 2.040 títols publicats. S'hi van afegir proves per a la importació, la cua i els límits del catàleg. |
| Commit / PR | [Càrrega incremental del catàleg](https://github.com/apascualg/Proyecto-CineHub/commit/34f010ec9ab0228bd2269c347c2ccad52cb0f7a3) |

## Registre 6

| Camp | Contingut |
|---|---|
| Data i autor | 2026-11-30 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Millorar la integració amb TMDB i la informació de les plataformes de reproducció en línia. |
| Prompt | Resum de les peticions: actualitza la integració amb TMDB i corregeix la identificació i la visualització de les plataformes de reproducció en línia a les fitxes dels títols. |
| Resultat | Es van actualitzar el servei i l'importador de TMDB, la representació de les plataformes i les fitxes públiques i autenticades. També es van ampliar les proves d'importació, de fitxes i les proves unitàries de les plataformes. |
| Commit / PR | [Integració de TMDB i plataformes](https://github.com/apascualg/Proyecto-CineHub/commit/c187cd73c36a91b9ba22d6195461259692e6295d) |

## Registre 7

| Camp | Contingut |
|---|---|
| Data i autor | 2026-12-03 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Actualitzar la guia d'usuari perquè reflecteixi l'aplicació i les captures actuals. |
| Prompt | Resum de les peticions: revisa i amplia el manual per documentar l'experiència de les persones convidades i dels usuaris autenticats, inclosos el catàleg, els filtres, les fitxes i les funcions personals; substitueix les instruccions i les captures obsoletes. |
| Resultat | Es va ampliar la guia amb instruccions i captures actualitzades del catàleg públic i autenticat, les fitxes, el perfil, les llistes, les valoracions i les ressenyes. També es van retirar les referències a pantalles que ja no coincideixen amb la navegació actual. |
| Commit / PR | [Guia d'usuari](https://github.com/apascualg/Proyecto-CineHub/commit/fc6cab66ebefb8ed38bc85a228f250ad76891f55), [actualització del manual](https://github.com/apascualg/Proyecto-CineHub/commit/9e4a4b8af9545b9d92a605a4726ceada81dd1f95), [captures i fitxes](https://github.com/apascualg/Proyecto-CineHub/commit/354bee4e845f7b7adcebb4041c630e4e5dc00c40) |

## Registre 8

| Camp | Contingut |
|---|---|
| Data i autor | 2026-12-05 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Aclarir la configuració de les credencials de TMDB. |
| Prompt | Aclareix l'ús de la clau d'API v3 i del token Bearer v4 a la configuració d'exemple del projecte. |
| Resultat | Es van simplificar els comentaris de `.env.example` per distingir les dues opcions de credencials de TMDB: `TMDB_API_KEY` i `TMDB_API_TOKEN`. |
| Commit / PR | [Aclariment de les credencials](https://github.com/apascualg/Proyecto-CineHub/commit/c91d83c0634f4623fdf34a6a1c564efa019b1565) |

## Registre 9

| Camp | Contingut |
|---|---|
| Data i autor | 2026-12-06 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Millorar les eines d'administració del catàleg, els llistats i la moderació de ressenyes. |
| Prompt | Resum de les peticions: completa la gestió administrativa de títols, persones, gèneres, crèdits, usuaris i ressenyes; millora la paginació i les accions disponibles, i afegeix proves per validar els canvis. |
| Resultat | Es van ampliar els controladors i les vistes d'administració, s'hi va afegir paginació compartida i es van millorar les accions de gestió de títols i de moderació de ressenyes. També es van actualitzar les proves dels llistats, del catàleg administratiu i de la moderació. |
| Commit / PR | [Llistats i paginació d'administració](https://github.com/apascualg/Proyecto-CineHub/commit/edeeb175a2dc6ea52464e124c2870a4daa8ae558), [moderació de ressenyes](https://github.com/apascualg/Proyecto-CineHub/commit/a8a5b7836a540395184426e31e0b42561e4a4d72), [accions del catàleg](https://github.com/apascualg/Proyecto-CineHub/commit/69b4dbc9c16a76c05a81f9219eabefa3349afe0f) |

## Registre 10

| Camp | Contingut |
|---|---|
| Data i autor | 2026-12-08 — Eric |
| Eina | GitHub Copilot |
| Objectiu | Actualitzar la documentació del lliurament i deixar constància del tancament del projecte. |
| Prompt | Resum de la petició: actualitza la documentació final i el registre perquè reflecteixin l'estat del lliurament i el tancament del projecte, sense afegir tasques pendents. |
| Resultat | Es van actualitzar el registre de canvis, el README, la documentació d'instal·lació, proves i ús, el registre de prompts i el repartiment de tasques. També s'hi va afegir l'entrada de tancament del projecte. |
| Commit / PR | [Documentació final i tancament](https://github.com/apascualg/Proyecto-CineHub/commit/8944610419a2283d394ad746c87d1820f3c6df82) |
