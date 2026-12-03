# Guía de uso de CineHub con capturas para cada rol

## Índice

1. Introducción y objetivo de la guía
   - 1.1. Usuario invitado
   - 1.2. Usuario normal
   - 1.3. Administrador
2. Requisitos y acceso
3. Navegación general
4. Usuarios sin iniciar sesión
5. Registro de una cuenta
6. Inicio de sesión
7. Cierre de sesión
8. Catálogo y búsqueda
9. Ficha de una película o serie
10. Perfil y actividad personal
11. Listas personales
12. Valoraciones
13. Reseñas y comentarios
14. Panel de administración
15. Gestión de títulos
16. Gestión de géneros
17. Gestión de personas
18. Gestión de créditos
19. Gestión de usuarios
20. Moderación de reseñas
21. Importación desde TMDB
22. Mensajes y errores habituales
---

## 1. Introducción y objetivo de la guía

Esta guía explica el funcionamiento de CineHub para los tres tipos de usuario.

### 1.1. Usuario invitado

El usuario invitado navega sin haber iniciado sesión. Puede consultar la página de inicio, los últimos títulos, los más valorados y el catálogo público. También puede abrir las fichas publicadas y leer las reseñas aprobadas.

No puede valorar, escribir reseñas, comentar, gestionar el perfil ni crear listas. Tampoco puede acceder al panel de administración.

### 1.2. Usuario normal

El usuario normal inicia sesión con una cuenta con rol `user`. Además de todas las consultas disponibles para el invitado, puede utilizar los filtros avanzados, valoraciones, reseñas, comentarios y listas personales.

### 1.3. Administrador

El administrador inicia sesión con una cuenta con rol `admin`. Tiene todas las funciones del usuario normal y puede gestionar títulos, géneros, personas, créditos y usuarios, así como moderar reseñas e importar contenido.
### 1.4. Tabla modo resumen de que puedes hacer segun el rol que tengas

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

- **Usuario invitado**: puede consultar la página de inicio, el catálogo público con filtros básicos y las fichas públicas de los títulos publicados.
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

Desde este rol se puede:

- Consultar los últimos títulos publicados.
- Consultar los títulos mejor valorados.
- Explorar el catálogo público.
- Abrir las fichas públicas de los títulos publicados.
- Leer las reseñas aprobadas de cada título.
- Utilizar la cabecera con los accesos a Explorar, Iniciar sesión y Registrarse.

En el catálogo público solo están disponibles:

- El buscador para introducir el título.
- El filtro para seleccionar película, serie o todos los tipos.
- El filtro para seleccionar un género.

Al mostrar el bloque de filtros avanzados, aparece un aviso: **Inicia sesión para desbloquear el resto de filtros y funcionalidades**. Este aviso explica que los usuarios invitados no pueden filtrar por año, puntuación, director o actor.

### 4.2. Acciones que requieren iniciar sesión

Si intenta valorar un título, escribir una reseña, comentar, crear una lista o entrar en `/profile`, `/my-lists` o `/dashboard`, la aplicación le mostrará el inicio de sesión.

Al pulsar **Crear cuenta**:

- Se abre `/register`.
- El usuario puede crear una cuenta normal.
- Al finalizar el registro se inicia automáticamente la sesión.

**Qué muestra la pantalla de inicio:** la cabecera permite moverse por CineHub. El logotipo **CineHub** vuelve a esta página. **Explorar** abre el catálogo público; **Iniciar sesión** abre el formulario para entrar con una cuenta existente; **Registrarse** y el botón **Crear cuenta** abren el formulario para crear una cuenta nueva. El panel **Ventajas de iniciar sesión** resume las funciones que se desbloquean al registrarse: listas personales, valoraciones y reseñas, y filtros avanzados. **Explorar catálogo** lleva al catálogo sin necesidad de crear una cuenta. En **Últimos títulos**, cada tarjeta de película o serie abre su ficha pública; **Ver todo** abre el catálogo completo. Más abajo, la página también puede mostrar **Mejor valorados**.

![Página de inicio para el usuario invitado](/docs/img/usuario-invitado-inicio.png)

**Qué muestra el catálogo público:** el botón **Sorpréndeme** abre un título publicado elegido al azar. En **Buscar por título**, escriba el nombre completo o una parte y pulse **Buscar**. El filtro **Tipo** permite elegir todos los títulos, solo películas o solo series; **Género** limita los resultados al género seleccionado. Después de elegir un tipo o género, pulse **Buscar** para aplicar esos filtros. Pulse **Limpiar** para quitarlos. **Ordenar** cambia el orden de los resultados y aplica el cambio automáticamente. El texto sobre los resultados indica cuántos se muestran y cuántos hay en total; los botones de números, **Anterior** y **Siguiente** sirven para cambiar de página. Pulse una tarjeta para abrir la ficha del título. El recuadro **Más filtros** explica qué filtros y funciones adicionales se desbloquean al iniciar sesión; su botón **Iniciar sesión** abre el formulario de acceso.

![Catálogo público para el usuario invitado](/docs/img/usuario-invitado-catalogo.png)

