# Pruebas de autenticación y autorización

## Comando utilizado

```bash
php artisan test
```

## Tests implementados

### Autenticación

- Registro correcto de un usuario.
- Asignación automática del rol `user`.
- Autenticación después del registro.
- Inicio de sesión correcto.
- Cierre de sesión correcto.
- Rechazo de credenciales incorrectas.
- Redirección de visitantes desde páginas protegidas.

### Autorización

- Un administrador puede acceder a `/admin`.
- Un usuario normal recibe HTTP `403`.
- Un usuario no puede cambiar su rol desde el perfil.

### Perfil

- Un usuario puede actualizar su nombre y email.
- No se permiten emails duplicados.
- El perfil muestra las valoraciones, reseñas y listas del usuario.

### Catálogo

- El catálogo público y la portada están disponibles para visitantes.
- Se prueban la búsqueda, los filtros por tipo, género, año, puntuación, director y actor, la ordenación y la paginación.
- Los títulos en borrador no aparecen en el catálogo ni en las fichas públicas.
- Las fichas muestran los datos del título, géneros, créditos, valoraciones, reseñas aprobadas, títulos relacionados y plataformas de streaming.
- «Sorpréndeme» respeta los filtros y redirige a un título publicado.

### Interacciones de usuario

- Un usuario puede crear y actualizar su valoración sin duplicarla.
- Puede crear, editar y eliminar sus reseñas, pero no modificar las de otros usuarios.
- Las reseñas pendientes solo son visibles para su autor.
- Puede comentar reseñas visibles, editar sus comentarios y eliminar los propios, pero no interactuar con reseñas pendientes ajenas ni borrar comentarios de otros usuarios.

### Listas personales

- Un usuario puede añadir títulos a favoritos, pendientes y vistos.
- Un título no se duplica dentro de la misma lista.
- Un usuario puede consultar y quitar títulos de sus listas.
- Un usuario no puede ver las listas de otro usuario.
- Un usuario puede crear listas personalizadas y gestionar sus títulos.

### Administración e importación TMDB

- Se prueban las operaciones CRUD de títulos, géneros, personas y créditos, además de la gestión de usuarios y la moderación de reseñas.
- Los usuarios normales no pueden acceder a la administración; un administrador tampoco puede quitarse a sí mismo ese rol.
- Se prueban la búsqueda e importación TMDB, la actualización de títulos ya importados, la gestión de errores de configuración y las peticiones a la API.
- La carga por lotes reanuda el cursor y deja de importar al alcanzar el límite configurado de títulos publicados.

### Seeders y datos de prueba

- Las pruebas utilizan factories y datos creados durante cada caso.
- `DatabaseSeeder` ejecuta `UsersSeeder` y `TmdbCatalogSeeder`.
- `UsersSeeder` crea tres cuentas locales de ejemplo; `TmdbCatalogSeeder` importa o actualiza títulos cuando TMDB está configurado.
- No se generan títulos ni interacciones artificiales de demostración.
- Un usuario puede crear y eliminar comentarios propios sobre reseñas visibles.
- Un usuario no puede comentar reseñas pendientes de otra persona ni borrar comentarios ajenos.
- Un administrador puede consultar, aprobar, ocultar y eliminar reseñas.
- Las relaciones entre títulos, géneros y personas son correctas.
- El seeder puede ejecutarse dos veces sin duplicar datos.

## Resultado actual

Última ejecución de la suite completa:

```text
86 tests passed
356 assertions
```

Ejecución realizada el 1 de diciembre de 2026. La suite se ejecuta contra la base MySQL independiente `cinehub_test`. PHPUnit deja vacías las credenciales de TMDB para que los tests no lancen importaciones reales. Para repetirla, configura MySQL en `.env`, crea `cinehub_test` siguiendo `docs/04-installacio.md` y ejecuta `php artisan test`.

## Validaciones adicionales

También se comprobaron:

- Sintaxis PHP de los archivos modificados.
- Registro de rutas con `php artisan route:list`.
- Compilación de vistas Blade con `php artisan view:cache`.
- Formato de código con Laravel Pint.
