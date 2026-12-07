# Especificación de Requisitos de Software (SRS)
## Plataforma de Gestión Académica con Inteligencia Artificial

**Estándar de referencia:** IEEE Std 830-1998 (*IEEE Recommended Practice for Software Requirements Specifications*)  
**Versión:** 1.0  
**Fecha:** 7 de diciembre de 2026  
**Estado:** Borrador inicial (Sprint 1 — Análisis y diseño)  

---

### Control de Versiones

| Versión | Fecha | Descripción del cambio | Responsable |
| :--- | :--- | :--- | :--- |
| 1.0 | 2026-12-07 | Creación inicial del SRS bajo el estándar IEEE Std 830-1998 a partir de la especificación de requisitos, backlog y prototipo del MVP. | Equipo de Análisis y Desarrollo |

---

## Tabla de Contenido

1. [Introducción](#1-introducción)
   - [1.1 Propósito](#11-propósito)
   - [1.2 Alcance](#12-alcance)
   - [1.3 Definiciones, acrónimos y abreviaturas](#13-definiciones-acrónimos-y-abreviaturas)
   - [1.4 Referencias](#14-referencias)
   - [1.5 Visión general del documento](#15-visión-general-del-documento)
2. [Descripción General](#2-descripción-general)
   - [2.1 Perspectiva del producto](#21-perspectiva-del-producto)
   - [2.2 Funciones del producto](#22-funciones-del-producto)
   - [2.3 Características de los usuarios](#23-características-de-los-usuarios)
   - [2.4 Restricciones](#24-restricciones)
   - [2.5 Suposiciones y dependencias](#25-suposiciones-y-dependencias)
   - [2.6 Distribución de requisitos](#26-distribución-de-requisitos)
3. [Requisitos Específicos](#3-requisitos-específicos)
   - [3.1 Requisitos de interfaces externas](#31-requisitos-de-interfaces-externas)
   - [3.2 Requisitos funcionales](#32-requisitos-funcionales)
   - [3.3 Requisitos de rendimiento](#33-requisitos-de-rendimiento)
   - [3.4 Restricciones de diseño](#34-restricciones-de-diseño)
   - [3.5 Atributos del sistema de software](#35-atributos-del-sistema-de-software)
   - [3.6 Otros requisitos (Base de datos lógica y reglas de negocio)](#36-otros-requisitos-base-de-datos-lógica-y-reglas-de-negocio)
4. [Apéndices](#4-apéndices)
   - [Apéndice A: Matriz de permisos por rol (RBAC)](#apéndice-a-matriz-de-permisos-por-rol-rbac)
   - [Apéndice B: Matriz de trazabilidad (Módulo ↔ Épica ↔ HU ↔ RF ↔ Entidad)](#apéndice-b-matriz-de-trazabilidad-módulo--épica--hu--rf--entidad)

---

## 1. Introducción

### 1.1 Propósito
El propósito de este documento es definir de manera formal, completa e inequívoca los requisitos funcionales, no funcionales, de interfaz, de datos y de calidad de la **Plataforma de Gestión Académica con Inteligencia Artificial**, siguiendo la estructura recomendada por el estándar **IEEE Std 830-1998**.

Este documento está dirigido a:
- **Equipo de desarrollo (Backend y Frontend):** como base técnica para implementar módulos, controladores, modelos, vistas y servicios.
- **Equipo de aseguramiento de la calidad (QA):** como criterio de verificación y validación frente a los requisitos y criterios de aceptación.
- **Coordinación y Dirección académica:** como acuerdo formal sobre el alcance, reglas de negocio y capacidades del Producto Mínimo Viable (MVP).

### 1.2 Alcance
El sistema a desarrollar es una **Plataforma Web centralizada de Gestión Académica** orientada a instituciones de formación educativa, construida sobre **PHP 8.2+ (Laravel MVC)** y **MySQL**, con interfaz web responsiva (**Blade, HTML5, CSS3, JavaScript y Bootstrap 5**), visualización estadística (**Chart.js**) e integración con una **API de Inteligencia Artificial**.

El MVP cubre **8 módulos funcionales** (`Usuarios`, `Aprendices`, `Instructores`, `Programas`, `Cursos`, `Matrículas`, `Evaluaciones` y `Reportes`) y **5 roles de usuario** (`Administrador`, `Coordinador académico`, `Instructor`, `Aprendiz` y `Director académico`), permitiendo:
- Centralizar matrículas, fichas/cursos, programas, evaluaciones y calificaciones en escala de `0.0` a `5.0` (nota mínima aprobatoria `3.0`).
- Calcular automáticamente promedios ponderados (`weight_percentage` con suma `<= 100%`) y detectar de forma temprana a los aprendices **"En riesgo académico"** (promedio `< 3.0`).
- Generar dashboards estadísticos por rol e informes académicos asistidos por Inteligencia Artificial (generación restringida exclusivamente al rol `Administrador`), con persistencia histórica y soporte de impresión/exportación a PDF.

**Fuera del alcance del MVP:** gestión financiera/pagos, aula virtual síncrona (videoconferencias), mensajería en tiempo real tipo chat y aplicaciones móviles nativas.

### 1.3 Definiciones, acrónimos y abreviaturas

| Término / Acrónimo | Definición |
| :--- | :--- |
| **SRS** | *Software Requirements Specification* (Especificación de Requisitos de Software). |
| **MVP** | *Minimum Viable Product* (Producto Mínimo Viable). |
| **RF / RNF** | Requisito Funcional / Requisito No Funcional. |
| **HU / EP** | Historia de Usuario / Épica del Product Backlog. |
| **MER** | Modelo Entidad-Relación. |
| **RBAC** | *Role-Based Access Control* (Control de Acceso Basado en Roles). |
| **Aprendiz** | Estudiante matriculado en uno o más cursos/fichas de formación. |
| **Ficha / Curso** | Grupo académico perteneciente a un programa de formación, con código único, fechas, cupo máximo e instructor asignado. |
| **Riesgo académico** | Estado automático asignado a una matrícula cuyo promedio ponderado acumulado (`final_average`) es inferior a `3.00` en escala `0.00`–`5.00`. |
| **API de IA** | Servicio externo de Inteligencia Artificial consumido vía HTTP para analizar métricas académicas y generar resúmenes, nivel de riesgo (`bajo`, `medio`, `alto`) y recomendaciones pedagógicas. |

### 1.4 Referencias
1. **IEEE Std 830-1998:** *IEEE Recommended Practice for Software Requirements Specifications*.
2. `README.md`: Visión general, stack tecnológico, flujo de ramas Git y progreso del Sprint 1.
3. `docs/01-documento-requisitos.md`: Identificación del problema, 52 RF, 30 RNF y MER de 9 entidades (v1.0).
4. `docs/02-backlog-historias-usuario.md`: Product Backlog con 8 épicas y 32 historias de usuario (`HU-01` a `HU-32`).
5. `docs/prototipo/index.html`: Prototipo interactivo navegable del MVP (HTML5 + Bootstrap 5 + Chart.js).
6. `docs/prototipo/mockup/`: Mockups de las 10 pantallas y sistema de diseño exportados desde Google Stitch (`https://stitch.google.com/projects/8739247038221027753`).
7. **Prototipo web publicado (Google AI Studio / Cloud Run):** https://acadia-897833806992.us-west1.run.app

### 1.5 Visión general del documento
El resto de este SRS se organiza conforme a la Sección 5 del estándar **IEEE Std 830-1998**:
- La **Sección 2 (Descripción General)** contextualiza el producto, resume sus funciones, describe los 5 perfiles de usuario y establece restricciones y dependencias.
- La **Sección 3 (Requisitos Específicos)** detalla las interfaces externas, los 52 requisitos funcionales organizados por módulo, los requisitos de rendimiento, restricciones de diseño, atributos de calidad y el modelo lógico de base de datos.
- La **Sección 4 (Apéndices)** incluye la matriz de permisos por rol y la trazabilidad completa entre módulos, épicas, historias de usuario, requisitos funcionales y entidades del MER.

---

## 2. Descripción General

### 2.1 Perspectiva del producto
Actualmente, muchas instituciones educativas gestionan matrículas, notas e informes académicos mediante hojas de cálculo dispersas o documentos desconectados, lo que genera duplicidad de datos, demoras en la consolidación de reportes, detección tardía del bajo rendimiento estudiantil y ausencia de indicadores en tiempo real.

La **Plataforma de Gestión Académica con IA** es un sistema web independiente (monolito modular bajo patrón **MVC** en **Laravel**) que centraliza toda la operación académica en una única base de datos relacional (**MySQL**) y se comunica con una **API externa de Inteligencia Artificial** únicamente bajo demanda del rol `Administrador`.

```text
[ Navegador Web (Bootstrap 5 + Blade + Chart.js) ]
                        │ HTTPS
                        ▼
[ Backend PHP 8.2+ / Laravel MVC + Middleware RBAC ]
         │                              │
         ▼ Eloquent ORM                 ▼ HTTP Client (Timeout <= 30s)
[ Base de Datos MySQL ]        [ API Externa de IA ]
   (9 Entidades MER)           (Diagnóstico y Recomendaciones)
```

### 2.2 Funciones del producto
El sistema agrupa sus capacidades en 8 módulos principales:
1. **Usuarios:** Autenticación por correo/contraseña, control de acceso basado en 5 roles, gestión de cuentas (activar/inactivar) y perfil propio.
2. **Aprendices:** Registro único por documento y correo, ficha personal, gestión de documentos adjuntos, estado académico (`activo`, `inactivo`, `retirado`, `egresado`) e historial.
3. **Instructores:** Registro con profesión y especialidades, estado (`activo`/`inactivo`), asignación a cursos y consulta de carga académica.
4. **Programas:** Administración de programas de formación con código único, nivel (`técnico`, `tecnólogo`, `curso corto`, `diplomado`), duración e inactivación lógica.
5. **Cursos:** Creación y gestión de fichas/grupos vinculados a programas activos, definición de competencias, fechas, cupo máximo y estado (`activo`, `finalizado`, `inactivo`).
6. **Matrículas:** Inscripción de aprendices activos en cursos activos validando unicidad y cupo máximo, gestión de estados (`activa`, `retirada`, `aprobada`, `reprobada`) y promedio acumulado.
7. **Evaluaciones:** Definición de actividades evaluativas (ponderación acumulada `<= 100%`), registro de notas (`0.0`–`5.0`) con observaciones, recálculo automático de promedio ponderado y marcación de riesgo académico (`< 3.0`).
8. **Reportes e IA:** Dashboards diferenciados por rol con Chart.js, indicadores institucionales, generación de informes con IA (exclusivo del `Administrador`), historial persistido en `ai_reports` y vista imprimible/PDF.

### 2.3 Características de los usuarios

| Rol (`role`) | Perfil y nivel técnico | Responsabilidades principales en el sistema |
| :--- | :--- | :--- |
| **`administrador`** | Personal administrativo / TI con dominio alto de la plataforma. | Gestiona usuarios, roles, permisos y configuración general. Tiene acceso transversal a todos los módulos y es el **único rol autorizado para generar nuevos informes con IA**. |
| **`coordinador_academico`** | Personal de gestión académica con dominio medio-alto. | Administra programas, cursos/fichas, instructores, aprendices y matrículas; supervisa el rendimiento y consulta reportes e historial de informes IA. |
| **`instructor`** | Docente o formador con dominio básico-medio de herramientas web. | Consulta sus cursos asignados, crea actividades evaluativas, registra calificaciones (`0.0`–`5.0`) con observaciones y realiza seguimiento a aprendices en riesgo. |
| **`aprendiz`** | Estudiante con dominio básico de navegación web. | Consulta sus cursos matriculados, evaluaciones, calificaciones obtenidas, observaciones del instructor y progreso académico acumulado. |
| **`director_academico`** | Directivo institucional enfocado en análisis y toma de decisiones. | Consulta estadísticas globales, tasas de aprobación/reprobación, listados de riesgo académico, reportes institucionales e historial de informes IA. |

### 2.4 Restricciones
- **Tecnológicas:** Backend obligatorio en **PHP 8.2+ con Laravel (MVC)**; base de datos **MySQL** (`utf8mb4_unicode_ci`); vistas en **Blade + HTML5 + CSS3 + JavaScript + Bootstrap 5**; gráficos con **Chart.js**.
- **Estándares de codificación y control de versiones:** Cumplimiento de **PSR-12** y flujo de ramas Git (`main`, `qa`, `develop` y ramas por funcionalidad).
- **Seguridad y configuración:** Credenciales y llaves de API gestionadas exclusivamente en `.env` (nunca en el repositorio).
- **Reglas académicas fijas:** Escala de calificación `0.00` a `5.00`, nota mínima aprobatoria `3.00`, suma de ponderaciones por curso `<= 100%` y restricción estricta de generación de informes IA al rol `administrador`.
- **Integridad histórica:** Se prohíbe el borrado físico en entidades con historial académico; debe priorizarse el cambio de estado o borrado lógico.

### 2.5 Suposiciones y dependencias
- Se asume que la institución cuenta con conectividad a Internet para consumir los CDN/recursos configurados y la **API externa de Inteligencia Artificial**.
- El correcto funcionamiento del módulo de análisis con IA depende de la disponibilidad, latencia y cuota vigente del proveedor de la API externa (mitigado mediante timeout de 30s y manejo de errores).
- Se asume que los usuarios finales acceden desde navegadores modernos actualizados (Google Chrome, Microsoft Edge o Mozilla Firefox).

### 2.6 Distribución de requisitos
Todos los requisitos descritos en la Sección 3 pertenecen al alcance del **MVP (Sprint 1–desarrollo)**. No existen requisitos diferidos a fases posteriores dentro de esta versión del documento; cualquier expansión futura (como pagos, chat o app móvil) requerirá una nueva versión del SRS.

---

## 3. Requisitos Específicos

### 3.1 Requisitos de interfaces externas

#### 3.1.1 Interfaces de usuario (UI)
- La interfaz web debe ser **100% responsiva** (escritorio, tablet y móvil) usando **Bootstrap 5** y **Blade**, manteniendo la estructura visual validada en `docs/prototipo/index.html`, los mockups en `docs/prototipo/mockup/` y el prototipo publicado en https://acadia-897833806992.us-west1.run.app:
  - Pantalla de inicio de sesión centrada con validación de correo y contraseña.
  - Barra lateral de navegación (`sidebar`) adaptada dinámicamente al rol autenticado, garantizando acceso a cualquier módulo principal en un máximo de **3 clics**.
  - Retroalimentación visual inmediata ante operaciones CRUD (alertas de éxito, advertencia y error) y modales de confirmación para acciones críticas o destructivas (inactivar usuario, eliminar evaluación, cambiar estado de matrícula).
  - Tablas paginadas con búsqueda y filtros combinables en listados extensos.
  - Estilos `@media print` en reportes e informes de IA para ocultamiento de menús (`no-print`) y exportación limpia a PDF desde el navegador.

#### 3.1.2 Interfaces de hardware
No requiere hardware especializado. Opera en servidores web estándar compatibles con PHP 8.2+ y MySQL, y en dispositivos cliente (PC, portátil, tablet o teléfono inteligente) con navegador web moderno.

#### 3.1.3 Interfaces de software
- **Motor de base de datos:** MySQL mediante **Eloquent ORM** y migraciones/seeders versionados de Laravel.
- **Visualización de datos:** **Chart.js** alimentado con agregados optimizados (gráficos de barras de promedios por curso, gráfico de dona de distribución óptimo/seguimiento/en riesgo y evolución de notas).
- **Servicio externo de IA:** API REST externa consumida mediante una clase de servicio desacoplada (`Services`), enviando métricas académicas reales (notas, porcentajes, promedio) y recibiendo diagnóstico estructurado (`risk_level`, `summary`, `recommendations`).

#### 3.1.4 Interfaces de comunicaciones
- Comunicación cliente-servidor mediante **HTTP/HTTPS** con protección CSRF en todos los formularios web y cookies de sesión seguras.
- Comunicación servidor-API de IA mediante **HTTPS (JSON)** con tiempo límite (*timeout*) máximo de **30 segundos**.

---

### 3.2 Requisitos funcionales

#### 3.2.1 Módulo 1: Usuarios
- **RF-01:** El sistema debe permitir el inicio y cierre de sesión mediante correo electrónico y contraseña.
- **RF-02:** El sistema debe aplicar control de acceso basado en los 5 roles del MVP (`administrador`, `coordinador_academico`, `instructor`, `aprendiz`, `director_academico`).
- **RF-03:** El **Administrador** debe poder registrar nuevos usuarios asignándoles un rol específico y estado inicial.
- **RF-04:** El **Administrador** debe poder consultar, filtrar por rol/estado y buscar usuarios por nombre, correo o documento.
- **RF-05:** El **Administrador** debe poder editar la información, cambiar el rol y activar/inactivar cuentas de usuario.
- **RF-06:** El sistema debe impedir que un usuario inactivo inicie sesión, mostrando un mensaje informativo sin revelar detalles internos.
- **RF-07:** Todo usuario autenticado debe poder consultar su perfil, actualizar sus datos de contacto y cambiar su contraseña validando la actual (sin poder modificar su propio rol).

#### 3.2.2 Módulo 2: Aprendices
- **RF-08:** El **Administrador** y el **Coordinador académico** deben poder registrar aprendices con su información personal (nombres, apellidos, tipo y número de documento, correo, teléfono y dirección).
- **RF-09:** El sistema debe validar que el número de documento y el correo electrónico del aprendiz sean únicos.
- **RF-10:** El **Administrador** y el **Coordinador académico** deben poder consultar, buscar y editar la ficha de información personal de cada aprendiz.
- **RF-11:** El sistema debe permitir gestionar documentos adjuntos o referencias documentales asociadas al perfil del aprendiz (validando formato y tamaño máximo).
- **RF-12:** El **Administrador** y el **Coordinador académico** deben poder actualizar el estado académico del aprendiz (`activo`, `inactivo`, `retirado`, `egresado`).
- **RF-13:** El sistema debe permitir consultar la hoja de vida académica del aprendiz con sus cursos matriculados e historial de estados.

#### 3.2.3 Módulo 3: Instructores
- **RF-14:** El **Administrador** y el **Coordinador académico** deben poder registrar instructores con sus datos personales, profesión y especialidad académica, vinculados a su cuenta de usuario con rol `instructor`.
- **RF-15:** El **Administrador** y el **Coordinador académico** deben poder editar la información, especialidades y estado (`activo`, `inactivo`) de los instructores.
- **RF-16:** El sistema debe permitir filtrar y buscar instructores por nombre, documento, especialidad o estado.
- **RF-17:** El **Administrador** y el **Coordinador académico** deben poder asignar o reasignar un instructor responsable a cada curso o ficha, conservando las evaluaciones existentes.
- **RF-18:** El sistema debe mostrar al **Instructor** y a los roles directivos la carga académica (listado de cursos/fichas asignados, estado, fechas y total de matriculados).
- **RF-19:** El sistema debe impedir asignar un curso a un usuario que no tenga el rol `instructor` en estado activo.

#### 3.2.4 Módulo 4: Programas
- **RF-20:** El **Administrador** y el **Coordinador académico** deben poder crear programas de formación con código único, nombre, nivel (`tecnico`, `tecnologo`, `curso_corto`, `diplomado`), duración en meses y descripción.
- **RF-21:** El **Administrador** y el **Coordinador académico** deben poder consultar, buscar (por código o nombre) y editar la información de los programas de formación.
- **RF-22:** El **Administrador** y el **Coordinador académico** deben poder activar o inactivar programas de formación sin eliminar su historial (un programa inactivo no permite abrir nuevos cursos).
- **RF-23:** El sistema debe mostrar en el detalle de cada programa el listado de cursos o fichas asociados y la cantidad total de aprendices vinculados.
- **RF-24:** El sistema debe validar que el código del programa de formación sea único antes de guardarlo.

#### 3.2.5 Módulo 5: Cursos
- **RF-25:** El **Administrador** y el **Coordinador académico** deben poder crear cursos (fichas o grupos) asociados obligatoriamente a un programa de formación activo.
- **RF-26:** El sistema debe registrar para cada curso su código único/ficha, nombre, competencias asociadas, fecha de inicio, fecha de finalización, cupo máximo y estado (`activo`, `finalizado`, `inactivo`).
- **RF-27:** El sistema debe validar que la fecha de finalización de un curso sea posterior a su fecha de inicio.
- **RF-28:** El **Administrador** y el **Coordinador académico** deben poder editar los datos del curso, cambiar su instructor asignado o actualizar su estado (impidiendo nuevas matrículas si está `finalizado` o `inactivo`).
- **RF-29:** El **Instructor** debe poder consultar únicamente el detalle y las competencias de los cursos que tiene asignados.
- **RF-30:** El **Coordinador académico** y el **Director académico** deben poder filtrar cursos de forma combinable y paginada por programa, instructor y estado.

#### 3.2.6 Módulo 6: Matrículas
- **RF-31:** El **Administrador** y el **Coordinador académico** deben poder matricular aprendices activos en cursos con estado `activo`.
- **RF-32:** El sistema debe impedir matricular al mismo aprendiz más de una vez en un mismo curso.
- **RF-33:** El sistema debe validar el cupo máximo disponible (`max_capacity`) del curso antes de confirmar una nueva matrícula.
- **RF-34:** El sistema debe registrar automáticamente la fecha de matrícula, estado inicial (`activa`) y promedio inicial (`0.00`).
- **RF-35:** El **Administrador** y el **Coordinador académico** deben poder cambiar el estado de una matrícula (`activa`, `retirada`, `aprobada`, `reprobada`) dejando constancia de la actualización.
- **RF-36:** El sistema debe permitir consultar la lista de aprendices matriculados por curso (con documento, nombre, estado y promedio) y el historial completo de matrículas de un aprendiz.

#### 3.2.7 Módulo 7: Evaluaciones
- **RF-37:** El **Instructor** (en sus cursos asignados) y el **Administrador** deben poder crear actividades evaluativas indicando título, descripción, fecha de evaluación y porcentaje de ponderación.
- **RF-38:** El sistema debe validar que la suma de porcentajes (`weight_percentage`) de todas las evaluaciones de un curso no supere el **100%**.
- **RF-39:** El sistema debe mostrar en pantalla el porcentaje ya asignado y el porcentaje disponible del curso al crear o editar evaluaciones.
- **RF-40:** El **Instructor** y el **Administrador** deben poder editar o eliminar una evaluación mientras no tenga calificaciones asociadas o confirmando su recálculo.
- **RF-41:** El **Instructor** debe poder registrar y actualizar las calificaciones de los aprendices matriculados en una evaluación dentro de la escala de **`0.0` a `5.0`**.
- **RF-42:** El sistema debe validar que ninguna calificación ingresada sea menor a `0.0` ni mayor a `5.0`.
- **RF-43:** El **Instructor** debe poder registrar observaciones cualitativas por cada calificación ingresada.
- **RF-44:** El sistema debe calcular y actualizar automáticamente el promedio ponderado acumulado (`final_average`) de cada aprendiz en el curso al guardar o modificar una nota.
- **RF-45:** El sistema debe identificar y marcar automáticamente (`is_at_risk = true`) como **"En riesgo académico"** a los aprendices cuyo promedio acumulado sea inferior a la nota mínima aprobatoria (**`3.0`**).
- **RF-46:** El **Aprendiz** debe poder consultar sus cursos matriculados, el detalle de sus evaluaciones, calificaciones obtenidas, observaciones del instructor y su progreso acumulado.

#### 3.2.8 Módulo 8: Reportes e Inteligencia Artificial
- **RF-47:** El sistema debe mostrar un **Dashboard principal** adaptado a cada uno de los 5 roles con indicadores clave (KPIs) relevantes al alcance del rol autenticado.
- **RF-48:** El sistema debe renderizar gráficos estadísticos interactivos con **Chart.js** (promedio por curso, distribución de rendimiento óptimo/seguimiento/en riesgo y evolución de calificaciones).
- **RF-49:** El **Director académico**, **Coordinador académico** y **Administrador** deben poder consultar estadísticas institucionales (tasas de aprobación/reprobación, deserción y listados de aprendices en riesgo académico) filtrables por programa, curso y rango de fechas.
- **RF-50:** El sistema debe integrar una **API de Inteligencia Artificial** para generar informes académicos y análisis de desempeño (individual por aprendiz o grupal por curso), determinando nivel de riesgo (`bajo`, `medio`, `alto`), resumen ejecutivo y recomendaciones pedagógicas.
- **RF-51:** La acción de generar nuevos informes y análisis mediante Inteligencia Artificial estará restringida **exclusivamente al rol Administrador** (retornando HTTP 403 ante intentos de otros roles).
- **RF-52:** El sistema debe almacenar el historial de informes generados por la IA en la base de datos (`ai_reports`) para su consulta por los roles autorizados y ofrecer una vista lista para imprimir o exportar a PDF.

---

### 3.3 Requisitos de rendimiento
- **RNF-19 (Tiempo de respuesta):** Las vistas principales del sistema deben cargar en menos de **2 segundos** en entorno local bajo condiciones normales.
- **RNF-20 (Optimización de consultas):** Las consultas con relaciones en Eloquent deben utilizar carga ansiosa (*eager loading* con `with()`) para evitar el problema `N+1`.
- **RNF-21 (Carga de gráficos):** Los endpoints o datos consumidos por **Chart.js** deben entregar únicamente los agregados necesarios para optimizar memoria y velocidad de renderizado.
- **RNF-27 (Timeout de IA):** Las peticiones HTTP hacia la API externa de IA deben configurar un *timeout* máximo de **30 segundos** para no bloquear la aplicación.

---

### 3.4 Restricciones de diseño
- **RNF-08:** El backend debe desarrollarse en **PHP 8.2+** con el framework **Laravel** siguiendo el patrón arquitectónico **MVC**.
- **RNF-09:** La estructura de la base de datos debe gestionarse mediante **migraciones** y **seeders** versionados en Laravel.
- **RNF-10:** Las validaciones de entrada de formularios deben centralizarse en clases `FormRequest` de Laravel, complementadas con validación en frontend.
- **RNF-11:** La integración con la API de IA y el cálculo de promedios ponderados deben encapsularse en clases de servicio dedicadas (`Services`) desacopladas de los controladores.
- **RNF-12:** El código debe cumplir los estándares de estilo **PSR-12** y mantener nomenclatura descriptiva.
- **RNF-30:** Todo el desarrollo y la documentación deben versionarse en **Git y GitHub** usando las ramas `main`, `develop`, `qa` y ramas específicas por funcionalidad.

---

### 3.5 Atributos del sistema de software

#### 3.5.1 Seguridad
- **RNF-01:** Contraseñas almacenadas con hash seguro (`bcrypt` o `Argon2id`) usando los mecanismos nativos de Laravel.
- **RNF-02:** Protección contra ataques CSRF mediante tokens en todos los formularios web.
- **RNF-03:** Prevención de inyección SQL mediante uso exclusivo de Eloquent ORM o Query Builder con parámetros enlazados.
- **RNF-04:** Prevención de XSS mediante escape por defecto en plantillas Blade (`{{ }}`).
- **RNF-05:** Rutas privadas protegidas por middlewares de autenticación y verificación estricta de rol (respuesta **HTTP 403** ante accesos no autorizados).
- **RNF-06:** Gestión de credenciales sensibles exclusivamente mediante variables de entorno (`.env`).
- **RNF-07:** Expiración de sesiones por inactividad configurable y regeneración del identificador de sesión al autenticar.

#### 3.5.2 Usabilidad
- **RNF-13:** Interfaces 100% responsivas con Bootstrap 5 en escritorio, tablet y móvil.
- **RNF-14:** Navegación consistente con un máximo de **3 clics** hacia cualquier módulo principal.
- **RNF-15:** Retroalimentación visual clara (alertas de éxito, advertencia o error) en toda operación.
- **RNF-16:** Confirmación previa mediante modal/diálogo en acciones destructivas o cambios críticos.
- **RNF-17:** Paginación, búsqueda y filtros combinables en listados extensos.
- **RNF-18:** Estilos `@media print` en reportes e informes de IA para exportación limpia a PDF.

#### 3.5.3 Fiabilidad y disponibilidad (Resiliencia de IA)
- **RNF-28:** Ante un fallo de red, cuota o timeout de la API de IA, el sistema debe registrar el error en los logs de Laravel y mostrar un mensaje amigable al Administrador sin interrumpir la operación del resto de módulos.

#### 3.5.4 Mantenibilidad y escalabilidad
- **RNF-22:** La arquitectura desacoplada mediante `Services` debe permitir escalar hacia nuevos módulos académicos o nuevos proveedores de IA sin reescribir el núcleo del sistema.

#### 3.5.5 Portabilidad
- **RNF-29:** Compatibilidad garantizada con navegadores modernos actuales (Google Chrome, Microsoft Edge y Mozilla Firefox).

---

### 3.6 Otros requisitos (Base de datos lógica y reglas de negocio)

#### 3.6.1 Requisitos de base de datos e integridad
- **RNF-23:** Motor de base de datos relacional **MySQL** con codificación `utf8mb4_unicode_ci`.
- **RNF-24:** Integridad referencial garantizada mediante llaves foráneas (`FOREIGN KEY`) y restricciones únicas (`UNIQUE`) en campos clave (`users.document_number`, `users.email`, `training_programs.code`, `courses.code`, `(apprentice_id, course_id)` en `enrollments`, `(enrollment_id, evaluation_id)` en `grades`).
- **RNF-25:** Precisión decimal exacta `DECIMAL(4,2)` para calificaciones (`grades.score`), promedios (`enrollments.final_average`) y nota máxima (`evaluations.max_score`).
- **RNF-26:** Prioridad al borrado lógico o cambio de estado frente al borrado físico en entidades con historial académico.

#### 3.6.2 Modelo Entidad-Relación (9 Entidades)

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
```

| Entidad (Tabla) | Descripción y llaves principales |
| :--- | :--- |
| **`users`** | Centraliza los 5 roles del MVP (`role`), documento único (`document_number`), correo único (`email`) y estado (`activo`, `inactivo`, `retirado`, `egresado`). |
| **`apprentice_documents`** | Documentos adjuntos del aprendiz (`apprentice_id` FK, `document_name`, `document_type`, `file_path`, `uploaded_at`). |
| **`instructor_profiles`** | Perfil docente (`user_id` FK, `profession`, `specialty`, `is_active`). |
| **`training_programs`** | Programas de formación (`code` UK, `name`, `level`, `duration_months`, `is_active`). |
| **`courses`** | Cursos/fichas (`training_program_id` FK, `instructor_id` FK, `code` UK, `competencies`, `max_capacity`, `start_date`, `end_date`, `status`). |
| **`enrollments`** | Matrículas (`apprentice_id` FK, `course_id` FK, UK compuesta, `enrollment_date`, `status`, `final_average`, `is_at_risk`). |
| **`evaluations`** | Actividades evaluativas (`course_id` FK, `title`, `weight_percentage` suma `<= 100`, `max_score = 5.00`, `evaluation_date`). |
| **`grades`** | Calificaciones (`enrollment_id` FK, `evaluation_id` FK, UK compuesta, `score` `0.00–5.00`, `observations`, `graded_at`). |
| **`ai_reports`** | Historial de informes IA (`requested_by` FK, `target_type`, `target_id`, `risk_level`, `summary`, `recommendations`, `metrics_snapshot`, `generated_at`). |

#### 3.6.3 Reglas de cálculo académico
1. **Promedio ponderado (`final_average`):**  
   $$\text{final\_average} = \sum_{i=1}^{n} \left( \text{score}_i \times \frac{\text{weight\_percentage}_i}{100} \right)$$
2. **Detección de riesgo académico (`is_at_risk`):**  
   $$\text{is\_at\_risk} = (\text{final\_average} < 3.00)$$

---

## 4. Apéndices

### Apéndice A: Matriz de permisos por rol (RBAC)

| Módulo / Capacidad | Administrador | Coordinador académico | Instructor | Aprendiz | Director académico |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **1. Usuarios (CRUD y roles)** | Completo | — | Perfil propio | Perfil propio | Perfil propio |
| **2. Aprendices (CRUD, docs, historial)** | Completo | Completo | — | — | — |
| **3. Instructores y asignaciones** | Completo | Completo | Ver carga propia | — | Ver carga docente |
| **4. Programas de formación** | Completo | Completo | — | — | Consulta detalle |
| **5. Cursos / Fichas** | Completo | Completo | Ver asignados | Ver matriculados | Filtrar y consultar |
| **6. Matrículas** | Completo | Completo | Ver por curso | Ver propias | Consultar |
| **7. Evaluaciones y calificaciones** | Completo | Supervisión | Crear/Calificar (asignados) | Consultar propias | Consultar indicadores |
| **8a. Dashboard y reportes Chart.js** | Completo | Institucional | Cursos propios | Progreso propio | Institucional |
| **8b. Generar nuevos informes con IA** | **Exclusivo** | — | — | — | — |
| **8c. Consultar historial / PDF informes IA** | Completo | Consulta/PDF | — | — | Consulta/PDF |

---

### Apéndice B: Matriz de trazabilidad (Módulo ↔ Épica ↔ HU ↔ RF ↔ Entidad)

| Módulo | Épica | Historias de Usuario | Requisitos Funcionales | Entidades MER principales |
| :--- | :--- | :--- | :--- | :--- |
| **1. Usuarios** | EP-01 | HU-01 a HU-04 | RF-01 a RF-07 | `users` |
| **2. Aprendices** | EP-02 | HU-05 a HU-08 | RF-08 a RF-13 | `users`, `apprentice_documents`, `enrollments` |
| **3. Instructores** | EP-03 | HU-09 a HU-12 | RF-14 a RF-19 | `users`, `instructor_profiles`, `courses` |
| **4. Programas** | EP-04 | HU-13 a HU-16 | RF-20 a RF-24 | `training_programs`, `courses` |
| **5. Cursos** | EP-05 | HU-17 a HU-20 | RF-25 a RF-30 | `courses`, `training_programs`, `users` |
| **6. Matrículas** | EP-06 | HU-21 a HU-24 | RF-31 a RF-36 | `enrollments`, `courses`, `users` |
| **7. Evaluaciones** | EP-07 | HU-25 a HU-28 | RF-37 a RF-46 | `evaluations`, `grades`, `enrollments` |
| **8. Reportes e IA** | EP-08 | HU-29 a HU-32 | RF-47 a RF-52 | `ai_reports`, `enrollments`, `grades`, `courses` |