**Qué muestra la ficha pública:** **Volver al catálogo** regresa a los resultados. La portada, el título, el tipo, el año, los géneros, la duración o temporadas, y la sinopsis describen la película o serie. La puntuación y el número de valoraciones resumen las notas de los usuarios; **Inicia sesión para valorar** lleva al formulario de acceso, ya que el invitado no puede enviar una nota. En **Plataformas de streaming**, pulse el nombre o logotipo de una plataforma para abrir su sitio oficial en otra pestaña cuando el enlace esté disponible. Ese enlace lleva al servicio de streaming, pero no garantiza que el título esté disponible en la región ni que esté incluido en una suscripción. **Reparto y equipo** muestra intérpretes y personajes. Desplácese hacia abajo para consultar los títulos relacionados; pulse una tarjeta relacionada para abrir su ficha.

![Ficha pública para el usuario invitado](/docs/img/usuario-invitado-ficha.png)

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

En la cabecera, el logotipo **CineHub** vuelve a la página de inicio, **Explorar** abre el catálogo público, **Iniciar sesión** lleva al acceso de una cuenta existente y **Registrarse** abre este mismo formulario. En **Nombre** se escribe el nombre que aparecerá asociado a la cuenta. En **Email** se introduce una dirección válida; no se puede registrar una dirección que ya esté asociada a otra cuenta. En **Contraseña** se crea la clave de acceso, que debe tener al menos 8 caracteres, y en **Repetir contraseña** se vuelve a escribir para comprobar que ambas coinciden. Pulse **Registrarse** para enviar el formulario. Si los datos son válidos, se crea una cuenta normal y la sesión se inicia automáticamente. Si ya tiene cuenta, el enlace **Inicia sesión** abre el formulario de acceso.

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

---

## 6. Inicio de sesión

### 6.1. Abrir el formulario

Pulse **Iniciar sesión** en la cabecera o acceda a `/login`.

Introduzca:

- **Email**.
- **Contraseña**.

Escriba el email de la cuenta en **Email** y la clave en **Contraseña**. Active **Recordarme** si quiere mantener la sesión iniciada durante más tiempo; si no lo activa, su duración dependerá de la configuración de seguridad de la aplicación. Pulse **Entrar** para iniciar sesión. **¿Has olvidado tu contraseña?** abre la recuperación de contraseña y **Regístrate** abre el formulario para crear una cuenta. En la cabecera, **Explorar** lleva al catálogo.

### 6.2. Entrar

Pulse **Entrar**. Las credenciales correctas iniciarán la sesión y redirigirán al catálogo autenticado.

Si el email o la contraseña son incorrectos, aparecerá el mensaje **Las credenciales no son válidas**.

### 6.3. Pantalla de inicio de sesión

La captura muestra la página `/login` actual, con los campos **Email** y **Contraseña** vacíos, la casilla **Recordarme**, el botón **Entrar** y los enlaces para recuperar la contraseña o registrarse. La cabecera también permite volver a **Explorar**. No se muestran credenciales personales.

![Formulario actual de inicio de sesión](/docs/img/login.png)

---

### 6.4. Recuperar contraseña

Si olvida la contraseña, pulse **¿Has olvidado tu contraseña?** en `/login` e introduzca su email. La aplicación debería enviar un enlace para crear una nueva contraseña, pero la configuración actual usa `MAIL_MAILER=log`, así que no envía correos reales. Para completar la recuperación habría que configurar un servicio de correo como SMTP.
### Solicitar el enlace 

1. Abra el inicio de sesión.
2. Pulse **¿Has olvidado tu contraseña?**.
3. Introduzca el email asociado a la cuenta.
4. Pulse **Enviar enlace**.

Cuando haya un servicio de correo real configurado, la aplicación enviará un enlace seguro para restablecer la contraseña. El enlace deberá abrirse desde el mensaje recibido.

### Establecer una contraseña nueva (no funcional)

Cuando disponga de un enlace válido, abra la página de restablecimiento y:

1. Compruebe que aparece el email correcto.
2. Introduzca la nueva contraseña.
3. Repita la contraseña.
4. Pulse **Guardar contraseña**.

La nueva contraseña debe tener al menos 8 caracteres y coincidir en ambos campos.
---

## 7. Cierre de sesión

Desde cualquier página autenticada:

1. Pulse **Cerrar sesión** en la parte superior.
2. La sesión quedará invalidada.
3. El navegador redirigirá automáticamente a la pantalla de inicio de sesión.

### 7.1. Qué muestra la pantalla

En la captura antigua, **Cerrar sesión** es el control señalado en la barra superior. Al pulsarlo, CineHub termina la sesión de la cuenta; para volver a usar las funciones personales, habrá que iniciar sesión de nuevo. Los enlaces **Inicio** y **Perfil** permiten, respectivamente, volver a la página principal y abrir la página de perfil. La cabecera de la imagen ya no coincide con la navegación actual, por lo que habrá que sustituirla por una captura nueva.

![Cierre de sesión](/docs/img/logout.png)

Por seguridad, cierre la sesión antes de abandonar un ordenador compartido.

---

## 8. Catálogo y búsqueda

### 8.1. Página de inicio

En la página de inicio están disponibles:

- **Crear cuenta**: abre el formulario de registro. Sirve para crear una cuenta normal y acceder a las funciones personales.
- **Explorar catálogo**: abre el catálogo completo de títulos publicados.
- **Últimos títulos**: muestra las novedades.
- **Mejor valorados**: muestra los títulos con mejores puntuaciones.

