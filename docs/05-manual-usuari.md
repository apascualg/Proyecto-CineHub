# Guía d'ús de CineHub amb captures per a cada rol

## Índice

1. Introducció i objectiu de la guia
   - 1.1. Usuari convidat
   - 1.2. Usuari normal
   - 1.3. Administrador
2. Requisitos y acceso
3. Navegación general
4. Usuarios sin iniciar sesión
5. Registro de una cuenta
6. Inicio de sesión
7. Recuperación de contraseña
8. Cierre de sesión
9. Catálogo y búsqueda
10. Ficha de una película o serie
11. Perfil y actividad personal
12. Listas personales
13. Valoraciones
14. Reseñas y comentarios
15. Panel de administración
16. Gestión de títulos
17. Gestión de géneros
18. Gestión de personas
19. Gestión de créditos
20. Gestión de usuarios
21. Moderación de reseñas
22. Importación desde TMDB
23. Mensajes y errores habituales
---

## 1. Introducció i objectiu de la guia

Aquesta guia explica el funcionament de CineHub per als tres tipus d'usuari i indica, dins de cada apartat, les captures que cal adjuntar.

Les captures han de mostrar la pantalla real amb una resolució suficient per llegir botons i textos. Quan apareguin dades personals, cal utilitzar comptes i informació de prova.

### 1.1. Usuari convidat

L'usuari convidat navega sense haver iniciat sessió. Pot consultar la pàgina d'inici, els últims títols, els més valorats i el catàleg públic. També pot obrir les fitxes publicades i llegir les ressenyes aprovades.

No pot valorar, escriure ressenyes, comentar, gestionar el perfil ni crear llistes. Tampoc pot accedir al panell d'administració.

### 1.2. Usuari normal

L'usuari normal inicia sessió amb una conta amb rol `user`. A més de totes les consultes disponibles per al convidat, pot utilitzar els filtres avançats, valoracions, ressenyes, comentaris i llistes personals.

### 1.3. Administrador

L'administrador inicia sessió amb una conta amb rol `admin`. Té totes les funcions de l'usuari normal i pot gestionar títols, gèneres, persones, crèdits i usuaris, així com moderar ressenyes i importar contingut.

CineHub es una aplicación web para descubrir películas y series, consultar información del catálogo y compartir opiniones con otros usuarios.

Dependiendo de si el visitante ha iniciado sesión y del rol asignado a su cuenta, podrá utilizar las siguientes funciones:

| Función | Usuario invitado | Usuario normal | Administrador |
|---|:---:|:---:|:---:|
| Consultar la página de inicio | Sí | Sí | Sí |
| Explorar títulos publicados | Sí | Sí | Sí |
| Utilizar filtros básicos | Sí | Sí | Sí |
| Utilizar filtros avanzados | No | Sí | Sí |
| Abrir una ficha completa autenticada | No | Sí | Sí |
| Valorar títulos | No | Sí | Sí |
| Crear y modificar reseñas | No | Sí | Sí |
| Escribir comentarios | No | Sí | Sí |
| Crear listas personalizadas | No | Sí | Sí |
| Gestionar el perfil | No | Sí | Sí |
| Acceder al panel de administración | No | No | Sí |

La aplicación distingue tres tipos de acceso o roles:

- **Usuario invitado**: puede consultar la página de inicio, el catálogo público (sin filtros nivel avançado solo algunos basicos) y las fichas públicas de los títulos publicados.
- **Usuario normal**: puede navegar por el catálogo completo e utilizar todas las funciones personales, como perfiles, valoraciones, reseñas, comentarios y listas.
- **Administrador**: dispone de todas las funciones de usuario normal y puede mantener el catálogo y moderar el contenido.

---

## 2. Requisitos y acceso

Para utilizar CineHub se necesita:

- Una conexión a internet.
- Un navegador moderno actualizado.
- Una cuenta registrada para las funciones personales.
- Una cuenta con rol administrador para entrar en `/admin`.

CineHub se puede visitar desde el equipo donde esté instalado, habitualmente mediante una dirección local del servidor de desarrollo. Las rutas principales son:

| Página | Ruta |
|---|---|
| Inicio | `/` |
| Explorar catálogo público | `/explore` |
| Registro | `/register` |
| Inicio de sesión | `/login` |
| Recuperar contraseña | `/forgot-password` |
| Catálogo autenticado | `/dashboard` |
| Perfil | `/profile` |
| Mis listas | `/my-lists` |
| Administración | `/admin` |

