# Trabajo conjunto

## Estado final del proyecto

CineHub está implementado como aplicación Laravel con Blade y MySQL, preparada para ejecutarse y demostrarse en local. El proyecto no requiere un despliegue en Internet.

La aplicación incluye:

- Registro, inicio y cierre de sesión, perfiles y roles de usuario y administrador.
- Catálogo público de películas y series con búsqueda, filtros, paginación y fichas individuales.
- Panel de administración con gestión de títulos, géneros, personas, créditos y usuarios.
- Importación progresiva del catálogo desde TMDB cuando se configuran sus credenciales.
- Valoraciones, reseñas con moderación, comentarios y listas personales y personalizadas.
- Estadísticas básicas y funcionalidades de catálogo como «Sorpréndeme».

## Responsabilidades e integración

- **Adrián:** autenticación, roles, catálogo, administración, datos iniciales e integración con TMDB.
- **Eric:** interfaz, ficha e interacciones de usuario, valoraciones, reseñas, comentarios, listas y perfil.
- **Trabajo conjunto:** integración de rutas, validación de permisos, pruebas y documentación.

Las rutas de ambas partes están integradas en `routes/web.php`.

## Verificación y documentación

La última ejecución documentada de la suite completa fue de **86 tests y 356 assertions**, el 1 de diciembre de 2026. El informe y los comandos para repetirla están en `docs/06-proves.md`.

La documentación del proyecto incluye:

- `README.md`: descripción, requisitos e instalación.
- `docs/04-installacio.md`: configuración del entorno local.
- `docs/05-manual-usuari.md`: uso de la aplicación.
- `docs/06-proves.md`: pruebas y resultado documentado.
- `docs/registre-ia.md`: cinco registros de Eric, cinco de Adrián y un cierre común.
- `CHANGELOG.md`: resumen de cambios.

Las credenciales de TMDB y demás secretos se configuran localmente en `.env`; no deben guardarse en el repositorio.
