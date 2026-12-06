# Documento de Especificación de Requisitos y Diseño — Plataforma de Gestión Académica

**Versión:** 1.0  
**Fecha:** 30 de noviembre de 2026  
**Sprint:** Sprint 1 — Análisis y diseño  

---

## 1. Identificación del Problema

### 1.1 Descripción de la situación actual
En muchas instituciones educativas, la administración de matrículas, calificaciones e informes académicos se realiza mediante hojas de cálculo dispersas, documentos físicos o herramientas desconectadas. Esto dificulta el control centralizado de la información y retrasa el seguimiento oportuno del desempeño estudiantil.

### 1.2 Problemas principales detectados
- **Gestión dispersa de matrículas y notas:** Información duplicada, desactualizada o propensa a errores al consolidar calificaciones manualmente.
- **Demora en la generación de informes:** Instructores, coordinadores y directivos invierten demasiado tiempo recopilando datos para emitir reportes académicos.
- **Detección tardía de bajo rendimiento:** El seguimiento reactivo impide identificar a tiempo a los aprendices en riesgo académico para aplicar planes de mejora.
- **Falta de indicadores centralizados:** Ausencia de estadísticas e indicadores en tiempo real para apoyar la toma de decisiones institucionales.

### 1.3 Solución propuesta
Desarrollar una **Plataforma Web de Gestión Académica** centralizada en **Laravel + MySQL + Blade + Bootstrap + Chart.js**, enfocada en el manejo integral de matrículas, notas e informes, e integrando una **API de Inteligencia Artificial** para analizar el desempeño estudiantil, generar informes automáticos e identificar situaciones de bajo rendimiento.

---

## 2. Identificación de Usuarios y Módulos del MVP

### 2.1 Usuarios y Responsabilidades

| Usuario | Responsabilidades |
| :--- | :--- |
| **1. Administrador** | Gestiona usuarios, roles, permisos y configuración general de la plataforma. Tiene acceso completo al sistema. |
| **2. Coordinador académico** | Administra programas, cursos, fichas, instructores y aprendices. Supervisa los procesos académicos. |
| **3. Instructor** | Gestiona sus cursos asignados, registra evaluaciones, ingresa calificaciones y realiza seguimiento a los aprendices. |
| **4. Aprendiz** | Consulta sus cursos, calificaciones, evaluaciones, historial y progreso académico. |
| **5. Director académico** | Consulta estadísticas generales, indicadores de rendimiento y reportes institucionales para la toma de decisiones. |

### 2.2 Módulos del Sistema

| Módulo | Funcionalidades principales |
| :--- | :--- |
| **1. Usuarios** | Registro, autenticación, roles y permisos |
| **2. Aprendices** | Información personal, documentos y estado |
| **3. Instructores** | Registro, especialidades y asignaciones |
| **4. Programas** | Creación y administración de programas |
| **5. Cursos** | Fichas, grupos, competencias y asignaciones |
| **6. Matrículas** | Inscripción de aprendices a cursos |
| **7. Evaluaciones** | Actividades, calificaciones y seguimiento |
| **8. Reportes** | Estadísticas, informes y análisis con IA |

---

## 3. Requisitos Funcionales (RF)

### Módulo 1: Usuarios
- **RF-01:** El sistema debe permitir el inicio y cierre de sesión mediante correo electrónico y contraseña, aplicando control de acceso basado en los 5 roles del MVP (`administrador`, `coordinador_academico`, `instructor`, `aprendiz`, `director_academico`).
- **RF-02:** El **Administrador** debe poder registrar, consultar, editar, asignar roles/permisos y activar/inactivar usuarios en la plataforma.
- **RF-03:** Cada usuario autenticado debe poder consultar su perfil y actualizar sus datos básicos de contacto y contraseña.

### Módulo 2: Aprendices
- **RF-04:** El **Administrador** y el **Coordinador académico** deben poder registrar, consultar, editar y gestionar la información personal, documento de identidad y estado (`activo`, `inactivo`, `retirado`) de los aprendices.
- **RF-05:** El sistema debe validar que el número de documento y el correo electrónico del aprendiz sean únicos.