No es necesario tener una cuenta para consultar el inicio ni el catálogo público. Las publicaciones de reseñas, valoraciones y otras acciones personales requieren iniciar sesión.

---

## 3. Navegación general

La cabecera superior contiene la navegación disponible en cada momento.

Para usuarios no autenticados aparecen:

- **Explorar**: abre el catálogo público.
- **Iniciar sesión**: abre el formulario de acceso.
- **Registrarse**: abre el formulario de creación de cuenta.

Para usuarios autenticados aparecen:

- **Explorar**: abre el catálogo completo.
- **Perfil**: permite modificar los datos personales y consultar la actividad.
- **Mis listas**: permite administrar las listas.
- **Cerrar sesión**: finaliza la sesión.

Los administradores ven además:

- **Administración**: abre el panel principal.
- **Reseñas**: abre directamente la moderación.

El nombre **CineHub** situado en la cabecera permite volver a la página de inicio.

---

## 4. Usuarios sin iniciar sesión

Un usuario invitado puede utilizar únicamente las funciones públicas de CineHub. La navegación debe hacerse sin introducir las credenciales de una cuenta.

### 4.1. Qué puede hacer

Desde este rol puede:

- Los últimos títulos publicados.
- Los títulos mejor valorados.
- El catálogo público.
- Las fichas públicas de títulos publicados.
- Las reseñas aprobadas de cada título.
- La cabecera con los accesos a Explorar, Iniciar sesión y Registrarse.

En el catálogo público solo están disponibles:

- El buscador por título.
- El filtro de tipo.
- El filtro de género.

Al mostrar el bloque de filtros avanzados, aparece un aviso: **Inicia sesión para desbloquear el resto de filtros y funcionalidades**. Este aviso explica que los usuarios invitados no pueden filtrar por año, puntuación, director o actor.

### 4.2. Acciones que requieren iniciar sesión

Si intenta valorar un título, escribir una reseña, comentar, crear una lista o entrar en `/profile`, `/my-lists` o `/dashboard`, la aplicación le mostrará el inicio de sesión.

Al pulsar **Crear cuenta**:

- Se abre `/register`.
- El usuario puede crear una cuenta normal.
- Al finalizar el registro se inicia automáticamente la sesión.

> **Captura — Usuario invitado en la página de inicio.** Adjuntar la captura guardada en [inicio-usuario-invitado.png](/docs/img/inicio-usuario-invitado.png). Deben verse sin una sesión iniciada: la cabecera con CineHub, Explorar, Iniciar sesión y Registrarse; el título principal; el panel **Ventajas de iniciar sesión**; el botón **Crear cuenta**; **Explorar catálogo**; las secciones **Últimos títulos** y **Mejor valorados**.

> **Captura — Usuario invitado en el catálogo público.** Debe mostrar únicamente los filtros básicos y el aviso de inicio de sesión. No deben aparecer **Perfil**, **Mis listas**, **Cerrar sesión** ni **Administración**.

> **Captura — Usuario invitado en una ficha.** Debe mostrar portada, título, sinopsis, año, géneros, nota, reparto y reseñas aprobadas. También debe verse el acceso **Inicia sesión para valorar**. No debe aparecer ningún selector de puntuación ni formulario personal.

---

## 5. Registro de una cuenta

### 5.1. Abrir el registro

1. Pulse **Registrarse** en la cabecera.
2. También puede entrar directamente en `/register`.

### 5.2. Completar el formulario

Introduzca:

- **Nombre**: nombre público asociado a la cuenta.
- **Email**: dirección de correo válida y que no esté registrada anteriormente.
- **Contraseña**: mínimo 8 caracteres.
- **Repetir contraseña**: debe coincidir exactamente con el campo anterior.

![Formulario de registro](/docs/img/register.png)

### 5.3. Crear la cuenta

Pulse **Registrarse**.

Si todos los datos son válidos:

- Se crea la cuenta con el rol `user`.
- Se inicia automáticamente la sesión.
- Se redirige al dashboard o a la página solicitada antes del registro.

Si hay un error:

- El formulario conserva los datos válidos introducidos.
- Se muestra el campo que debe corregirse.
- El email no puede pertenecer a otra cuenta.

