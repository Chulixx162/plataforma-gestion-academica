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
- **RF-01:** El sistema debe permitir el inicio y cierre de sesión mediante correo electrónico y contraseña.
- **RF-02:** El sistema debe aplicar control de acceso basado en los 5 roles del MVP (`administrador`, `coordinador_academico`, `instructor`, `aprendiz`, `director_academico`).
- **RF-03:** El **Administrador** debe poder registrar nuevos usuarios asignándoles un rol específico y estado inicial.
- **RF-04:** El **Administrador** debe poder consultar, filtrar por rol/estado y buscar usuarios por nombre, correo o documento.
- **RF-05:** El **Administrador** debe poder editar la información, cambiar el rol y activar/inactivar cuentas de usuario.
- **RF-06:** El sistema debe impedir que un usuario inactivo inicie sesión, mostrando un mensaje informativo.
- **RF-07:** Todo usuario autenticado debe poder consultar su perfil, actualizar sus datos de contacto y cambiar su contraseña validando la actual.

### Módulo 2: Aprendices
- **RF-08:** El **Administrador** y el **Coordinador académico** deben poder registrar aprendices con su información personal (nombres, apellidos, tipo y número de documento, correo, teléfono y dirección).
- **RF-09:** El sistema debe validar que el número de documento y el correo electrónico del aprendiz sean únicos.
- **RF-10:** El **Administrador** y el **Coordinador académico** deben poder consultar, buscar y editar la ficha de información personal de cada aprendiz.
- **RF-11:** El sistema debe permitir gestionar documentos adjuntos o referencias documentales asociadas al perfil del aprendiz.
- **RF-12:** El **Administrador** y el **Coordinador académico** deben poder actualizar el estado académico del aprendiz (`activo`, `inactivo`, `retirado`, `egresado`).
- **RF-13:** El sistema debe permitir consultar la hoja de vida académica del aprendiz con sus cursos matriculados e historial de estados.

### Módulo 3: Instructores
- **RF-14:** El **Administrador** y el **Coordinador académico** deben poder registrar instructores con sus datos personales, profesión y especialidad académica.
- **RF-15:** El **Administrador** y el **Coordinador académico** deben poder editar la información, especialidades y estado (`activo`, `inactivo`) de los instructores.
- **RF-16:** El sistema debe permitir filtrar y buscar instructores por nombre, documento o especialidad.
- **RF-17:** El **Administrador** y el **Coordinador académico** deben poder asignar un instructor responsable a cada curso o ficha.
- **RF-18:** El sistema debe mostrar al **Instructor** y a los roles directivos la carga académica (listado de cursos/fichas asignados) por instructor.
- **RF-19:** El sistema debe impedir asignar un curso a un usuario que no tenga el rol `instructor` en estado activo.

### Módulo 4: Programas
- **RF-20:** El **Administrador** y el **Coordinador académico** deben poder crear programas de formación con código único, nombre, nivel (`técnico`, `tecnólogo`, `curso corto`, `diplomado`), duración en meses y descripción.
- **RF-21:** El **Administrador** y el **Coordinador académico** deben poder consultar, buscar y editar la información de los programas de formación.
- **RF-22:** El **Administrador** y el **Coordinador académico** deben poder activar o inactivar programas de formación sin eliminar su historial.
- **RF-23:** El sistema debe mostrar en el detalle de cada programa el listado de cursos o fichas asociados y la cantidad total de aprendices vinculados.
- **RF-24:** El sistema debe validar que el código del programa de formación sea único antes de guardarlo.

### Módulo 5: Cursos
- **RF-25:** El **Administrador** y el **Coordinador académico** deben poder crear cursos (fichas o grupos) asociados obligatoriamente a un programa de formación activo.
- **RF-26:** El sistema debe registrar para cada curso su código único/ficha, nombre, competencias asociadas, fecha de inicio, fecha de finalización, cupo máximo y estado (`activo`, `finalizado`, `inactivo`).
- **RF-27:** El sistema debe validar que la fecha de finalización de un curso sea posterior a su fecha de inicio.
- **RF-28:** El **Administrador** y el **Coordinador académico** deben poder editar los datos del curso, cambiar su instructor asignado o actualizar su estado.
- **RF-29:** El **Instructor** debe poder consultar únicamente el detalle y las competencias de los cursos que tiene asignados.
- **RF-30:** El **Coordinador académico** y el **Director académico** deben poder filtrar cursos por programa, instructor y estado.