En la cabecera aparecen **Explorar**, **Iniciar sesión** y **Registrarse**. No aparecen Perfil, Mis listas, Cerrar sesión ni Administración porque todavía no existe una sesión iniciada.

Al pulsar una portada se abre su ficha pública. Los usuarios invitados pueden consultar los datos, pero no pueden valorar ni usar las funciones personales.

En esta pantalla, el botón **Crear cuenta** abre el registro; **Explorar catálogo** y **Ver todo** llevan al catálogo público. Las tarjetas de **Últimos títulos** se pueden pulsar para abrir la ficha del título. El panel enumera las ventajas que se obtienen al iniciar sesión.

![Página de inicio para usuario invitado](/docs/img/usuario-invitado-inicio.png)

### 8.2. Abrir el catálogo

Desde la cabecera pulse **Explorar**. El catálogo muestra una cuadrícula de títulos publicados y permite desplazarse por las páginas disponibles.

Para el usuario invitado aparecen:

- **Buscar por título**.
- **Tipo**.
- **Género**.
- Un aviso que indica que los filtros avanzados requieren iniciar sesión.

Al iniciar sesión, el usuario normal ya no ve el aviso y puede utilizar año, puntuación, director y actor.

En el catálogo, escriba una palabra o parte del título y pulse **Buscar**. Elija **Películas** o **Series** en **Tipo**, y un género en **Género**; pulse **Buscar** para aplicar la selección. **Limpiar** elimina los criterios y vuelve a mostrar los resultados sin esos filtros. En el bloque para invitados, **Iniciar sesión** abre el acceso; tras iniciar sesión aparecen los controles **Desde**, **Hasta**, **Puntuación**, **Director** y **Actor**.

> **Captura — Usuario invitado y usuario normal.** Adjuntar una captura pública sin iniciar sesión y una segunda captura autenticada. La primera debe mostrar los filtros básicos y el aviso de registro; la segunda debe mostrar los filtros avanzados disponibles para el usuario normal.

### 8.3. Buscar por título

1. Escriba una parte del título en **Buscar por título**.
2. Pulse **Buscar**.
3. Puede buscar tanto el título traducido como el título original.

La búsqueda no distingue mayúsculas de manera relevante y acepta coincidencias parciales.

### 8.4. Filtrar por tipo

En el apartado **Tipo** seleccione:

- **Todos**.
- **Películas**.
- **Series**.

### 8.5. Filtrar por género

En **Género** seleccione uno de los géneros registrados. Por ejemplo, acción, ciencia ficción o comedia.

### 8.6. Combinar filtros

Los filtros se pueden combinar. Por ejemplo:

- Tipo: Películas.
- Género: Ciencia ficción.
- Año desde: 2020.
- Puntuación: 8 o más.

Pulse **Buscar** para aplicar el conjunto de filtros.

### 8.7. Filtros avanzados para usuarios autenticados

Los usuarios iniciados pueden utilizar:

- **Desde** y **Hasta**: rango de años de estreno.
- **Puntuación**: 7, 8 o 9 puntos como mínimo.
- **Director**: nombre completo o parcial.
- **Actor**: nombre completo o parcial.

El año mínimo permitido es 1888 y el máximo 2100. El año «Desde» no puede ser posterior al año «Hasta».

### 8.8. Limpiar filtros

Pulse **Limpiar** en el encabezado de filtros para volver al catálogo sin filtros activos.

### 8.9. Ordenar resultados

Use el selector **Ordenar** para elegir:

- Estreno: más reciente.
- Estreno: más antiguo.
- Título.
- Mejor puntuación.
- Peor puntuación.

### 8.10. Paginación

Los controles **Anterior**, los números de página y **Siguiente** aparecen arriba y debajo de los resultados.

### 8.11. Selección aleatoria

Pulse **Sorpréndeme**. CineHub elegirá al azar un título publicado, respetando los filtros enviados en la página cuando estén disponibles.

Para documentar esta pantalla, la captura debe enseñar dónde se introduce la búsqueda, cómo se selecciona cada filtro y cómo se envía o limpia la selección. En una captura autenticada, explique también que **Desde** y **Hasta** delimitan los años, **Puntuación** establece la nota mínima, y **Director** y **Actor** buscan por nombre. Si no hay coincidencias, se conserva la selección para poder modificarla o pulsar **Limpiar**.

### 8.12. Vistas del catálogo

> **Captura — Usuario invitado o normal: catálogo.** Adjuntar una captura pública y otra autenticada. Ambas deben mostrar el buscador, el tipo, el género, la ordenación y varias fichas. La captura pública debe incluir el aviso de filtros avanzados; la autenticada debe mostrar año, puntuación, director y actor.

### 8.13. Catálogo sin resultados

En la vista sin resultados, no se puede abrir ninguna ficha porque no hay tarjetas que seleccionar. Cambie o quite los filtros y vuelva a pulsar **Buscar**; **Limpiar** elimina todos los criterios y facilita empezar de nuevo.

> **Captura — Usuario invitado o normal: sin resultados.** Adjuntar una captura después de aplicar filtros que no coincidan con ningún título. Debe verse **No hemos encontrado títulos con esos filtros**, el botón **Limpiar** y los filtros utilizados.