> **Captura — Usuario invitado: registro.** Adjuntar una captura de `/register` con los campos **Nombre**, **Email**, **Contraseña** y **Repetir contraseña**, el botón **Registrarse** y el enlace para iniciar sesión si ya existe una cuenta.

---

## 6. Inicio de sesión

### 6.1. Abrir el formulario

Pulse **Iniciar sesión** en la cabecera o acceda a `/login`.

Introduzca:

- **Email**.
- **Contraseña**.

La opción **Recordarme** permite mantener la sesión iniciada durante más tiempo. Si no se activa, la sesión estará vinculada al navegador y finalizará según la configuración de seguridad de la aplicación.

![Formulario de inicio de sesión](/docs/img/login.png)

### 6.2. Entrar

Pulse **Entrar**. Las credenciales correctas iniciarán la sesión y redirigirán al catálogo autenticado.

Si el email o la contraseña son incorrectos, aparecerá el mensaje **Las credenciales no son válidas**.

> **Captura — Usuario invitado: inicio de sesión.** Adjuntar una captura de `/login` con los campos **Email** y **Contraseña**, la casilla **Recordarme**, el botón **Entrar**, el enlace **¿Has olvidado tu contraseña?** y el enlace para registrarse.

---

## 7. Recuperación de contraseña

### 7.1. Solicitar el enlace

1. Abra el inicio de sesión.
2. Pulse **¿Has olvidado tu contraseña?**.
3. Introduzca el email asociado a la cuenta.
4. Pulse **Enviar enlace**.

La aplicación intentará enviar un enlace seguro para restablecer la contraseña. El enlace debe abrirse desde el correo recibido.

### 7.2. Establecer una contraseña nueva

En la página de restablecimiento:

1. Compruebe que aparece el email correcto.
2. Introduzca la nueva contraseña.
3. Repita la contraseña.
4. Pulse **Guardar contraseña**.

La nueva contraseña debe tener al menos 8 caracteres y coincidir en ambos campos.

> Nota: el envío real del email depende de que el servidor tenga configurado correctamente el servicio de correo. Si no llega el mensaje, revise primero la bandeja de spam y la configuración de correo del entorno.

> **Captura — Usuario invitado: recuperar contraseña.** Adjuntar una captura del formulario «¿Has olvidado tu contraseña?» con el campo **Email**, el botón **Enviar enlace** y el enlace **Volver a iniciar sesión** visibles.

> **Captura — Usuario invitado: restablecer contraseña.** Adjuntar una captura del formulario «Restablecer contraseña» con el email, **Nueva contraseña**, **Repetir contraseña** y **Guardar contraseña** visibles.

---

## 8. Cierre de sesión

Desde cualquier página autenticada:

1. Pulse **Cerrar sesión** en la parte superior.
2. La sesión quedará invalidada.
3. El navegador redirigirá automáticamente a la pantalla de inicio de sesión.

![Cierre de sesión](/docs/img/logout.png)

Por seguridad, cierre la sesión antes de abandonar un ordenador compartido.

---

## 9. Catálogo y búsqueda

### 9.1. Página de inicio

La página de inicio presenta:

- **Crear cuenta**: abre el formulario de registro. Sirve para crear una cuenta normal y acceder a las funciones personales.
- **Explorar catálogo**: abre el catálogo completo de títulos publicados.
- **Últimos títulos**: muestra las novedades.
- **Mejor valorados**: muestra los títulos con mejores puntuaciones.

En la cabecera aparecen **Explorar**, **Iniciar sesión** y **Registrarse**. No aparecen Perfil, Mis listas, Cerrar sesión ni Administración porque todavía no existe una sesión iniciada.

Al pulsar una portada se abre su ficha pública. Los usuarios invitados pueden consultar los datos, pero no pueden valorar ni usar las funciones personales.

![Página de inicio para usuario invitado](/docs/img/inicio-usuario-invitado.png)

> **Captura — Usuario invitado.** Esta captura corresponde a `/` sin iniciar sesión. Debe mostrar la cabecera, el texto principal, el panel de ventajas, el botón **Crear cuenta**, el botón **Explorar catálogo**, **Últimos títulos** y **Mejor valorados**.

### 9.2. Abrir el catálogo

Desde la cabecera pulse **Explorar**. El catálogo muestra una cuadrícula de títulos publicados y permite desplazarse por las páginas disponibles.

Para el usuario invitado aparecen:

- **Buscar por título**.
- **Tipo**.
- **Género**.
- Un aviso que indica que los filtros avanzados requieren iniciar sesión.

