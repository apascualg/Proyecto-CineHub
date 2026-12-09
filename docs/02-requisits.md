# Requisits i criteris d'acceptació

## Rols

- **Visitant:** no ha iniciat sessió.
- **Usuari:** compte autenticat amb rol `user`.
- **Administrador:** compte autenticat amb rol `admin`.

## Històries d'usuari i criteris d'acceptació

### Accés i perfil

**US-01 — Crear un compte.** Com a visitant, vull registrar-me per accedir a les funcions personals.

- Cal indicar nom, correu vàlid i únic, contrasenya de 8 caràcters com a mínim i confirmació coincident.
- El compte nou rep sempre el rol `user`; el formulari no pot assignar-se permisos d'administrador.
- La contrasenya es desa amb hashing i, en completar el registre, s'inicia la sessió.

**US-02 — Iniciar i tancar sessió.**

- Les credencials vàlides inicien sessió; les incorrectes mostren un error de validació.
- La sessió es regenera en autenticar-se.
- En tancar sessió, la sessió s'invalida i es regenera el token CSRF.

**US-03 — Gestionar el perfil.**

- Un usuari autenticat pot consultar i actualitzar el nom i el correu.
- El correu ha de continuar sent únic i el rol no es pot canviar des del perfil.
- Un visitant no pot accedir a la pàgina de perfil.

### Catàleg

**US-04 — Explorar continguts.**

- Tothom pot veure l'inici, cercar títols i explorar títols publicats.
- Es pot filtrar per tipus i gènere; els resultats es paginen i mantenen els filtres.
- Els usuaris autenticats també poden filtrar per any, puntuació, director i actor.
- Una fitxa pública només mostra títols publicats i les ressenyes aprovades.
- «Sorprèn-me» dirigeix a un títol publicat i respecta els filtres aplicats.

### Participació

**US-05 — Puntuar un títol.**

- Només un usuari autenticat pot puntuar, amb un valor de l'1 al 10.
- Cada usuari té una sola puntuació per títol; una nova tramesa actualitza l'anterior.
- La mitjana mostrada incorpora la puntuació de TMDB quan existeix.

**US-06 — Escriure i moderar ressenyes.**

- Un usuari pot crear una ressenya amb títol opcional i text.
- Una ressenya nova queda pendent de moderació; l'autor la pot editar o eliminar.
- Els usuaris veuen ressenyes aprovades; l'autor pot consultar les seves de pendents.
- L'administrador pot aprovar, ocultar o eliminar ressenyes.

**US-07 — Comentar ressenyes.**

- Un usuari pot comentar ressenyes a les quals té accés i gestionar els seus comentaris.
- No pot editar o eliminar comentaris d'una altra persona ni comentar ressenyes pendents alienes.

**US-08 — Organitzar títols en llistes.**

- Un usuari pot afegir o treure títols de Favorits, Pendents i Vistos.
- Pot crear i eliminar llistes personalitzades.
- No es pot duplicar un mateix títol dins d'una llista; cada usuari només gestiona les seves llistes.

### Administració i importació

**US-09 — Mantenir el catàleg.**

- Només l'administrador accedeix al panell i pot gestionar títols, gèneres, persones i crèdits.
- Pot activar o desactivar títols, gestionar usuaris i moderar ressenyes.
- Un usuari sense rol d'administrador rep una resposta HTTP 403 a les rutes d'administració.

**US-10 — Importar des de TMDB.**

- La integració és opcional i accepta una clau API v3 o un token de lectura v4 configurat al `.env`.
- Sense credencials, l'aplicació no fa peticions d'importació a TMDB.
- La importació deduplica els títols i es pot executar per lots; no publica secrets al repositori.

## Requisits no funcionals

- L'aplicació s'executa localment amb Laravel, Blade, MySQL i Vite.
- L'autenticació, els permisos, la validació i l'escapament de sortida s'apliquen al servidor.
- Les contrasenyes i les credencials externes no es desen en text pla ni es publiquen.
- Les operacions principals disposen de proves automatitzades PHPUnit.
- La interfície és adaptable i disposa de missatges de validació i resultat.

## Fora d'abast

No s'ofereixen recomanacions d'IA, chatbot, cerca semàntica, resum automàtic ni desplegament públic obligatori.