### Módulo 3: Instructores
- **RF-06:** El **Administrador** y el **Coordinador académico** deben poder registrar, consultar, editar y gestionar instructores, incluyendo sus especialidades y estado.
- **RF-07:** El sistema debe permitir asignar instructores a uno o más cursos/fichas y consultar su carga académica asignada.

### Módulo 4: Programas
- **RF-08:** El **Administrador** y el **Coordinador académico** deben poder crear, listar, editar y activar/inactivar programas de formación (código único, nombre, nivel, duración y descripción).

### Módulo 5: Cursos
- **RF-09:** El **Administrador** y el **Coordinador académico** deben poder crear, listar, editar y gestionar cursos (fichas/grupos) asociados a un programa de formación, definiendo competencias, fechas de inicio/fin, instructor asignado y estado (`activo`, `finalizado`, `inactivo`).

### Módulo 6: Matrículas
- **RF-10:** El **Administrador** y el **Coordinador académico** deben poder matricular aprendices activos en cursos disponibles, impidiendo matrículas duplicadas del mismo aprendiz en un mismo curso.
- **RF-11:** El sistema debe permitir consultar el listado de aprendices matriculados por curso y el historial de matrículas por aprendiz, gestionando el estado de la matrícula (`activa`, `retirada`, `aprobada`, `reprobada`).

### Módulo 7: Evaluaciones
- **RF-12:** El **Instructor** (en sus cursos asignados) y el **Administrador** deben poder crear, editar y eliminar actividades evaluativas dentro de un curso, especificando título, descripción, fecha y porcentaje de ponderación.
- **RF-13:** El sistema debe validar que la suma de los porcentajes de las evaluaciones de un curso no supere el **100%**.
- **RF-14:** El **Instructor** debe poder registrar y actualizar las calificaciones de cada aprendiz en la escala de **`0.0` a `5.0`** (nota mínima aprobatoria **`3.0`**), incluyendo observaciones cualitativas.
- **RF-15:** El sistema debe calcular automáticamente el promedio ponderado acumulado de cada aprendiz y marcar como **"En riesgo académico"** a quienes tengan promedio inferior a **`3.0`**.
- **RF-16:** El **Aprendiz** debe poder consultar sus cursos, evaluaciones, calificaciones, observaciones, historial y progreso académico.

### Módulo 8: Reportes
- **RF-17:** El sistema debe mostrar un **Dashboard estadístico** con gráficos interactivos en **Chart.js** adaptados al rol (promedios por curso, distribución de rendimiento y alertas tempranas), permitiendo al **Director académico** y **Coordinador académico** consultar estadísticas generales e indicadores institucionales.
- **RF-18:** El sistema debe integrar una **API de Inteligencia Artificial** para generar informes académicos y análisis de desempeño (por aprendiz o por curso), identificando fortalezas, debilidades, nivel de riesgo (`bajo`, `medio`, `alto`) y recomendaciones pedagógicas.
- **RF-19:** La generación de nuevos informes y análisis con Inteligencia Artificial estará habilitada **exclusivamente para el rol Administrador**.
- **RF-20:** El sistema debe almacenar el historial de informes generados por la IA en la base de datos para su consulta por los roles directivos/autorizados y permitir su impresión o exportación a PDF.

---

## 4. Requisitos No Funcionales (RNF)

- **RNF-01 (Arquitectura y Mantenibilidad):** El backend debe desarrollarse en PHP con el framework **Laravel** siguiendo el patrón MVC, migraciones, seeders y separación de lógica de negocio en servicios (especialmente para el cliente de la API de IA).
- **RNF-02 (Seguridad y Control de Acceso):** Las contraseñas deben almacenarse cifradas (bcrypt/Argon2), los formularios deben incluir protección CSRF, las consultas deben prevenir inyección SQL mediante Eloquent/Query Builder y todas las rutas deben protegerse con middlewares de autenticación y autorización estricta para los 5 roles.
- **RNF-03 (Usabilidad y Diseño Responsivo):** La interfaz construida con **Blade, HTML5, CSS3, JavaScript y Bootstrap** debe ser responsiva (escritorio, tablet y móvil), clara e intuitiva.
- **RNF-04 (Rendimiento):** Las vistas principales, listados paginados y gráficos de **Chart.js** deben cargar en menos de 2 segundos en condiciones normales de red local, optimizando consultas con *eager loading* en Eloquent.
- **RNF-05 (Integridad de Datos):** La base de datos **MySQL** debe garantizar integridad referencial mediante llaves foráneas, restricciones únicas y validaciones de escala (`0.0`–`5.0`) y porcentajes (`<= 100%`) tanto en cliente como en servidor.
- **RNF-06 (Resiliencia de API Externa):** Las llamadas a la API de Inteligencia Artificial deben manejar tiempos de espera (*timeouts*), errores de conexión y límites de cuota sin bloquear el resto de la plataforma, mostrando mensajes claros al Administrador.
- **RNF-07 (Control de Versiones):** Todo el código fuente y documentación debe gestionarse con **Git y GitHub** siguiendo el flujo de ramas (`main`, `develop`, `qa` y ramas específicas por funcionalidad) mediante commits descriptivos.