---

## 9. Ficha de una película o serie

### 9.1. Abrir una ficha

Pulse la portada o el título de cualquier elemento del catálogo. También puede acceder desde el perfil, las listas o las sugerencias relacionadas.

### 9.2. Información disponible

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

### 9.3. Ficha pública

Los usuarios no autenticados pueden consultar los datos publicados y las reseñas aprobadas. Si intentan valorar el título, aparecerá el acceso **Inicia sesión para valorar**.

En una ficha pública, **Volver al catálogo** regresa a la lista de resultados. La portada y los datos describen el título, mientras que la nota y el número de valoraciones resumen las puntuaciones de los usuarios. El botón **Inicia sesión para valorar** abre el acceso; no envía una valoración por el invitado. Si aparece una plataforma de streaming como botón o insignia, pulsarla abre su servicio oficial cuando existe un enlace; no garantiza que ese título esté disponible allí. Las tarjetas de títulos relacionados abren las fichas de esos títulos.

> **Captura — Usuario invitado: ficha pública.** Adjuntar una captura de una ficha publicada sin iniciar sesión. Deben verse portada, título, sinopsis, año, géneros, nota, plataformas, reparto y reseñas aprobadas. Debe aparecer **Inicia sesión para valorar** y no deben verse controles personales.

### 9.4. Ficha autenticada

Además de la información pública, un usuario registrado puede:

- Guardar la puntuación.
- Crear o actualizar una reseña.
- Eliminar su propia reseña.
- Añadir comentarios a reseñas aprobadas.
- Modificar o eliminar sus propios comentarios.
- Añadir el título a Favoritos, Pendientes o Vistos.
- Añadirlo a una lista personalizada.

En la ficha autenticada, el selector de puntuación y **Guardar valoración** registran la nota del usuario. El formulario de reseña sirve para publicar una opinión; las reseñas nuevas quedan pendientes de moderación. Los botones de **Mis listas** añaden o quitan el título de las listas indicadas. Para comentar, utilice el campo bajo una reseña; las acciones de edición y eliminación solo aparecen en contenido propio.

> **Captura — Usuario normal: ficha autenticada.** Adjuntar una captura completa de una ficha abierta con rol `user`. Deben verse valoración, reseña, comentarios, Favoritos, Pendientes, Vistos, listas personalizadas, plataformas, reparto y reseñas de la comunidad.

---

## 10. Perfil y actividad personal

### 10.1. Abrir el perfil

Pulse **Perfil** en la cabecera o acceda a `/profile`.

### 10.2. Datos mostrados

La pantalla permite consultar:

- Los títulos guardados.
- El número de valoraciones realizadas.
- El número de reseñas escritas.
- La media personal de las valoraciones.
- Los datos personales modificables.
- La relación completa de valoraciones.
- Las reseñas escritas y su estado de moderación.
- Los comentarios escritos.
- Las listas creadas y el número de títulos de cada una.

### 10.3. Modificar nombre o email

1. Modifique **Nombre** o **Email**.
2. Pulse **Guardar cambios**.

El nombre puede tener hasta 255 caracteres. El email debe ser válido, estar en minúsculas y no pertenecer a otra cuenta.

El usuario no puede cambiar su propio rol desde esta pantalla.

En la captura antigua, **Nombre** y **Email** contienen los datos de la cuenta y se pueden editar. Pulse **Guardar cambios** para guardar las modificaciones. Esta imagen solo muestra la zona de datos personales y contiene datos de una cuenta de ejemplo. La pantalla actual también muestra estadísticas e historial; sustituya la imagen por una captura nueva con datos de prueba.

![Edición del perfil](/docs/img/profile.png)

### 10.4. Vista del perfil completo

> **Captura — Usuario normal: perfil.** Adjuntar una captura de `/profile` con las cuatro estadísticas, el formulario **Datos personales**, el listado de valoraciones, reseñas, comentarios y listas. Debe verse una cuenta normal y no debe existir ningún campo para cambiar el rol.

---

## 11. Listas personales

### 11.1. Abrir las listas

Pulse **Mis listas** en la cabecera o acceda a `/my-lists`.

La pantalla contiene tres listas generales:

- **Favoritos**.
- **Pendientes**.
- **Vistos**.

También permite crear listas personalizadas.

### 11.2. Añadir un título a una lista general

1. Abra la ficha del título.
2. Localice **Mis listas**.
3. Pulse:
   - **Añadir a Favoritos**.
   - **Añadir a Pendientes**.
   - **Añadir a Vistos**.

Si el título ya pertenece a una de las listas, el botón cambia a **Quitar de ...**.

### 11.3. Crear una lista personalizada

1. Abra **Mis listas**.
2. Localice **Crear lista personalizada**.
3. Escriba un nombre obligatorio de hasta 100 caracteres.
4. Opcionalmente escriba una descripción de hasta 500 caracteres.
5. Pulse **Crear lista**.

### 11.4. Añadir un título a una lista personalizada

1. Abra la ficha del título.
2. Localice **Añadir a una lista personalizada**.
3. Seleccione la lista.
4. Pulse **Añadir**.

Si no se ha creado ninguna lista personalizada, este selector no aparece.