Al iniciar sesión, el usuario normal ya no ve el aviso y puede utilizar año, puntuación, director y actor.

> **Captura — Usuario invitado y usuario normal.** Adjuntar una captura pública sin iniciar sesión y una segunda captura autenticada. La primera debe mostrar los filtros básicos y el aviso de registro; la segunda debe mostrar los filtros avanzados disponibles para el usuario normal.

### 9.3. Buscar por título

1. Escriba una parte del título en **Buscar por título**.
2. Pulse **Buscar**.
3. Puede buscar tanto el título traducido como el título original.

La búsqueda no distingue mayúsculas de manera relevante y acepta coincidencias parciales.

### 9.4. Filtrar por tipo

En el apartado **Tipo** seleccione:

- **Todos**.
- **Películas**.
- **Series**.

### 9.5. Filtrar por género

En **Género** seleccione uno de los géneros registrados. Por ejemplo, acción, ciencia ficción o comedia.

### 9.6. Combinar filtros

Los filtros se pueden combinar. Por ejemplo:

- Tipo: Películas.
- Género: Ciencia ficción.
- Año desde: 2020.
- Puntuación: 8 o más.

Pulse **Buscar** para aplicar el conjunto de filtros.

### 9.7. Filtros avanzados para usuarios autenticados

Los usuarios iniciados pueden utilizar:

- **Desde** y **Hasta**: rango de años de estreno.
- **Puntuación**: 7, 8 o 9 puntos como mínimo.
- **Director**: nombre completo o parcial.
- **Actor**: nombre completo o parcial.

El año mínimo permitido es 1888 y el máximo 2100. El año «Desde» no puede ser posterior al año «Hasta».

### 9.8. Limpiar filtros

Pulse **Limpiar** en el encabezado de filtros para volver al catálogo sin filtros activos.

### 9.9. Ordenar resultados

Use el selector **Ordenar** para elegir:

- Estreno: más reciente.
- Estreno: más antiguo.
- Título.
- Mejor puntuación.
- Peor puntuación.

### 9.10. Paginación

Los controles **Anterior**, los números de página y **Siguiente** aparecen arriba y debajo de los resultados.

### 9.11. Selección aleatoria

Pulse **Sorpréndeme**. CineHub elegirá al azar un título publicado, respetando los filtros enviados en la página cuando estén disponibles.

> **Captura — Usuario invitado o normal: catálogo.** Adjuntar una captura pública y otra autenticada. Ambas deben mostrar el buscador, el tipo, el género, la ordenación y varias fichas. La captura pública debe incluir el aviso de filtros avanzados; la autenticada debe mostrar año, puntuación, director y actor.

> **Captura — Usuario invitado o normal: sin resultados.** Adjuntar una captura después de aplicar filtros que no coincidan con ningún título. Debe verse **No hemos encontrado títulos con esos filtros**, el botón **Limpiar** y los filtros utilizados.

---

## 10. Ficha de una película o serie

### 10.1. Abrir una ficha

Pulse la portada o el título de cualquier elemento del catálogo. También puede acceder desde el perfil, las listas o las sugerencias relacionadas.

### 10.2. Información disponible

La ficha puede mostrar:

- Título y título original.
- Tipo: película o serie.
- Año de estreno.
- Géneros.
- Duración o número de temporadas y episodios.
- Sinopsis.
- Nota media.
- Número de valoraciones.
- Plataformas de streaming.
- Reparto principal.
- Títulos relacionados.
- Reseñas aprobadas de la comunidad.

Las plataformas aparecen como enlaces cuando tienen una dirección disponible. Algunas plataformas pueden aparecer como insignias sin enlace.

### 10.3. Ficha pública

Los usuarios no autenticados pueden consultar los datos publicados y las reseñas aprobadas. Si intentan valorar el título, aparecerá el acceso **Inicia sesión para valorar**.

> **Captura — Usuario invitado: ficha pública.** Adjuntar una captura de una ficha publicada sin iniciar sesión. Deben verse portada, título, sinopsis, año, géneros, nota, plataformas, reparto y reseñas aprobadas. Debe aparecer **Inicia sesión para valorar** y no deben verse controles personales.

### 10.4. Ficha autenticada

Además de la información pública, un usuario registrado puede:

- Guardar la puntuación.
- Crear o actualizar una reseña.
- Eliminar su propia reseña.
- Añadir comentarios a reseñas aprobadas.
- Modificar o eliminar sus propios comentarios.
- Añadir el título a Favoritos, Pendientes o Vistos.
- Añadirlo a una lista personalizada.

> **Captura — Usuario normal: ficha autenticada.** Adjuntar una captura completa de una ficha abierta con rol `user`. Deben verse valoración, reseña, comentarios, Favoritos, Pendientes, Vistos, listas personalizadas, plataformas, reparto y reseñas de la comunidad.

---

## 11. Perfil y actividad personal

### 11.1. Abrir el perfil

Pulse **Perfil** en la cabecera o acceda a `/profile`.

### 11.2. Datos mostrados

La pantalla muestra:

- Títulos guardados.
- Número de valoraciones.
- Número de reseñas.
- Media personal de las valoraciones.
- Datos personales.
- Todas las valoraciones.
- Todas las reseñas y su estado.
- Todos los comentarios.
- Las listas creadas y su número de títulos.

### 11.3. Modificar nombre o email

1. Modifique **Nombre** o **Email**.
2. Pulse **Guardar cambios**.

El nombre puede tener hasta 255 caracteres. El email debe ser válido, estar en minúsculas y no pertenecer a otra cuenta.

El usuario no puede cambiar su propio rol desde esta pantalla.

![Edición del perfil](/docs/img/profile.png)

> **Captura — Usuario normal: perfil.** Adjuntar una captura de `/profile` con las cuatro estadísticas, el formulario **Datos personales**, el listado de valoraciones, reseñas, comentarios y listas. Debe verse una cuenta normal y no debe existir ningún campo para cambiar el rol.

---

## 12. Listas personales

### 12.1. Abrir las listas

Pulse **Mis listas** en la cabecera o acceda a `/my-lists`.

La pantalla contiene tres listas generales:

- **Favoritos**.
- **Pendientes**.
- **Vistos**.

También permite crear listas personalizadas.

### 12.2. Añadir un título a una lista general

1. Abra la ficha del título.
2. Localice **Mis listas**.
3. Pulse:
   - **Añadir a Favoritos**.
   - **Añadir a Pendientes**.
   - **Añadir a Vistos**.

Si el título ya pertenece a una de las listas, el botón cambia a **Quitar de ...**.

### 12.3. Crear una lista personalizada

1. Abra **Mis listas**.
2. Localice **Crear lista personalizada**.
3. Escriba un nombre obligatorio de hasta 100 caracteres.
4. Opcionalmente escriba una descripción de hasta 500 caracteres.
5. Pulse **Crear lista**.

### 12.4. Añadir un título a una lista personalizada

1. Abra la ficha del título.
2. Localice **Añadir a una lista personalizada**.
3. Seleccione la lista.
4. Pulse **Añadir**.

Si no se ha creado ninguna lista personalizada, este selector no aparece.

### 12.5. Quitar títulos

En **Mis listas**, pulse el botón **×** situado junto al título que desea quitar de una lista.

### 12.6. Eliminar una lista personalizada

1. Localice la lista en **Mis listas personalizadas**.
2. Pulse **Eliminar lista**.
3. Confirme la acción si el navegador solicita confirmación.

Eliminar una lista no elimina los títulos del catálogo.

> **Captura — Usuario normal: Mis listas.** Adjuntar una captura de `/my-lists` con **Favoritos**, **Pendientes**, **Vistos**, el formulario **Crear lista personalizada** y una lista personalizada con títulos si existe.

> **Captura — Usuario normal: listas desde la ficha.** Adjuntar una captura del bloque **Mis listas** dentro de la ficha. Deben verse los botones para añadir o quitar **Favoritos**, **Pendientes** y **Vistos**, y el selector de lista personalizada si existe.

---

## 13. Valoraciones

### 13.1. Añadir o cambiar una valoración

1. Inicie sesión.
2. Abra la ficha de una película o serie publicada.
3. Localice **Valora este título**.
4. Seleccione una puntuación del 1 al 10.
5. Pulse **Guardar valoración**.

Si ya existe una valoración del usuario:

- El selector mostrará su puntuación anterior.
- El botón cambiará a **Actualizar valoración**.

No existe una eliminación independiente de valoración desde la ficha. Para dejar de mostrar una puntuación habría que modificarse mediante las herramientas de administración o base de datos, pero no desde la interfaz actual.