### Módulo 6: Matrículas
- **RF-31:** El **Administrador** y el **Coordinador académico** deben poder matricular aprendices activos en cursos con estado `activo`.
- **RF-32:** El sistema debe impedir matricular al mismo aprendiz más de una vez en un mismo curso.
- **RF-33:** El sistema debe validar el cupo máximo disponible del curso antes de confirmar una nueva matrícula.
- **RF-34:** El sistema debe registrar automáticamente la fecha de matrícula, estado inicial (`activa`) y promedio inicial (`0.00`).
- **RF-35:** El **Administrador** y el **Coordinador académico** deben poder cambiar el estado de una matrícula (`activa`, `retirada`, `aprobada`, `reprobada`) dejando constancia de la actualización.
- **RF-36:** El sistema debe permitir consultar la lista de aprendices matriculados por curso y el historial completo de matrículas de un aprendiz.

### Módulo 7: Evaluaciones
- **RF-37:** El **Instructor** (en sus cursos asignados) y el **Administrador** deben poder crear actividades evaluativas indicando título, descripción, fecha de evaluación y porcentaje de ponderación.
- **RF-38:** El sistema debe validar que la suma de porcentajes (`weight_percentage`) de todas las evaluaciones de un curso no supere el **100%**.
- **RF-39:** El sistema debe mostrar en pantalla el porcentaje ya asignado y el porcentaje disponible del curso al crear o editar evaluaciones.
- **RF-40:** El **Instructor** y el **Administrador** deben poder editar o eliminar una evaluación mientras no tenga calificaciones asociadas o confirmando su recalculo.
- **RF-41:** El **Instructor** debe poder registrar y actualizar las calificaciones de los aprendices matriculados en una evaluación dentro de la escala de **`0.0` a `5.0`**.
- **RF-42:** El sistema debe validar que ninguna calificación ingresada sea menor a `0.0` ni mayor a `5.0`.
- **RF-43:** El **Instructor** debe poder registrar observaciones cualitativas por cada calificación ingresada.
- **RF-44:** El sistema debe calcular y actualizar automáticamente el promedio ponderado acumulado (`final_average`) de cada aprendiz en el curso al guardar o modificar una nota.
- **RF-45:** El sistema debe identificar y marcar automáticamente como **"En riesgo académico"** a los aprendices cuyo promedio acumulado sea inferior a la nota mínima aprobatoria (**`3.0`**).
- **RF-46:** El **Aprendiz** debe poder consultar sus cursos matriculados, el detalle de sus evaluaciones, calificaciones obtenidas, observaciones del instructor y su progreso acumulado.

### Módulo 8: Reportes
- **RF-47:** El sistema debe mostrar un **Dashboard principal** adaptado a cada uno de los 5 roles con indicadores clave (KPIs) relevantes.
- **RF-48:** El sistema debe renderizar gráficos estadísticos interactivos con **Chart.js** (promedio por curso, distribución de rendimiento óptimo/regular/en riesgo y evolución de calificaciones).
- **RF-49:** El **Director académico**, **Coordinador académico** y **Administrador** deben poder consultar estadísticas institucionales, tasas de aprobación/reprobación y listados de aprendices en riesgo académico.
- **RF-50:** El sistema debe integrar una **API de Inteligencia Artificial** para generar informes académicos y análisis de desempeño (individual por aprendiz o grupal por curso), determinando nivel de riesgo (`bajo`, `medio`, `alto`), resumen ejecutivo y recomendaciones pedagógicas.
- **RF-51:** La acción de generar nuevos informes y análisis mediante Inteligencia Artificial estará restringida **exclusivamente al rol Administrador**.
- **RF-52:** El sistema debe almacenar el historial de informes generados por la IA en la base de datos para su consulta por los roles autorizados y ofrecer una vista lista para imprimir o exportar a PDF.

---

## 4. Requisitos No Funcionales (RNF)