### 11.5. Quitar títulos

En **Mis listas**, pulse el botón **×** situado junto al título que desea quitar de una lista.

### 11.6. Eliminar una lista personalizada

1. Localice la lista en **Mis listas personalizadas**.
2. Pulse **Eliminar lista**.
3. Confirme la acción si el navegador solicita confirmación.

Eliminar una lista no elimina los títulos del catálogo.

En **Mis listas**, cada bloque muestra una lista y los títulos guardados en ella. El botón **×** quita únicamente el título de esa lista. En **Crear lista personalizada**, escriba un nombre y, si quiere, una descripción; **Crear lista** guarda la lista nueva. En cada lista personalizada, **Eliminar lista** borra la lista completa del usuario. En la ficha de un título, **Añadir a Favoritos/Pendientes/Vistos** guarda el título en esa lista; el botón cambia a **Quitar de...** cuando ya está guardado. Para una lista personalizada, seleccione su nombre en el menú y pulse **Añadir**.

### 11.7. Vista de Mis listas

> **Captura — Usuario normal: Mis listas.** Adjuntar una captura de `/my-lists` con **Favoritos**, **Pendientes**, **Vistos**, el formulario **Crear lista personalizada** y una lista personalizada con títulos si existe.

En la captura de la ficha, los botones de las tres listas generales cambian el estado de ese título: **Añadir** lo guarda y **Quitar** lo elimina de la lista. Si el usuario tiene listas personalizadas, el menú permite elegir una; **Añadir** confirma la operación.

### 11.8. Listas desde la ficha

> **Captura — Usuario normal: listas desde la ficha.** Adjuntar una captura del bloque **Mis listas** dentro de la ficha. Deben verse los botones para añadir o quitar **Favoritos**, **Pendientes** y **Vistos**, y el selector de lista personalizada si existe.

---

## 12. Valoraciones

### 12.1. Añadir o cambiar una valoración

1. Inicie sesión.
2. Abra la ficha de una película o serie publicada.
3. Localice **Valora este título**.
4. Seleccione una puntuación del 1 al 10.
5. Pulse **Guardar valoración**.

Si ya existe una valoración del usuario:

- El selector mostrará su puntuación anterior.
- El botón cambiará a **Actualizar valoración**.

No existe una eliminación independiente de valoración desde la ficha. Para dejar de mostrar una puntuación habría que modificarse mediante las herramientas de administración o base de datos, pero no desde la interfaz actual.

Elija una nota del menú **Tu puntuación** (de 1 a 10) y pulse **Guardar valoración** para registrarla. Si ya había puntuado ese título, el menú conserva su nota y el botón dice **Actualizar valoración**; al pulsarlo, se reemplaza la nota anterior, no se crea otra.

### 12.2. Panel de valoración

> **Captura — Usuario normal: valoración.** Adjuntar una captura del panel **Valora este título** con el selector del 1 al 10 y el botón **Guardar valoración**. Si ya existe una valoración, debe verse la puntuación seleccionada y el botón **Actualizar valoración**.

---

## 13. Reseñas y comentarios

### 13.1. Crear una reseña

1. Inicie sesión.
2. Abra la ficha del título.
3. Localice **Escribe una reseña**.
4. Opcionalmente complete **Título de la reseña**, hasta 120 caracteres.
5. Escriba la reseña. El texto es obligatorio y debe tener entre 10 y 5000 caracteres.
6. Pulse **Publicar reseña**.

La reseña queda inicialmente en estado **pendiente de moderación**. El usuario la verá marcada como pendiente y un administrador debe aprobarla para que aparezca públicamente.

### 13.2. Modificar una reseña

Si el usuario ya escribió una reseña:

1. El panel cambia a **Tu reseña**.
2. Modifique el título o el texto.
3. Pulse **Actualizar reseña**.

Una modificación vuelve a cambiar el estado de la reseña a pendiente, por lo que debe ser aprobada de nuevo.

### 13.3. Eliminar una reseña

1. Localice la reseña propia en la ficha.
2. Pulse **Eliminar mi reseña**.
3. Confirme si el navegador lo solicita.

### 13.4. Estados de una reseña

- **Pendiente**: no aparece en el listado público.
- **Aprobada/Publicada**: visible para todos.
- **Oculta**: no visible públicamente.
- **Rechazada**: no visible públicamente.

### 13.5. Escribir un comentario

1. Inicie sesión.
2. Abra una reseña aprobada.
3. Escriba un texto en **Añadir comentario**.
4. El texto debe tener entre 2 y 1000 caracteres.
5. Pulse **Comentar**.

### 13.6. Modificar o eliminar un comentario propio

Debajo de cada comentario propio aparecen las acciones correspondientes:

1. Modifique el contenido en el campo.
2. Pulse **Guardar** para actualizarlo.
3. Pulse **Eliminar** para borrarlo.

En el formulario de reseña, **Título de la reseña** es opcional; **Reseña** es obligatoria. **Publicar reseña** envía el texto a moderación y no significa que ya sea visible para todo el mundo. Si la reseña ya existe, **Actualizar reseña** vuelve a enviarla a moderación; **Eliminar mi reseña** la borra. En una reseña aprobada, escriba el comentario en **Añadir comentario** y pulse **Comentar**. Bajo los comentarios propios, **Guardar** conserva una edición y **Eliminar** borra ese comentario.

