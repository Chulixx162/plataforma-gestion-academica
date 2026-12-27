# Pruebas, Usabilidad y Despliegue — Sprint 4

**Proyecto:** AcadIA — Plataforma de Gestión Académica con IA  
**Versión:** MVP 1.0  

---

## 1. Pruebas Funcionales e Integración

Las pruebas automatizadas se ejecutan con PHPUnit (`tests/Feature/`) cubriendo autenticación, RBAC de 5 roles, reglas de negocio CRUD y flujo end-to-end Frontend ↔ API:

| Suite | Archivo | Cobertura principal | Estado |
| :--- | :--- | :--- | :--- |
| **Autenticación y RBAC** | `tests/Feature/Api/AuthTest.php` | Login, usuario inactivo (`403`), perfil, contraseña, logout | Aprobada |
| **CRUD API REST (8 módulos)** | `tests/Feature/Api/AcademicCrudTest.php` | Usuarios, aprendices + docs, instructores, programas, cursos, matrículas (cupo/duplicidad), evaluaciones (≤ 100%), notas (`0.0–5.0`), riesgo (`< 3.0`), informes IA | Aprobada |
| **Integración Web / E2E** | `tests/Feature/Web/FrontendIntegrationTest.php` | Rutas `/`, `/login`, `/dashboard`, assets CSS/JS y flujo E2E completo | Aprobada |

Comando de verificación:
```powershell
docker exec pinto_app php artisan test
```

---

## 2. Pruebas de Usabilidad

| Criterio evaluado | Resultado | Evidencia en la interfaz |
| :--- | :--- | :--- |
| **Navegación clara por rol (RBAC)** | Cumple | Menú lateral (`#0f172a`) dinámico en `public/js/app.js` según rol autenticado |
| **Prevención de errores en formularios** | Cumple | Validación HTML5/Bootstrap (`was-validated`), fechas (`end_date > start_date`), ponderación disponible y escala `0.0–5.0` |
| **Prevención de doble envío** | Cumple | Estado *Guardando...* con botón deshabilitado durante peticiones en `bindModalForm` (`public/js/modules.js`) |
| **Visibilidad de alertas y riesgo** | Cumple | Etiqueta roja `"En riesgo académico"` (`#dc2626`) y gráfico dona en Chart.js |
| **Diseño responsivo (móvil / escritorio)** | Cumple | Sidebar colapsable en `< 992px` y tablas con `table-responsive` |

---

## 3. Corrección de Errores Aplicados

- Ajuste de `Tests\Feature\ExampleTest` para validar la redirección `/` → `/login` (`302`).
- Agregado estado de carga y bloqueo temporal de botón `submit` en modales CRUD (`public/js/modules.js`) para evitar registros duplicados por doble clic.
- Ajuste de `mysqldump --no-tablespaces` para respaldos limpios en MySQL 8.0 sin privilegios `PROCESS`.

---

## 4. Despliegue en Servidor

### Opción A: Despliegue con Docker en servidor (recomendado)
1. Configurar `.env` de producción (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, credenciales `DB_*`).
2. Construir y levantar los contenedores de producción con [docker-compose.prod.yml](../../docker-compose.prod.yml):
   ```bash
   docker compose -f docker-compose.prod.yml up -d --build
   ```
3. (Solo primera vez) Cargar datos iniciales:
   ```bash
   docker exec pinto_app_prod php artisan db:seed --force
   ```

### Opción B: Despliegue tradicional (Nginx/Apache + PHP 8.3 + MySQL 8.0)
```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Apuntar el *DocumentRoot* del servidor web a la carpeta `public/`.