---

## 5. Modelo Entidad-Relación (MER)

### 5.1 Diagrama Entidad-Relación

```mermaid
erDiagram
    USERS ||--o{ COURSES : "instruye (instructor_id)"
    USERS ||--o{ ENROLLMENTS : "se matricula (apprentice_id)"
    USERS ||--o{ AI_REPORTS : "solicita (requested_by)"
    TRAINING_PROGRAMS ||--o{ COURSES : "contiene"
    COURSES ||--o{ ENROLLMENTS : "tiene"
    COURSES ||--o{ EVALUATIONS : "define"
    ENROLLMENTS ||--o{ GRADES : "registra"
    EVALUATIONS ||--o{ GRADES : "corresponde a"

    USERS {
        bigint id PK
        string document_number UK
        string name
        string email UK
        string password
        enum role "admin, instructor, apprentice"
        string phone
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    TRAINING_PROGRAMS {
        bigint id PK
        string code UK
        string name
        string level
        int duration_months
        text description
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    COURSES {
        bigint id PK
        bigint training_program_id FK
        bigint instructor_id FK
        string code UK
        string name
        text description
        date start_date
        date end_date
        enum status "active, finished, inactive"
        timestamp created_at
        timestamp updated_at
    }

    ENROLLMENTS {
        bigint id PK
        bigint apprentice_id FK
        bigint course_id FK
        date enrollment_date
        enum status "active, withdrawn, passed, failed"
        decimal final_average
        timestamp created_at
        timestamp updated_at
    }

    EVALUATIONS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        decimal weight_percentage
        decimal max_score
        date evaluation_date
        timestamp created_at
        timestamp updated_at
    }

    GRADES {
        bigint id PK
        bigint enrollment_id FK
        bigint evaluation_id FK
        decimal score
        text observations
        timestamp graded_at
        timestamp created_at
        timestamp updated_at
    }

    AI_REPORTS {
        bigint id PK
        bigint requested_by FK
        string target_type "apprentice, course"
        bigint target_id
        enum risk_level "low, medium, high"
        longtext summary
        longtext recommendations
        json metrics_snapshot
        timestamp generated_at
        timestamp created_at
        timestamp updated_at
    }
```

### 5.2 Diccionario Resumido de Entidades

1. **`users`**: Centraliza los usuarios del sistema diferenciados por `role` (`admin`, `instructor`, `apprentice`).
2. **`training_programs`**: Representa los programas de formación académica (ej. *Tecnólogo en Análisis y Desarrollo de Software*).
3. **`courses`**: Representa los cursos o materias pertenecientes a un programa de formación y dirigidos por un instructor.
4. **`enrollments`**: Tabla intermedia con atributos propios que vincula a un aprendiz con un curso, guardando fecha, estado y promedio acumulado (`final_average`). Restricción única `(apprentice_id, course_id)`.
5. **`evaluations`**: Actividades evaluativas de un curso con su porcentaje de peso (`weight_percentage`) y nota máxima (`max_score`).
6. **`grades`**: Calificaciones obtenidas por una matrícula (`enrollment_id`) en una evaluación específica (`evaluation_id`). Restricción única `(enrollment_id, evaluation_id)`.
7. **`ai_reports`**: Historial de análisis e informes generados por la API de Inteligencia Artificial, indicando nivel de riesgo, resumen ejecutivo y recomendaciones.