### 13.7. Formulario de reseña

> **Captura — Usuario normal: crear reseña.** Adjuntar una captura del formulario **Escribe una reseña** con **Título de la reseña**, **Reseña** y **Publicar reseña**. También puede adjuntarse una segunda captura del mensaje que indica que la reseña está pendiente de moderación.

La lista de reseñas permite leer las opiniones aprobadas. El campo **Añadir comentario** y el botón **Comentar** sirven para responder a una reseña. Los controles **Guardar** y **Eliminar** que aparecen junto a un comentario solo permiten editar o borrar los comentarios de la cuenta que ha iniciado sesión.

### 13.8. Reseñas y comentarios

> **Captura — Usuario normal: reseñas y comentarios.** Adjuntar una captura de **Reseñas de la comunidad** con una reseña aprobada y el campo **Añadir comentario**. En un comentario propio deben verse los botones **Guardar** y **Eliminar**.

---

## 14. Panel de administración

### 14.1. Acceso

Solo las cuentas con rol **Administrador** pueden entrar en `/admin`.

Los enlaces disponibles en la cabecera son:

- **Administración**.
- **Reseñas**.

Si un usuario normal intenta acceder a `/admin`, la aplicación mostrará una página de error 403: acceso prohibido.

El código **403 Forbidden** significa que la cuenta no tiene autorización para abrir esa página. No es un fallo de conexión ni indica que la cuenta haya dejado de funcionar. Use la navegación del navegador para volver a una página permitida. La pantalla actual de CineHub incluye además un botón para volver al catálogo.

La imagen siguiente es antigua y muestra el mensaje genérico del servidor, no el diseño actual de la página 403. En la pantalla actual, **Volver al catálogo** lleva al catálogo público si no hay sesión o al catálogo autenticado si la cuenta está iniciada.

### 14.2. Acceso denegado

![Acceso denegado](/docs/img/403forbidden.png)

### 14.3. Contenido del panel

El panel muestra las siguientes estadísticas:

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

En la captura adjunta, el enlace **Administración** está señalado en la cabecera; al pulsarlo se abre el panel administrativo. Sin embargo, la imagen muestra la página **Explorar** de una cuenta administradora, no el panel con las estadísticas y los accesos de gestión. Para ilustrar este apartado correctamente, hace falta una captura tomada en `/admin`.

En el panel auténtico, las tarjetas de estadísticas son informativas y muestran recuentos, no son botones. Los enlaces **Gestionar títulos**, **Gestionar géneros**, **Gestionar personas**, **Gestionar créditos** y **Gestionar usuarios** abren sus respectivos listados; **Moderar reseñas** abre la cola de moderación y **Importar desde TMDB** abre la búsqueda externa. Los títulos mejor valorados enlazan a sus fichas.

### 14.4. Vistas del panel de administración

![Panel de administración](/docs/img/administracion.png)

> **Captura — Usuario normal denegado.** Adjuntar una captura de `/admin` iniciada con una cuenta con rol `user`. Debe mostrarse la página 403 y explicar que el usuario normal no tiene permiso de administración.

> **Captura — Administrador: panel principal.** Adjuntar una captura de `/admin` iniciada con una cuenta con rol `admin`. Deben verse las estadísticas generales, los títulos mejor valorados y los enlaces a todas las gestiones.

---

## 15. Gestión de títulos

### 15.1. Acceder al listado

Desde el panel pulse **Gestionar títulos** o acceda a `/admin/titles`.

El listado muestra título, tipo, estado, géneros y acciones.

### 15.2. Crear un título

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

### 15.3. Editar un título

1. Localice el título.
2. Pulse **Editar**.
3. Modifique los campos necesarios.
4. Pulse **Guardar cambios**.

### 15.4. Publicar o desactivar

- Si el título está publicado, pulse **Desactivar** para convertirlo en borrador.
- Si el título está en borrador, pulse **Publicar**.

Solo los títulos publicados aparecen en el catálogo público.

### 15.5. Eliminar un título

1. Pulse **Eliminar** junto al título.
2. Confirme la eliminación.

Esta operación puede eliminar también los datos relacionados gestionados por la aplicación. Antes de continuar, revise que el título no sea necesario.

En el listado, **Editar** abre el formulario del título. **Publicar** hace que un borrador aparezca en el catálogo; **Desactivar** lo vuelve borrador y deja de mostrarlo públicamente. **Eliminar** borra el título después de pedir confirmación. **Nuevo título** abre el formulario de creación.

### 15.6. Listado de títulos

> **Captura — Administrador: listado de títulos.** Adjuntar una captura de `/admin/titles` con títulos publicados y en borrador, sus géneros y las acciones **Editar**, **Publicar/Desactivar** y **Eliminar** visibles.

En el formulario, **Título** y **Slug** identifican el contenido; el slug debe ser único. **Tipo** distingue película y serie, y **Estado** determina si se publica o se guarda como borrador. Complete los datos opcionales que conozca: título original, fecha, duración o temporadas/episodios, enlaces de imágenes y tráiler, plataformas, sinopsis y géneros. Las plataformas se escriben separadas por comas. Marque las casillas de los géneros que correspondan y pulse **Crear título** o **Guardar cambios** para guardar.