> **Captura — Usuario normal: valoración.** Adjuntar una captura del panel **Valora este título** con el selector del 1 al 10 y el botón **Guardar valoración**. Si ya existe una valoración, debe verse la puntuación seleccionada y el botón **Actualizar valoración**.

---

## 14. Reseñas y comentarios

### 14.1. Crear una reseña

1. Inicie sesión.
2. Abra la ficha del título.
3. Localice **Escribe una reseña**.
4. Opcionalmente complete **Título de la reseña**, hasta 120 caracteres.
5. Escriba la reseña. El texto es obligatorio y debe tener entre 10 y 5000 caracteres.
6. Pulse **Publicar reseña**.

La reseña queda inicialmente en estado **pendiente de moderación**. El usuario la verá marcada como pendiente y un administrador debe aprobarla para que aparezca públicamente.

### 14.2. Modificar una reseña

Si el usuario ya escribió una reseña:

1. El panel cambia a **Tu reseña**.
2. Modifique el título o el texto.
3. Pulse **Actualizar reseña**.

Una modificación vuelve a cambiar el estado de la reseña a pendiente, por lo que debe ser aprobada de nuevo.

### 14.3. Eliminar una reseña

1. Localice la reseña propia en la ficha.
2. Pulse **Eliminar mi reseña**.
3. Confirme si el navegador lo solicita.

### 14.4. Estados de una reseña

- **Pendiente**: no aparece en el listado público.
- **Aprobada/Publicada**: visible para todos.
- **Oculta**: no visible públicamente.
- **Rechazada**: no visible públicamente.

### 14.5. Escribir un comentario

1. Inicie sesión.
2. Abra una reseña aprobada.
3. Escriba un texto en **Añadir comentario**.
4. El texto debe tener entre 2 y 1000 caracteres.
5. Pulse **Comentar**.

### 14.6. Modificar o eliminar un comentario propio

Debajo de cada comentario propio aparecen las acciones correspondientes:

1. Modifique el contenido en el campo.
2. Pulse **Guardar** para actualizarlo.
3. Pulse **Eliminar** para borrarlo.

> **Captura — Usuario normal: crear reseña.** Adjuntar una captura del formulario **Escribe una reseña** con **Título de la reseña**, **Reseña** y **Publicar reseña**. También puede adjuntarse una segunda captura del mensaje que indica que la reseña está pendiente de moderación.

> **Captura — Usuario normal: reseñas y comentarios.** Adjuntar una captura de **Reseñas de la comunidad** con una reseña aprobada y el campo **Añadir comentario**. En un comentario propio deben verse los botones **Guardar** y **Eliminar**.

---

## 15. Panel de administración

### 15.1. Acceso

Solo las cuentas con rol **Administrador** pueden entrar en `/admin`.

Los enlaces disponibles en la cabecera son:

- **Administración**.
- **Reseñas**.

Si un usuario normal intenta acceder a `/admin`, la aplicación mostrará una página de error 403: acceso prohibido.

![Acceso denegado](/docs/img/403forbidden.png)

### 15.2. Contenido del panel

El panel muestra estadísticas de:

- Títulos.
- Publicados.
- Borradores.
- Géneros.
- Personas.
- Usuarios.
- Reseñas pendientes, aprobadas y ocultas.
- Valoraciones.
- Comentarios.
- Nota media.

También muestra los títulos mejor valorados y enlaces rápidos a:

- Gestionar títulos.
- Gestionar géneros.
- Gestionar personas.
- Gestionar créditos.
- Gestionar usuarios.
- Moderar reseñas.
- Importar desde TMDB.

![Panel de administración](/docs/img/administracion.png)

> **Captura — Usuario normal denegado.** Adjuntar una captura de `/admin` iniciada con una cuenta con rol `user`. Debe mostrarse la página 403 y explicar que el usuario normal no tiene permiso de administración.

> **Captura — Administrador: panel principal.** Adjuntar una captura de `/admin` iniciada con una cuenta con rol `admin`. Deben verse las estadísticas generales, los títulos mejor valorados y los enlaces a todas las gestiones.

---

## 16. Gestión de títulos

### 16.1. Acceder al listado

Desde el panel pulse **Gestionar títulos** o acceda a `/admin/titles`.

El listado muestra título, tipo, estado, géneros y acciones.

### 16.2. Crear un título

1. Pulse **Nuevo título**.
2. Complete los campos obligatorios:
   - **Título**.
   - **Slug**.
   - **Tipo**.
   - **Estado**.
