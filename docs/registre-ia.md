# Registro de prompts

## Registro 1

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-10 — Adrián |
| Herramienta | GitHub Copilot |
| Objetivo | Analizar la propuesta de CineHub y crear las bases de datos necesarias para el proyecto Laravel. |
| Prompt | Analiza el archivo `E:\IA\Projecte-Vibecoding\docs\01-proposta.md` y el contenido de la proposta de proyecto y creame las bases de datos necesarias para mi proyecto de Laravel. |
| Resultado | Se analizó la propuesta y se definió la estructura de las tablas del catálogo, usuarios, géneros, personas, créditos, valoraciones, reseñas, listas y comentarios. |

## Registro 2

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-16 — Adrián |
| Herramienta | GitHub Copilot |
| Objetivo | Implementar autenticación de usuarios, roles y autorización de administradores. |
| Prompt | Necesito que crees los controladores, las request de validación, el middleware de administrador, las vistas y los tests. Modifica también las rutas, el bootstrap, los seeders y la factory de usuarios, realizando los pasos intermedios necesarios. |
| Resultado | Se crearon el registro, el inicio y el cierre de sesión, la edición del perfil, el middleware `admin`, las vistas Blade, los usuarios de prueba y los tests de autenticación y autorización. Las rutas y la configuración del middleware se validaron correctamente y Pint no detectó errores de formato. Los tests no se pudieron ejecutar porque PHP en el entorno no tiene habilitado el driver `pdo_sqlite`, requerido por la configuración de PHPUnit. |

## Registro 3

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-16 — Eric |
| Herramienta | GitHub Copilot |
| Objetivo | Crear la primera versión del layout y los componentes visuales de CineHub a partir de las vistas Blade existentes y de la propuesta visual del logo. |
| Prompt | El meu company ja ha creat les vistes. Fes una primera versió del layout i dels components de CineHub tenint en compte el logo, amb una capçalera, un buscador, filtres i una graella de pel·lícules i sèries. Fes el CSS sobre les vistes existents. |
| Resultado | Actualicé el layout global, la cabecera y la vista del dashboard con una primera interfaz de CineHub. Añadí el sistema visual con los colores negro, blanco y naranja, el buscador, el panel de filtros, las tarjetas de contenido y el diseño responsive. Validé correctamente la compilación de Vite con `npm run build`. |

## Registro 4

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-16 — Adrián |
| Herramienta | GitHub Copilot |
| Objetivo | Crear las factories y los seeders necesarios para disponer de datos de demostración del catálogo y de las interacciones de los usuarios. |
| Prompt | Crea todas las factories del proyecto, los seeders necesarios y modifica el DatabaseSeeder para generar usuarios, películas, series, géneros, personas, créditos, valoraciones, reseñas, comentarios y listas de demostración. Haz que el seeding sea repetible y actualiza la documentación del reparto de tareas. |
| Resultado | Se crearon las factories de todos los modelos y los seeders de usuarios, catálogo e interacciones, y se hizo idempotente el seeding. También se añadieron pruebas específicas; el conjunto de autenticación, perfil y seeders supera los 12 tests con 56 assertions. |

## Registro 5

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-16 — Eric |
| Herramienta | GitHub Copilot |
| Objetivo | Hacer funcionales la búsqueda por título y los filtros del catálogo. |
| Prompt | Canvia "Busca avançada" per "Buscar por título" i fes que els filtres siguin funcionals. La cerca ha de buscar pel títol i els filtres han d'incloure tipus, gènere, any des de/fins a, puntuació, director i actor. |
| Resultado | Creé `CatalogController`, conecté la ruta del dashboard con una consulta GET e implementé los filtros sobre los modelos `Title`, `Genre`, `Credit` y `Rating`. La consulta incluye título original, rango de años, puntuación media, director, actor, paginación y conservación de los filtros después de buscar. Validé la ruta con `php artisan route:list` y la compilación con `npm run build`. |

