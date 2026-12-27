# Plataforma de Gestión Académica

Plataforma web centralizada para instituciones educativas enfocada en la gestión de **matrículas, calificaciones e informes académicos**, con seguimiento del rendimiento estudiantil y análisis asistido por **Inteligencia Artificial**.

## Tecnologías

- **Backend:** PHP 8.2+ – Laravel (patrón MVC)
- **Base de datos:** MySQL
- **Vistas y Frontend:** Blade, HTML5, CSS3, JavaScript, Bootstrap 5
- **Gráficos:** Chart.js
- **Inteligencia Artificial:** API de IA para análisis de desempeño e informes académicos
- **Control de versiones:** Git y GitHub

## Alcance del MVP

### Roles de Usuario
1. **Administrador:** Gestiona usuarios, roles, permisos y configuración general. Único rol autorizado para generar informes con IA.
2. **Coordinador académico:** Administra programas, cursos, fichas, instructores y aprendices; supervisa procesos académicos.
3. **Instructor:** Gestiona sus cursos asignados, registra evaluaciones, ingresa calificaciones y realiza seguimiento.
4. **Aprendiz:** Consulta sus cursos, calificaciones, evaluaciones, historial y progreso académico.
5. **Director académico:** Consulta estadísticas generales, indicadores de rendimiento y reportes institucionales.

### Módulos del Sistema
1. **Usuarios:** Registro, autenticación, roles y permisos.
2. **Aprendices:** Información personal, documentos y estado.
3. **Instructores:** Registro, especialidades y asignaciones.
4. **Programas:** Creación y administración de programas.
5. **Cursos:** Fichas, grupos, competencias y asignaciones.
6. **Matrículas:** Inscripción de aprendices a cursos (control de cupo y duplicados).
7. **Evaluaciones:** Actividades (ponderación ≤ 100%), calificaciones (`0.0`–`5.0`, mínima aprobatoria `3.0`) y seguimiento de riesgo (`< 3.0`).
8. **Reportes:** Estadísticas con Chart.js, informes e historial de análisis con IA.

## Estructura del Repositorio

```text
├── docs/
│   ├── 01-documento-requisitos.md      # Problema, 5 roles, 8 módulos, 52 RF, 30 RNF y MER (9 entidades)
│   ├── 02-backlog-historias-usuario.md # Backlog con 8 épicas y 32 historias de usuario
│   └── prototipo/                      # Prototipo interactivo (HTML5 + Bootstrap 5 + Chart.js)
│       └── index.html
├── README.md
└── .gitignore
```

## Flujo de Ramas (Git)

- `main`: Versión estable / producción.
- `qa`: Rama de pruebas y validación.
- `develop`: Rama principal de integración y desarrollo.
- Ramas específicas por funcionalidad/documentación (ej. `docs/...`, `feature/...`).

## Progreso por Sprints

- **Sprint 1 (Semana 1 — Análisis y diseño):**
  - Identificación del problema, 5 roles del MVP y 8 módulos.
  - Documento de requisitos (`52 RF` y `30 RNF`) y Modelo Entidad-Relación (`9 entidades`).
  - Product Backlog (`8 épicas` y `32 historias de usuario`).
  - Prototipo interactivo navegable actualizado en `docs/prototipo/index.html`.
- **Sprint 2 (Semana 2 — Desarrollo del backend):**
  - Entorno Docker con Laravel 13, PHP 8.3+ y MySQL 8.0 (`docker-compose.yml`).
  - Migraciones, modelos Eloquent y `DatabaseSeeder` para las 9 entidades del MER.
  - Autenticación con Laravel Sanctum y middleware RBAC (`EnsureUserHasRole`) para los 5 roles.
  - API REST con 55 rutas y CRUD completo para los 8 módulos, recálculo automático de promedios/riesgo y pruebas Feature.
  - Documentación de endpoints en `docs/api/openapi.yaml` y `docs/04-api-endpoints.md`.
- **Sprint 3 (Semana 3 — Desarrollo del frontend):**
  - Vistas Blade con Bootstrap 5 y sistema de diseño AcadIA (`public/css/acadia.css`).
  - Integración Frontend ↔ API REST (`public/js/api.js`, `app.js`, `modules.js`) con manejo de tokens Sanctum y navegación RBAC.
  - Validaciones en cliente y servidor, gráficos dinámicos con Chart.js y funcionalidades completas para los 8 módulos.
  - Pruebas de integración (`11 passed, 73 assertions`).
- **Sprint 4 (Semana 4 — Pruebas y despliegue):**
  - Pruebas funcionales, de integración y matriz de usabilidad (`docs/06-pruebas-y-despliegue.md`).
  - Corrección de errores y prevención de doble envío en formularios modales.
  - Configuración de despliegue en servidor (`docker-compose.prod.yml`).
  - Manual de Marca (`docs/05-manual-de-marca.md`, `docs/manual-de-marca.html`) y Guía de Sustentación (`docs/07-guia-sustentacion.md`).