### 15.7. Formulario de título

> **Captura — Administrador: crear o editar título.** Adjuntar una captura de **Nuevo título** o **Editar título** con título, slug, tipo, estado, fecha, sinopsis, duración, plataformas y géneros.

---

## 16. Gestión de géneros

### 16.1. Acceder

Desde el panel pulse **Gestionar géneros** o acceda a `/admin/genres`.

### 16.2. Crear un género

1. Pulse **Nuevo género**.
2. Introduzca **Nombre**.
3. Introduzca un **Slug** único.
4. Guarde el género.

### 16.3. Editar o eliminar

- Pulse **Editar** para modificar nombre o slug.
- Pulse **Eliminar** y confirme para borrar el género.

En el listado, **Nuevo género** abre el formulario; **Editar** permite cambiar el nombre o el slug y **Eliminar** borra el género tras la confirmación. En el formulario, **Nombre** es la etiqueta que verán los usuarios y **Slug** es el identificador de URL, que debe ser único. Guarde el formulario para aplicar el alta o los cambios.

### 16.4. Géneros

> **Captura — Administrador: géneros.** Adjuntar una captura del listado y, preferiblemente, una segunda del formulario **Nuevo género** o **Editar género**. Deben verse nombre, slug, número de títulos y acciones.

---

## 17. Gestión de personas

### 17.1. Acceder

Pulse **Gestionar personas** desde el panel o acceda a `/admin/people`.

### 17.2. Crear una persona

Pulse **Nueva persona** y complete:

- Nombre obligatorio.
- Fecha de nacimiento opcional.
- URL de la foto opcional.
- Biografía opcional.

### 17.3. Editar o eliminar

- **Editar** permite modificar todos los datos.
- **Eliminar** borra la persona después de confirmación.

En el listado, el número de créditos indica en cuántos títulos participa cada persona. **Nueva persona** abre el formulario; **Editar** abre sus datos; **Eliminar** solicita confirmar el borrado. En el formulario, **Nombre** identifica a la persona, **Fecha de nacimiento** y **URL de la foto** completan su ficha y **Biografía** permite añadir información. Guarde el formulario para crearla o guardar los cambios.

### 17.4. Listado de personas

> **Captura — Administrador: listado de personas.** Adjuntar una captura de `/admin/people` con nombre, fecha de nacimiento, número de créditos y acciones **Editar** y **Eliminar**.

### 17.5. Formulario de persona

> **Captura — Administrador: crear o editar persona.** Adjuntar una captura de **Nueva persona** o **Editar persona** con nombre, fecha de nacimiento, URL de la foto y biografía visibles.

---

## 18. Gestión de créditos

### 18.1. Qué es un crédito

Un crédito vincula una persona con un título y define su papel:

- **Actor**.
- **Director**.
- **Creator**.

### 18.2. Crear un crédito

1. Pulse **Gestionar créditos**.
2. Pulse **Nuevo crédito**.
3. Seleccione el título.
4. Seleccione la persona.
5. Seleccione el rol.
6. Opcionalmente indique:
   - Personaje.
   - Orden de aparición.
7. Guarde.

### 18.3. Editar o eliminar

Use **Editar** para cambiar la relación o sus datos. Use **Eliminar** para borrar el crédito.

En el listado, cada fila relaciona un título con una persona y muestra su función, personaje y orden de aparición. **Nuevo crédito** crea una relación; **Editar** la modifica y **Eliminar** la borra. En el formulario, elija el **Título** y la **Persona**, seleccione el rol (**Actor**, **Director** o **Creator**) y, cuando corresponda, escriba **Personaje** y **Orden**. Guarde para registrar la relación.

### 18.4. Listado de créditos

> **Captura — Administrador: listado de créditos.** Adjuntar una captura de `/admin/credits` con título, persona, rol, personaje y orden visibles.

### 18.5. Formulario de crédito

> **Captura — Administrador: crear o editar crédito.** Adjuntar una captura de **Nuevo crédito** o **Editar crédito** con los selectores **Título** y **Persona**, el rol, personaje y orden visibles.

---

## 19. Gestión de usuarios

### 19.1. Acceder

Pulse **Gestionar usuarios** desde el panel o acceda a `/admin/users`.

### 19.2. Información del listado

Cada fila muestra la siguiente información:

- Nombre.
- Email.
- Rol.
- Número de reseñas.
- Número de valoraciones.

### 19.3. Editar un usuario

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

En el listado, **Editar** abre la cuenta seleccionada. En ese formulario, **Rol** permite elegir **Usuario** o **Administrador**; cambiarlo afecta los permisos de esa cuenta. Deje vacíos **Nueva contraseña** y **Confirmar contraseña** si no quiere modificar la contraseña. Si los completa, escriba la misma contraseña en ambos campos y pulse **Guardar cambios** para aplicar las modificaciones.

### 19.4. Listado de usuarios

> **Captura — Administrador: listado de usuarios.** Adjuntar una captura de `/admin/users` con cuentas normales y cuentas administradoras, su rol y los contadores de reseñas y valoraciones.

