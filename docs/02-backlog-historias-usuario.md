# Product Backlog e Historias de Usuario — Plataforma de Gestión Académica

**Proyecto:** Plataforma de Gestión Académica con IA  
**Sprint actual:** Sprint 1 — Análisis y diseño  

---

## 1. Resumen del Backlog por Épicas

| ID Épica | Nombre de la Épica | Historias asociadas | Prioridad |
| :--- | :--- | :--- | :--- |
| **EP-01** | Autenticación, Seguridad y Usuarios | HU-01, HU-02, HU-03 | Alta |
| **EP-02** | Programas de Formación y Cursos | HU-04, HU-05 | Alta |
| **EP-03** | Gestión de Matrículas | HU-06, HU-07 | Alta |
| **EP-04** | Evaluaciones y Calificaciones | HU-08, HU-09, HU-10 | Alta |
| **EP-05** | Seguimiento Académico y Dashboards (Chart.js) | HU-11, HU-12 | Media |
| **EP-06** | Inteligencia Artificial y Generación de Informes | HU-13, HU-14, HU-15 | Media |

---

## 2. Detalle de Historias de Usuario

### EP-01: Autenticación, Seguridad y Usuarios

#### **HU-01: Inicio de sesión y control por roles**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **usuario de la plataforma** (administrador, instructor o aprendiz), quiero **iniciar sesión con mi correo y contraseña**, para **acceder de forma segura a las funciones correspondientes a mi rol**.
- **Criterios de aceptación:**
  1. El formulario valida formato de correo y contraseña obligatoria.
  2. Si las credenciales son inválidas o el usuario está inactivo, se muestra un mensaje de error sin revelar detalles sensibles.
  3. Al iniciar sesión correctamente, redirige al dashboard específico según el rol (`admin`, `instructor` o `apprentice`).
  4. Las rutas protegidas bloquean el acceso a usuarios no autenticados o sin el rol permitido (HTTP 403).

#### **HU-02: Administración de aprendices e instructores**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **administrador académico**, quiero **registrar, editar, buscar y activar/inactivar aprendices e instructores**, para **mantener actualizada la base de datos de personas de la institución**.
- **Criterios de aceptación:**
  1. Se permite filtrar usuarios por rol, estado y búsqueda por nombre o documento.
  2. El número de documento y el correo electrónico son únicos en el sistema.
  3. Se puede cambiar el estado activo/inactivo sin eliminar registros históricos académicos.

#### **HU-03: Gestión de perfil propio**
- **Prioridad:** Baja | **Estimación:** 2 pts
- **Historia:** Como **usuario autenticado**, quiero **actualizar mis datos de contacto y mi contraseña**, para **mantener mi información personal al día y segura**.
- **Criterios de aceptación:**
  1. El usuario puede editar su nombre y teléfono, pero no su rol.
  2. El cambio de contraseña exige validar la contraseña actual.

---

### EP-02: Programas de Formación y Cursos

#### **HU-04: Gestión de programas de formación**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **administrador académico**, quiero **crear, consultar y editar programas de formación**, para **estructurar la oferta académica de la institución**.
- **Criterios de aceptación:**
  1. Cada programa tiene código único, nombre, nivel, duración en meses, descripción y estado.
  2. El listado muestra cuántos cursos tiene asociados cada programa.

#### **HU-05: Gestión de cursos y asignación de instructores**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **administrador académico**, quiero **crear cursos dentro de un programa de formación y asignarles un instructor**, para **organizar los grupos de estudio y sus responsables**.
- **Criterios de aceptación:**
  1. Un curso pertenece obligatoriamente a un programa de formación activo.
  2. Se asigna un usuario con rol `instructor` como responsable.
  3. Se valida que la fecha de finalización sea posterior a la fecha de inicio.

---

### EP-03: Gestión de Matrículas

#### **HU-06: Matrícula de aprendices en cursos**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **administrador académico**, quiero **matricular aprendices en los cursos disponibles**, para **formalizar su participación y habilitar el registro de sus calificaciones**.
- **Criterios de aceptación:**
  1. Solo se pueden matricular usuarios con rol `apprentice` y estado activo.
  2. El sistema impide matricular dos veces al mismo aprendiz en el mismo curso.
  3. La matrícula inicia con estado `active` y promedio `0.00`.

#### **HU-07: Consulta de cursos matriculados**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **aprendiz o instructor**, quiero **consultar el listado de cursos y participantes matriculados**, para **conocer mi carga académica o el grupo de aprendices a cargo**.
- **Criterios de aceptación:**
  1. El instructor ve únicamente los cursos donde está asignado y sus aprendices matriculados.
  2. El aprendiz ve únicamente los cursos en los que está matriculado y su estado actual.