### Seguridad y Control de Acceso
- **RNF-01:** Las contraseñas de todos los usuarios deben almacenarse cifradas mediante hash seguro (`bcrypt` o `Argon2id`) usando los mecanismos nativos de Laravel.
- **RNF-02:** Todos los formularios web deben incluir tokens de protección contra ataques CSRF (*Cross-Site Request Forgery*).
- **RNF-03:** Todas las consultas a la base de datos deben ejecutarse mediante Eloquent ORM o Query Builder con parámetros enlazados para prevenir inyección SQL.
- **RNF-04:** Todas las vistas Blade deben escapar las salidas de datos por defecto (`{{ }}`) para prevenir ataques XSS (*Cross-Site Scripting*).
- **RNF-05:** Todas las rutas privadas deben estar protegidas por middlewares de autenticación y verificación estricta de rol (retornando HTTP 403 ante accesos no autorizados).
- **RNF-06:** Las credenciales sensibles (base de datos, clave de API de IA, correo) deben gestionarse exclusivamente mediante variables de entorno (`.env`) y nunca incluirse en el repositorio Git.
- **RNF-07:** Las sesiones de usuario deben expirar tras un periodo configurable de inactividad y regenerar su identificador al iniciar sesión.

### Arquitectura y Mantenibilidad
- **RNF-08:** El backend debe desarrollarse en **PHP 8.2+** con el framework **Laravel** siguiendo el patrón arquitectónico MVC.
- **RNF-09:** La estructura de la base de datos debe gestionarse mediante **migraciones** y **seeders** versionados en Laravel.
- **RNF-10:** Las validaciones de entrada de formularios deben centralizarse en clases `FormRequest` de Laravel, además de contar con validación en frontend.
- **RNF-11:** La integración con la API de Inteligencia Artificial y el cálculo de promedios ponderados deben encapsularse en clases de servicio dedicadas (`Services`) desacopladas de los controladores.
- **RNF-12:** El código debe seguir los estándares de estilo **PSR-12** y mantener nombres descriptivos en clases, métodos, rutas y variables.

### Usabilidad y Experiencia de Usuario
- **RNF-13:** Las interfaces construidas con **Blade, HTML5, CSS3, JavaScript y Bootstrap** deben ser 100% responsivas, adaptándose correctamente a escritorio, tablet y móvil.
- **RNF-14:** La navegación debe mantener una estructura consistente (menú lateral/superior según rol) con un máximo de 3 clics para llegar a cualquier módulo principal.
- **RNF-15:** Toda acción de creación, edición o eliminación debe mostrar retroalimentación visual clara al usuario (alertas de éxito, advertencia o error).
- **RNF-16:** Las acciones destructivas o cambios críticos (inactivar usuario, eliminar evaluación, cambiar estado de matrícula) deben solicitar confirmación previa mediante modal o diálogo.
- **RNF-17:** Los listados extensos (aprendices, cursos, matrículas, informes) deben incluir paginación, búsqueda y filtros combinables.
- **RNF-18:** Los reportes y vistas de informes con IA deben contar con estilos de impresión (`@media print`) para facilitar su exportación limpia a PDF desde el navegador.

### Rendimiento y Escalabilidad
- **RNF-19:** Las vistas principales del sistema deben cargar en menos de 2 segundos en entorno local bajo condiciones normales.
- **RNF-20:** Las consultas con relaciones en Eloquent deben utilizar carga ansiosa (*eager loading* con `with()`) para evitar el problema de consultas `N+1`.
- **RNF-21:** Los endpoints o datos consumidos por **Chart.js** deben entregar únicamente los agregados necesarios para optimizar la memoria y velocidad de renderizado.
- **RNF-22:** La arquitectura debe permitir escalar hacia nuevos módulos académicos o nuevas integraciones de proveedores de IA sin reescribir el núcleo del sistema.

### Base de Datos e Integridad
- **RNF-23:** El sistema debe utilizar **MySQL** como motor de base de datos relacional con codificación `utf8mb4_unicode_ci`.
- **RNF-24:** Todas las relaciones entre tablas deben garantizar integridad referencial mediante llaves foráneas (`FOREIGN KEY`) y restricciones únicas (`UNIQUE`) apropiadas.
- **RNF-25:** Las calificaciones y promedios deben almacenarse con precisión decimal exacta (`DECIMAL(4,2)`) para evitar errores de redondeo en escala `0.0`–`5.0`.
- **RNF-26:** El sistema debe priorizar el borrado lógico o cambio de estado (`activo`/`inactivo`) frente al borrado físico en entidades con historial académico.

