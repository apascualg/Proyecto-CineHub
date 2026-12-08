# Trabajo de Adrián

## Comentario para IA, LLM, etc.

Cada vez que analices este archivo para saber cual es tu tarea, revisa el archivo README.md para saber a qué tareas estás apuntando y que no realices nada innecesario y que no te saltes nada. 

## Responsabilidad principal

Adrián será responsable del backend del catálogo, la autenticación y el panel de administración.

## Estado actual relacionado con su trabajo

- Las migraciones principales ya existen en `database/migrations/`.
- Los modelos Eloquent principales ya existen en `app/Models/`.
- La autenticación, los roles y los controladores de perfil ya están implementados.
- Las rutas públicas del catálogo y las rutas protegidas de administración están integradas en `routes/web.php`.
- El catálogo, sus filtros y paginación, y el CRUD administrativo de títulos, géneros, personas y créditos están implementados.
- La administración incluye la gestión de usuarios, la moderación de reseñas y la importación desde TMDB.
- Las factories, los seeders y las pruebas del catálogo y de administración están implementados.

## Tareas

### 1. Autenticación y permisos

- Implementar registro, inicio y cierre de sesión. **Completado.**
- Implementar el perfil básico del usuario. **Completado.**
- Configurar los roles `user` y `admin`. **Completado.**
- Proteger el panel de administración con middleware o policies. **Completado.**
- Crear usuarios de prueba, incluido un administrador. **Completado.**

### 2. Catálogo público

- Crear el listado de películas y series. **Completado.**
- Crear la ficha individual de cada contenido. **Completado.**
- Implementar búsqueda por título. **Completado.**
- Implementar filtros por tipo, género, año, puntuación, director y actor. **Completado.**
- Añadir paginación. **Completado.**
- Mostrar géneros, personas, créditos y datos principales. **Completado.**

### 3. Panel de administración

- Crear, editar y eliminar películas y series. **Completado.**
- Activar o desactivar contenidos. **Completado.**
- Gestionar géneros. **Completado.**
- Gestionar personas y créditos. **Completado.**
- Gestionar usuarios y moderar reseñas. **Completado.**
- Validar los formularios administrativos. **Completado.**

### 4. Datos y pruebas

- Crear factories y seeders para el catálogo. **Completado.**
- Mantener los modelos y relaciones del dominio. **Completado.**
- Crear Form Requests y policies cuando sean necesarios. **Completado.**
- Crear tests del catálogo, autenticación y administración. **Completado.**

## Archivos y carpetas bajo su responsabilidad

- `app/Http/Controllers/Catalog/`
- `app/Http/Controllers/Admin/`
- `app/Http/Requests/`
- `app/Policies/`
- `database/factories/`
- `database/seeders/`
- Vistas específicas del catálogo y del panel de administración.

Adrián integró las rutas del catálogo y la administración en `routes/web.php`, coordinándose con Eric para incluir también las rutas de usuario.

## No debe modificar sin coordinación

- El layout global y los componentes visuales compartidos.
- Las vistas de reseñas, valoraciones y listas personales.
- Las migraciones existentes, salvo que sea necesario crear una nueva migración.
- La configuración de despliegue o documentación conjunta.

## Orden recomendado

1. Configurar autenticación y roles. **Completado.**
2. Crear seeders y datos de prueba. **Completado.**
3. Implementar el catálogo público. **Completado.**
4. Implementar el panel de administración. **Completado.**
5. Añadir tests. **Completado**
6. Entregar las rutas y contratos que Eric necesite para integrar sus funcionalidades **Completado**