## Registro 6

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-16 — Eric |
| Herramienta | GitHub Copilot |
| Objetivo | Implementar la ficha de cada película o serie, las valoraciones y las reseñas de los usuarios. |
| Prompt | El layout ja està acabat i la base de dades i l'autenticació ja estan preparades. Passem a ressenyes i valoracions: crea una ficha de títol amb una valoració de l'1 al 10, permet actualitzar la valoració existent, crear, editar i eliminar les meves ressenyes i deixa les ressenyes noves pendents de moderació. |
| Resultado | Creé `TitleInteractionController`, la vista de detalle del título y las rutas protegidas para consultar títulos, guardar o actualizar valoraciones y crear, editar o eliminar reseñas propias. También enlacé las tarjetas del catálogo con la ficha y mostré la media, el número de valoraciones, las reseñas aprobadas y el estado de moderación de mi reseña. Validé la sintaxis PHP, las rutas, la compilación de las vistas Blade y `npm run build`. |

## Registro 7

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-17 — Eric |
| Herramienta | GitHub Copilot |
| Objetivo | Implementar las listas personales y completar el perfil con las interacciones del usuario. |
| Prompt | Vale, seguimos con implementar las listas personales, hacemos el perfil más completo y terminamos con el perfil y las pruebas. |
| Resultado | Se implementó la gestión de listas de favoritos, pendientes y vistos, con control de duplicados, consulta y eliminación. El perfil ahora muestra las valoraciones, reseñas y listas del usuario. También se añadieron pruebas de listas y perfil, y la suite completa queda validada. |

## Registro 8

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-11-17 — Eric |
| Herramienta | GitHub Copilot |
| Objetivo | Añadir mejoras de producto y presentación a las funcionalidades de usuario. |
| Prompt | Lo de las tarjetas visuales, el perfil completo, los filtros de administración, el botón «Sorpréndeme», las listas personalizadas y las estadísticas personales quiero implementarlo. |
| Resultado | Se añadieron tarjetas y estadísticas al perfil, filtros de moderación, el botón «Sorpréndeme», listas personalizadas y su gestión. También se añadieron pruebas específicas y la suite completa supera los 40 tests con 153 assertions. |

## Registro 9

| Campo | Contenido |
|---|---|
| Data i autor | 2026-11-24 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Carregar el catàleg des de TMDB de manera progressiva en lloc d'importar-lo tot durant el seeding inicial. |
| Prompt | Resum dels prompts: mostra 102 títols per pàgina i, en avançar pel catàleg, importa nous lots des de TMDB en segon pla; mantén preparada la càrrega de les pàgines següents sense haver d'importar tot el catàleg d'una vegada. |
| Resultat | Es va implementar una importació incremental amb cursor persistent, deduplicació i treballs de cua. La càrrega automàtica encadena lots de 102 títols i es limita a 2040 títols publicats. Es van afegir proves per a la importació, la cua i els límits del catàleg. |

## Registro 10

| Campo | Contenido |
|---|---|
| Data i autor | 2026-11-24 — Adrián |
| Eina | GitHub Copilot |
| Objectiu | Mostrar el rang de resultats de la pàgina actual i validar-ne el format. |
| Prompt | Mostra un resum com «Mostrant del resultat 204 al 306 sobre 2040 resultats» al catàleg i indica quan no hi ha resultats. |
| Resultat | Es va afegir el rang calculat a partir de la paginació i el missatge per al catàleg buit. Es va ajustar la prova per verificar el text sense dependre dels salts de línia del HTML; `php artisan test tests/Feature/CatalogFilterTest.php` va superar 9 proves i 26 assertions. |

## Registro 11

| Campo | Contenido |
|---|---|
| Fecha y autor | 2026-12-08 — Trabajo conjunto (Eric y Adrián) |
| Herramienta | GitHub Copilot |
| Objetivo | Registrar el cierre común del proyecto. |
| Prompt | El proyecto ya está terminado; añade una última entrada común sin listar tareas pendientes. |
| Resultado | Se registró el cierre del proyecto por trabajo conjunto. No se añadieron tareas pendientes al registro. |