3. Opcionalmente complete:
   - Título original.
   - Fecha de estreno.
   - Duración.
   - Temporadas.
   - Episodios.
   - URL del póster.
   - URL de portada.
   - URL del tráiler.
   - Plataformas de streaming separadas por comas.
   - Sinopsis.
   - Géneros mediante casillas.
4. Pulse **Crear título**.

El campo **Slug** debe estar formado por caracteres válidos para direcciones web y no puede estar repetido.

`streaming_providers` admite una lista separada por comas, por ejemplo `Netflix, Disney+, HBO Max`.

### 16.3. Editar un título

1. Localice el título.
2. Pulse **Editar**.
3. Modifique los campos necesarios.
4. Pulse **Guardar cambios**.

### 16.4. Publicar o desactivar

- Si el título está publicado, pulse **Desactivar** para convertirlo en borrador.
- Si el título está en borrador, pulse **Publicar**.

Solo los títulos publicados aparecen en el catálogo público.

### 16.5. Eliminar un título

1. Pulse **Eliminar** junto al título.
2. Confirme la eliminación.

Esta operación puede eliminar también los datos relacionados gestionados por la aplicación. Antes de continuar, revise que el título no sea necesario.

> **Captura — Administrador: listado de títulos.** Adjuntar una captura de `/admin/titles` con títulos publicados y en borrador, sus géneros y las acciones **Editar**, **Publicar/Desactivar** y **Eliminar** visibles.

> **Captura — Administrador: crear o editar título.** Adjuntar una captura de **Nuevo título** o **Editar título** con título, slug, tipo, estado, fecha, sinopsis, duración, plataformas y géneros.

---

## 17. Gestión de géneros

### 17.1. Acceder

Desde el panel pulse **Gestionar géneros** o acceda a `/admin/genres`.

### 17.2. Crear un género

1. Pulse **Nuevo género**.
2. Introduzca **Nombre**.
3. Introduzca un **Slug** único.
4. Guarde el género.

### 17.3. Editar o eliminar

- Pulse **Editar** para modificar nombre o slug.
- Pulse **Eliminar** y confirme para borrar el género.

> **Captura — Administrador: géneros.** Adjuntar una captura del listado y, preferiblemente, una segunda del formulario **Nuevo género** o **Editar género**. Deben verse nombre, slug, número de títulos y acciones.

---

## 18. Gestión de personas

### 18.1. Acceder

Pulse **Gestionar personas** desde el panel o acceda a `/admin/people`.

### 18.2. Crear una persona

Pulse **Nueva persona** y complete:

- Nombre obligatorio.
- Fecha de nacimiento opcional.
- URL de la foto opcional.
- Biografía opcional.

### 18.3. Editar o eliminar

- **Editar** permite modificar todos los datos.
- **Eliminar** borra la persona después de confirmación.

> **Captura — Administrador: listado de personas.** Adjuntar una captura de `/admin/people` con nombre, fecha de nacimiento, número de créditos y acciones **Editar** y **Eliminar**.

> **Captura — Administrador: crear o editar persona.** Adjuntar una captura de **Nueva persona** o **Editar persona** con nombre, fecha de nacimiento, URL de la foto y biografía visibles.

---

## 19. Gestión de créditos

### 19.1. Qué es un crédito

Un crédito vincula una persona con un título y define su papel:

- **Actor**.
- **Director**.
- **Creator**.

### 19.2. Crear un crédito

1. Pulse **Gestionar créditos**.
2. Pulse **Nuevo crédito**.
3. Seleccione el título.
4. Seleccione la persona.
5. Seleccione el rol.
6. Opcionalmente indique:
   - Personaje.
   - Orden de aparición.
7. Guarde.

### 19.3. Editar o eliminar

Use **Editar** para cambiar la relación o sus datos. Use **Eliminar** para borrar el crédito.

> **Captura — Administrador: listado de créditos.** Adjuntar una captura de `/admin/credits` con título, persona, rol, personaje y orden visibles.

> **Captura — Administrador: crear o editar crédito.** Adjuntar una captura de **Nuevo crédito** o **Editar crédito** con los selectors **Título** y **Persona**, el rol, personaje y orden visibles.

---

## 20. Gestión de usuarios

### 20.1. Acceder

Pulse **Gestionar usuarios** desde el panel o acceda a `/admin/users`.

