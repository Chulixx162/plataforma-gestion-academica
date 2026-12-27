# Guía de Sustentación del MVP — AcadIA

**Proyecto:** Plataforma de Gestión Académica con Inteligencia Artificial  
**Duración sugerida:** 8 a 10 minutos  

---

## 1. Preparación antes de iniciar
1. Encender Docker Desktop y levantar el entorno:
   ```powershell
   docker compose up -d
   ```
2. Verificar acceso en navegador: `http://localhost:8000` (redirige a `/login`).
3. Tener abiertos:
   - Prototipo y Manual de Marca: `docs/manual-de-marca.html`
   - Documentación API: `docs/04-api-endpoints.md` y `docs/api/openapi.yaml`
   - Repositorio GitHub: `https://github.com/Chulixx162/plataforma-gestion-academica`

---

## 2. Estructura de la exposición (Sprints 1 al 4)

1. **Problema y Análisis (Sprint 1 — 2 min):**
   - Centralización de matrículas, calificaciones (`0.0–5.0`, mínima `3.0`), detección de riesgo académico e informes con IA.
   - 5 roles (`Administrador`, `Coordinador académico`, `Instructor`, `Aprendiz`, `Director académico`) y 8 módulos (`52 RF`, `30 RNF`, `32 HU`, MER de `9 entidades`).
2. **Identidad Visual (Manual de Marca):**
   - Marca **AcadIA**, paleta Slate & Blue (`#0f172a` / `#2563eb`), colores semánticos (`#006e2d`, `#d97706`, `#dc2626`) y tipografías (`Red Hat Text`, `Instrument Sans`, `Red Hat Mono`).
3. **Backend y Base de Datos (Sprint 2 — 2 min):**
   - Laravel 13 + MySQL 8.0 en Docker, 12 migraciones, `DatabaseSeeder`, Sanctum + middleware RBAC `EnsureUserHasRole`, 55 rutas API REST y especificación OpenAPI 3.0.
4. **Frontend Integrado y Demo en Vivo (Sprint 3 — 3 min):**
   - Iniciar sesión en `http://localhost:8000/login` como `admin@pinto.edu.co` (`Password123!`).
   - Mostrar Dashboard con KPIs y Chart.js, crear/calificar una evaluación `< 3.0` viendo la alerta `"En riesgo académico"`, y generar un informe con IA.
   - Cambiar a `aprendiz@pinto.edu.co` para mostrar la vista restringida (*Mis Calificaciones*).
5. **Pruebas y Despliegue (Sprint 4 — 1.5 min):**
   - Ejecutar `docker exec pinto_app php artisan test` (**11 passed, 73 assertions**).
   - Mostrar `docker-compose.prod.yml` y el flujo Git (`feature/*` → `develop` → `qa` → `main`).