### Disponibilidad, Resiliencia de IA y Calidad
- **RNF-27:** Las peticiones HTTP a la API externa de Inteligencia Artificial deben configurar un tiempo límite (*timeout*) máximo de 30 segundos y manejar errores de red o cuota sin bloquear la aplicación.
- **RNF-28:** Ante un fallo de la API de IA, el sistema debe registrar el error en los logs de Laravel y mostrar un mensaje amigable al Administrador.
- **RNF-29:** El sistema debe ser compatible con los navegadores modernos actuales (Google Chrome, Microsoft Edge, Mozilla Firefox).
- **RNF-30:** Todo el desarrollo y la documentación deben versionarse en **Git y GitHub** utilizando el flujo de ramas (`main`, `develop`, `qa` y ramas específicas por funcionalidad) y commits descriptivos.

---

## 5. Modelo Entidad-Relación (MER)

### 5.1 Diagrama Entidad-Relación

```mermaid
erDiagram
    USERS ||--o| INSTRUCTOR_PROFILES : "tiene perfil docente"
    USERS ||--o{ APPRENTICE_DOCUMENTS : "adjunta (apprentice_id)"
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
        string document_type
        string document_number UK
        string name
        string email UK
        string password
        enum role "administrador, coordinador_academico, instructor, aprendiz, director_academico"
        string phone
        string address
        enum status "activo, inactivo, retirado, egresado"
        timestamp created_at
        timestamp updated_at
    }

    APPRENTICE_DOCUMENTS {
        bigint id PK
        bigint apprentice_id FK
        string document_name
        string document_type
        string file_path
        timestamp uploaded_at
        timestamp created_at
        timestamp updated_at
    }

    INSTRUCTOR_PROFILES {
        bigint id PK
        bigint user_id FK
        string profession
        string specialty
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    TRAINING_PROGRAMS {
        bigint id PK
        string code UK
        string name
        enum level "tecnico, tecnologo, curso_corto, diplomado"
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
        text competencies
        int max_capacity
        date start_date
        date end_date
        enum status "activo, finalizado, inactivo"
        timestamp created_at
        timestamp updated_at
    }

    ENROLLMENTS {
        bigint id PK
        bigint apprentice_id FK
        bigint course_id FK
        date enrollment_date
        enum status "activa, retirada, aprobada, reprobada"
        decimal final_average "0.00 - 5.00"
        boolean is_at_risk "promedio < 3.00"
        timestamp created_at
        timestamp updated_at
    }

    EVALUATIONS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        decimal weight_percentage "suma <= 100"
        decimal max_score "5.00"
        date evaluation_date
        timestamp created_at
        timestamp updated_at
    }

    GRADES {
        bigint id PK
        bigint enrollment_id FK
        bigint evaluation_id FK
        decimal score "0.00 - 5.00"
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
        enum risk_level "bajo, medio, alto"
        longtext summary
        longtext recommendations
        json metrics_snapshot
        timestamp generated_at
        timestamp created_at
        timestamp updated_at
    }
```

### 5.2 Diccionario Resumido de Entidades

1. **`users`**: Centraliza todos los usuarios del sistema diferenciados por los 5 roles del MVP (`administrador`, `coordinador_academico`, `instructor`, `aprendiz`, `director_academico`), documento único y estado.
2. **`apprentice_documents`**: Almacena los documentos de soporte asociados a la ficha de cada aprendiz.
3. **`instructor_profiles`**: Registra la profesión, especialidad académica y disponibilidad de los instructores.
4. **`training_programs`**: Representa los programas de formación académica con código único, nivel, duración y estado.
5. **`courses`**: Representa los cursos o fichas pertenecientes a un programa, con competencias, cupo máximo (`max_capacity`), fechas e instructor asignado.
6. **`enrollments`**: Tabla de matrículas con restricción única `(apprentice_id, course_id)`, fecha, estado, promedio ponderado (`final_average` en escala `0.00`–`5.00`) e indicador de riesgo (`is_at_risk` cuando `< 3.00`).
7. **`evaluations`**: Actividades evaluativas de un curso con porcentaje (`weight_percentage`, cuya suma por curso es `<= 100%`) y nota máxima (`5.00`).
8. **`grades`**: Calificaciones obtenidas por una matrícula en una evaluación (`0.00`–`5.00`) junto con observaciones cualitativas. Restricción única `(enrollment_id, evaluation_id)`.
9. **`ai_reports`**: Historial de análisis e informes generados por la API de IA (solicitados exclusivamente por el rol `administrador`), con nivel de riesgo, resumen ejecutivo y recomendaciones.