---

### EP-04: Evaluaciones y Calificaciones

#### **HU-08: Creación y ponderación de evaluaciones**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **instructor**, quiero **crear evaluaciones en mis cursos asignando fecha, nota máxima y porcentaje**, para **definir los criterios con los que serán evaluados los aprendices**.
- **Criterios de aceptación:**
  1. La suma de los porcentajes (`weight_percentage`) de las evaluaciones de un curso no puede superar el 100%.
  2. Se muestra al instructor el porcentaje acumulado asignado y el disponible.

#### **HU-09: Registro y edición de calificaciones**
- **Prioridad:** Alta | **Estimación:** 8 pts
- **Historia:** Como **instructor**, quiero **registrar y actualizar las calificaciones de cada aprendiz en una evaluación**, para **llevar el control del desempeño en tiempo real**.
- **Criterios de aceptación:**
  1. La nota ingresada debe estar entre `0` y la nota máxima (`max_score`) de la evaluación.
  2. Se permite agregar observaciones cualitativas por cada calificación.
  3. Al guardar una nota, se recalcula automáticamente el promedio ponderado (`final_average`) en la matrícula del aprendiz.

#### **HU-10: Consulta de calificaciones del aprendiz**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **aprendiz**, quiero **ver el detalle de mis notas por evaluación, porcentaje y observaciones**, para **conocer mi progreso académico en cada curso**.
- **Criterios de aceptación:**
  1. El aprendiz visualiza cada evaluación, su peso porcentual, la nota obtenida, el promedio acumulado y las observaciones del instructor.

---

### EP-05: Seguimiento Académico y Dashboards (Chart.js)

#### **HU-11: Dashboard estadístico con gráficos interactivos**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **administrador o instructor**, quiero **visualizar gráficos de promedios por curso, distribución de rendimiento y tendencias**, para **tomar decisiones académicas basadas en datos**.
- **Criterios de aceptación:**
  1. Los gráficos se renderizan con **Chart.js** consumiendo datos reales desde el backend.
  2. Incluye al menos: gráfico de barras (promedio por curso), gráfico de dona (distribución óptimo / regular / en riesgo) y gráfico de líneas (evolución de notas).

#### **HU-12: Detección y alerta de bajo rendimiento**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **instructor o administrador**, quiero **identificar automáticamente a los aprendices con promedio inferior al umbral institucional (`< 3.0`)**, para **intervenir oportunamente antes de que reprueben el curso**.
- **Criterios de aceptación:**
  1. El sistema resalta con etiqueta visual de alerta (`En riesgo`) a los aprendices por debajo del umbral.
  2. Existe un filtro rápido para listar únicamente aprendices en riesgo académico.

---

### EP-06: Inteligencia Artificial y Generación de Informes

#### **HU-13: Análisis de desempeño individual con IA**
- **Prioridad:** Media | **Estimación:** 8 pts
- **Historia:** Como **instructor o administrador**, quiero **generar un análisis automático con Inteligencia Artificial sobre el rendimiento de un aprendiz**, para **obtener un diagnóstico claro de sus fortalezas, debilidades y riesgo académico**.
- **Criterios de aceptación:**
  1. Al pulsar "Generar análisis con IA", el sistema envía de forma segura el resumen de notas y evaluaciones a la API de IA.
  2. La respuesta presenta nivel de riesgo (`low`, `medium`, `high`), resumen ejecutivo y recomendaciones accionables.
  3. Si la API falla o excede el tiempo de espera, se muestra una notificación amigable sin perder datos.

#### **HU-14: Generación de informe académico grupal por curso con IA**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **instructor o administrador**, quiero **generar un informe académico consolidado de todo un curso mediante IA**, para **agilizar la entrega de reportes institucionales y planes de mejora**.
- **Criterios de aceptación:**
  1. El informe resume el promedio general del grupo, evaluaciones con menor desempeño, aprendices en riesgo y sugerencias pedagógicas.

#### **HU-15: Historial y consulta de informes generados por IA**
- **Prioridad:** Baja | **Estimación:** 3 pts
- **Historia:** Como **usuario autorizado**, quiero **consultar el historial de informes generados por la IA y exportarlos/imprimirlos**, para **hacer seguimiento a la evolución de los planes de mejoramiento**.
- **Criterios de aceptación:**
  1. Cada informe generado queda guardado en la tabla `ai_reports` con fecha y autor de la solicitud.
  2. Se ofrece una vista limpia lista para imprimir o guardar como PDF desde el navegador.