### 20.2. Información del listado

Cada fila muestra:

- Nombre.
- Email.
- Rol.
- Número de reseñas.
- Número de valoraciones.

### 20.3. Editar un usuario

1. Pulse **Editar**.
2. Puede modificar:
   - Nombre.
   - Email.
   - Rol: Usuario o Administrador.
   - Contraseña.
3. Si desea cambiar la contraseña, complete ambos campos: nueva contraseña y confirmación.
4. Pulse **Guardar cambios**.

La contraseña nueva debe tener al menos 8 caracteres.

Cambiar el rol de una cuenta puede eliminar o conceder acceso al panel de administración. Revise esta acción antes de guardarla.

> **Captura — Administrador: listado de usuarios.** Adjuntar una captura de `/admin/users` con cuentas normales y administrativas, su rol y los contadores de reseñas y valoraciones.

> **Captura — Administrador: asignar roles.** Adjuntar una captura de **Editar usuario** con nombre, email, rol, nueva contraseña y confirmación. Debe verse claramente la opción **Usuario** o **Administrador** y explicarse que un administrador puede asignar ambos roles.

---

## 21. Moderación de reseñas

### 21.1. Abrir la moderación

Pulse **Moderar reseñas** en el panel o **Reseñas** en la cabecera.

### 21.2. Filtrar por estado

Seleccione:

- Todas las reseñas.
- Pendientes.
- Publicadas.
- Ocultas.
- Rechazadas.

Pulse **Filtrar**.

### 21.3. Aprobar, ocultar o rechazar una reseña

Para una reseña individual:

1. Modifique el selector de estado de la fila.
2. Pulse **Guardar**.

Los estados disponibles son:

- **Pendiente**.
- **Aprobar**.
- **Ocultar**.
- **Rechazar**.

### 21.4. Aplicar una acción a varias reseñas

1. Active las casillas de las reseñas que desea cambiar.
2. Elija una acción en **Acción para las reseñas seleccionadas**.
3. Pulse **Aplicar**.

### 21.5. Eliminar una reseña

Pulse **Eliminar** junto a la reseña y confirme la acción.

> **Captura — Administrador: moderar reseñas.** Adjuntar una captura de `/admin/reviews` con reseñas pendientes, aprobadas, ocultas o rechazadas y las acciones disponibles visibles.

> **Captura — Administrador: moderación masiva.** Adjuntar una captura con el filtro por estado, varias casillas seleccionadas y el selector y botón **Aplicar**.

---

## 22. Importación desde TMDB

### 22.1. Abrir la importación

Desde el panel pulse **Importar desde TMDB** o abra `/admin/tmdb`.

### 22.2. Buscar contenido

1. Escriba al menos dos caracteres en **Título**.
2. Seleccione **Película** o **Serie**.
3. Pulse **Buscar**.

### 22.3. Importar un resultado

Cada resultado muestra:

- Título.
- Año.
- Botón **Importar**.

Pulse **Importar** junto al elemento deseado.

La importación requiere que el servidor tenga configuradas las credenciales o el token de TMDB. Si no hay configuración válida aparecerá un error.

> **Captura — Administrador: buscar en TMDB.** Adjuntar una captura de **Importar contenido** con **Título**, **Tipo** y **Buscar** visibles.

> **Captura — Administrador: importar desde TMDB.** Adjuntar una captura con resultados, años y botones **Importar**. Si las credenciales no están configuradas, adjuntar también la captura del error correspondiente.

---

## 23. Mensajes y errores habituales

### Sesión o autorización

- **Las credenciales no son válidas**: revise email y contraseña.
- **403 — acceso prohibido**: la cuenta no tiene rol administrador.
- **Redirección a login**: la sesión caducó o la acción requiere autenticación.

### Formularios

- Los campos obligatorios deben completarse.
- Los textos tienen límites máximos.
- Los emails deben ser únicos.
- Los slugs deben ser únicos.
- Las contraseñas nuevas deben tener al menos 8 caracteres.
- Las reseñas necesitan al menos 10 caracteres.
- Los comentarios necesitan al menos 2 caracteres.

### Catálogo

- **No hay resultados que mostrar**: modifique o limpie los filtros.
- **Este título todavía no tiene sinopsis**: el registro no contiene sinopsis.
- **Sin nota**: el título todavía no tiene valoraciones.
- **404**: la ficha no existe, no está publicada o la dirección es incorrecta.

---