En la captura de edición, **Nombre** y **Email** modifican los datos de la cuenta; **Rol** cambia sus permisos. Los campos de contraseña son opcionales, pero si se usa uno hay que completar también la confirmación. **Guardar cambios** aplica los cambios al usuario editado, que puede ser otra cuenta de administrador.

### 19.5. Edición de usuario

> **Captura — Administrador: asignar roles.** Adjuntar una captura de **Editar usuario** con nombre, email, rol, nueva contraseña y confirmación. Debe verse claramente la opción **Usuario** o **Administrador** y explicarse que un administrador puede asignar ambos roles.

---

## 20. Moderación de reseñas

### 20.1. Abrir la moderación

Pulse **Moderar reseñas** en el panel o **Reseñas** en la cabecera.

### 20.2. Filtrar por estado

Seleccione:

- Todas las reseñas.
- Pendientes.
- Publicadas.
- Ocultas.
- Rechazadas.

Pulse **Filtrar**.

### 20.3. Aprobar, ocultar o rechazar una reseña

Para una reseña individual:

1. Modifique el selector de estado de la fila.
2. Pulse **Guardar**.

Los estados disponibles son:

- **Pendiente**.
- **Aprobar**.
- **Ocultar**.
- **Rechazar**.

### 20.4. Aplicar una acción a varias reseñas

1. Active las casillas de las reseñas que desea cambiar.
2. Elija una acción en **Acción para las reseñas seleccionadas**.
3. Pulse **Aplicar**.

### 20.5. Eliminar una reseña

Pulse **Eliminar** junto a la reseña y confirme la acción.

El selector superior filtra la tabla por estado; pulse **Filtrar** para ver solo las reseñas seleccionadas. En cada fila, cambie el estado y pulse **Guardar** para aprobar, ocultar, rechazar o dejar pendiente esa reseña. Para actuar sobre varias, marque sus casillas, elija el nuevo estado en **Acción para las reseñas seleccionadas** y pulse **Aplicar**. **Eliminar** borra una reseña y solicita confirmación.

### 20.6. Moderación individual

> **Captura — Administrador: moderar reseñas.** Adjuntar una captura de `/admin/reviews` con reseñas pendientes, aprobadas, ocultas o rechazadas y las acciones disponibles visibles.

La captura de moderación masiva debe mostrar las casillas marcadas, el estado elegido en el selector y **Aplicar**. La selección indica a qué reseñas se aplicará el cambio; revise las casillas antes de confirmar.

### 20.7. Moderación masiva

> **Captura — Administrador: moderación masiva.** Adjuntar una captura con el filtro por estado, varias casillas seleccionadas y el selector y botón **Aplicar**.

---

## 21. Importación desde TMDB

### 21.1. Abrir la importación

Desde el panel pulse **Importar desde TMDB** o abra `/admin/tmdb`.

### 21.2. Buscar contenido

1. Escriba al menos dos caracteres en **Título**.
2. Seleccione **Película** o **Serie**.
3. Pulse **Buscar**.

### 21.3. Importar un resultado

Cada resultado muestra la siguiente información:

- Título.
- Año.
- Botón **Importar**.

Pulse **Importar** junto al elemento deseado.

La importación requiere que el servidor tenga configuradas las credenciales o el token de TMDB. Si no hay configuración válida aparecerá un error.

En **Título**, escriba al menos dos caracteres del contenido que busca. En **Tipo**, elija película o serie y pulse **Buscar**. Revise el nombre y el año de los resultados; pulse **Importar** solo en la fila del contenido que quiera incorporar. Si la búsqueda no encuentra coincidencias, revise el nombre o pruebe otro tipo. Si aparece un error de TMDB, la integración puede no estar configurada o el servicio no estar disponible.

### 21.4. Búsqueda en TMDB

> **Captura — Administrador: buscar en TMDB.** Adjuntar una captura de **Importar contenido** con **Título**, **Tipo** y **Buscar** visibles.

En la tabla de resultados, cada botón **Importar** corresponde únicamente al título de esa fila. Confirme el nombre y el año antes de pulsarlo para evitar importar el resultado equivocado; después revise el mensaje de confirmación.

### 21.5. Resultados de TMDB

> **Captura — Administrador: importar desde TMDB.** Adjuntar una captura con resultados, años y botones **Importar**. Si las credenciales no están configuradas, adjuntar también la captura del error correspondiente.

---

## 22. Mensajes y errores habituales

### 22.1. Sesión o autorización

- **Las credenciales no son válidas**: revise email y contraseña.
- **403 — acceso prohibido**: la cuenta no tiene rol administrador.
- **Redirección a login**: la sesión caducó o la acción requiere autenticación.

### 22.2. Formularios

- Los campos obligatorios deben completarse.
- Los textos tienen límites máximos.
- Los emails deben ser únicos.
- Los slugs deben ser únicos.
- Las contraseñas nuevas deben tener al menos 8 caracteres.
- Las reseñas necesitan al menos 10 caracteres.
- Los comentarios necesitan al menos 2 caracteres.

### 22.3. Catálogo

- **No hay resultados que mostrar**: modifique o limpie los filtros.
- **Este título todavía no tiene sinopsis**: el registro no contiene sinopsis.
- **Sin nota**: el título todavía no tiene valoraciones.
- **404**: la ficha no existe, no está publicada o la dirección es incorrecta.

---
