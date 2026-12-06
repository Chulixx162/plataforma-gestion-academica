# Product Backlog e Historias de Usuario — Plataforma de Gestión Académica

**Proyecto:** Plataforma de Gestión Académica con IA  
**Sprint actual:** Sprint 1 — Análisis y diseño  
**Escala de calificaciones:** `0.0` a `5.0` (mínima aprobatoria: `3.0`)  

---

## 1. Resumen del Backlog por Épicas (8 Módulos)

| ID Épica | Módulo / Nombre de la Épica | Historias asociadas | Prioridad |
| :--- | :--- | :--- | :--- |
| **EP-01** | Módulo 1: Usuarios | HU-01 a HU-04 | Alta |
| **EP-02** | Módulo 2: Aprendices | HU-05 a HU-08 | Alta |
| **EP-03** | Módulo 3: Instructores | HU-09 a HU-12 | Alta |
| **EP-04** | Módulo 4: Programas | HU-13 a HU-16 | Alta |
| **EP-05** | Módulo 5: Cursos | HU-17 a HU-20 | Alta |
| **EP-06** | Módulo 6: Matrículas | HU-21 a HU-24 | Alta |
| **EP-07** | Módulo 7: Evaluaciones | HU-25 a HU-28 | Alta |
| **EP-08** | Módulo 8: Reportes e IA | HU-29 a HU-32 | Media |

---

## 2. Detalle de Historias de Usuario (32 HU)

### EP-01: Módulo 1 — Usuarios

#### **HU-01: Inicio y cierre de sesión con control por roles**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **usuario de la plataforma**, quiero **iniciar y cerrar sesión con mi correo electrónico y contraseña**, para **acceder únicamente a los módulos autorizados para mi rol**.
- **Criterios de aceptación:**
  1. Valida formato de correo y contraseña obligatoria.
  2. Si el usuario está inactivo o las credenciales son incorrectas, muestra un mensaje claro sin revelar detalles internos.
  3. Redirige al panel correspondiente a su rol (`Administrador`, `Coordinador académico`, `Instructor`, `Aprendiz`, `Director académico`).

#### **HU-02: Registro y asignación de roles a usuarios**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Administrador**, quiero **registrar nuevos usuarios y asignarles su rol y permisos**, para **habilitar el acceso seguro de cada miembro de la institución**.
- **Criterios de aceptación:**
  1. Permite seleccionar uno de los 5 roles del MVP.
  2. Valida correo único en el sistema y cifra la contraseña automáticamente.

#### **HU-03: Búsqueda, edición y activación/inactivación de usuarios**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador**, quiero **buscar, filtrar, editar y activar o inactivar cuentas de usuario**, para **mantener actualizado el control de acceso sin perder historial**.
- **Criterios de aceptación:**
  1. Permite filtrar por rol y estado (`activo`/`inactivo`).
  2. Un usuario inactivo no puede iniciar sesión en la plataforma.

#### **HU-04: Gestión de perfil propio y cambio de contraseña**
- **Prioridad:** Baja | **Estimación:** 2 pts
- **Historia:** Como **usuario autenticado**, quiero **consultar mi perfil, actualizar mis datos de contacto y cambiar mi contraseña**, para **mantener mi cuenta segura y actualizada**.
- **Criterios de aceptación:**
  1. El usuario no puede modificar su propio rol.
  2. El cambio de contraseña exige validar la contraseña actual.

---

### EP-02: Módulo 2 — Aprendices

#### **HU-05: Registro de aprendices con información personal**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **registrar aprendices con sus datos personales y documento de identidad**, para **centralizar la información estudiantil de la institución**.
- **Criterios de aceptación:**
  1. Valida que el número de documento y correo sean únicos.
  2. Registra nombres, apellidos, tipo y número de documento, correo, teléfono y estado inicial `activo`.

#### **HU-06: Consulta, búsqueda y edición de aprendices**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **buscar aprendices por nombre o documento y editar sus datos personales**, para **corregir o actualizar su información oportunamente**.
- **Criterios de aceptación:**
  1. Listado paginado con búsqueda instantánea por nombre, apellido o número de documento.
  2. Al guardar cambios se valida integridad de campos obligatorios y unicidad.

#### **HU-07: Gestión de documentos asociados al aprendiz**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **adjuntar y consultar documentos de soporte en la ficha del aprendiz**, para **llevar el control documental académico en un solo lugar**.
- **Criterios de aceptación:**
  1. Permite registrar o adjuntar documentos (ej. documento de identidad, certificado) con tipo y fecha de carga.
  2. Restringe formatos y tamaño máximo permitido en la carga.

#### **HU-08: Actualización de estado académico y consulta de historial del aprendiz**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **cambiar el estado del aprendiz y consultar su historial de cursos**, para **hacer seguimiento a su trayectoria institucional**.
- **Criterios de aceptación:**
  1. Soporta estados `activo`, `inactivo`, `retirado` y `egresado`.
  2. Muestra el listado de matrículas pasadas y actuales del aprendiz.

---

### EP-03: Módulo 3 — Instructores

#### **HU-09: Registro de instructores y especialidades**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **registrar instructores indicando su profesión y especialidades**, para **organizar el cuerpo docente según sus áreas de conocimiento**.
- **Criterios de aceptación:**
  1. Registra documento único, nombre completo, correo, teléfono, especialidad y estado.
  2. Vincula al instructor con su cuenta de usuario con rol `instructor`.

#### **HU-10: Edición y filtrado de instructores**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **editar los datos de los instructores y filtrarlos por especialidad o estado**, para **encontrar rápidamente docentes disponibles**.
- **Criterios de aceptación:**
  1. Permite filtrar instructores activos/inactivos y buscar por nombre o especialidad.

#### **HU-11: Asignación de instructores a cursos o fichas**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **asignar un instructor activo como responsable de un curso o ficha**, para **definir quién impartirá y evaluará la formación**.
- **Criterios de aceptación:**
  1. Solo permite seleccionar instructores en estado `activo`.
  2. Permite reasignar el instructor de un curso si es necesario, conservando las evaluaciones existentes.

#### **HU-12: Consulta de carga académica del instructor**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Instructor**, quiero **visualizar el listado de cursos y fichas que tengo asignados**, para **organizar mis evaluaciones y seguimiento de aprendices**.
- **Criterios de aceptación:**
  1. Muestra únicamente los cursos asignados al instructor autenticado con su estado, fechas y total de matriculados.

---

### EP-04: Módulo 4 — Programas

#### **HU-13: Creación de programas de formación**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **crear programas de formación con código, nombre, nivel y duración**, para **estructurar la oferta académica institucional**.
- **Criterios de aceptación:**
  1. Valida que el código del programa sea único.
  2. Registra nivel (`técnico`, `tecnólogo`, `curso corto`, `diplomado`), duración en meses y descripción.

#### **HU-14: Consulta y edición de programas de formación**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **consultar, buscar y editar la información de los programas de formación**, para **mantener actualizada la oferta educativa**.
- **Criterios de aceptación:**
  1. Permite buscar por código o nombre del programa.
  2. Muestra cuántos cursos tiene asociados cada programa.

#### **HU-15: Activación e inactivación de programas**
- **Prioridad:** Media | **Estimación:** 2 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **activar o inactivar programas de formación**, para **controlar en cuáles programas se pueden abrir nuevos cursos**.
- **Criterios de aceptación:**
  1. Un programa inactivo no aparece disponible al crear nuevos cursos, pero mantiene visibles sus cursos históricos.

#### **HU-16: Vista detallada del programa con cursos y aprendices**
- **Prioridad:** Baja | **Estimación:** 3 pts
- **Historia:** Como **Coordinador académico o Director académico**, quiero **ver el detalle de un programa con sus cursos asociados y total de aprendices**, para **evaluar la cobertura del programa**.
- **Criterios de aceptación:**
  1. Lista los cursos/fichas del programa con su estado, instructor y cantidad de aprendices matriculados.

---

### EP-05: Módulo 5 — Cursos

#### **HU-17: Creación de cursos, fichas y competencias**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **crear cursos o fichas dentro de un programa activo definiendo competencias, fechas y cupo**, para **habilitar nuevos grupos de formación**.
- **Criterios de aceptación:**
  1. Código/ficha único, programa activo obligatorio y fecha fin posterior a fecha inicio.
  2. Permite registrar las competencias o temáticas principales del curso.

#### **HU-18: Edición y cambio de estado de cursos**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **editar los datos de un curso y cambiar su estado (`activo`, `finalizado`, `inactivo`)**, para **controlar el ciclo de vida académico de cada grupo**.
- **Criterios de aceptación:**
  1. Un curso `finalizado` o `inactivo` no admite nuevas matrículas.

#### **HU-19: Filtrado avanzado de cursos**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Coordinador académico o Director académico**, quiero **filtrar cursos por programa, instructor y estado**, para **supervisar fácilmente los grupos activos e históricos**.
- **Criterios de aceptación:**
  1. Los filtros son combinables y paginados.

#### **HU-20: Consulta de detalle y competencias del curso asignado**
- **Prioridad:** Media | **Estimación:** 2 pts
- **Historia:** Como **Instructor**, quiero **consultar el detalle, fechas y competencias de mis cursos asignados**, para **planificar las actividades evaluativas acorde con el programa**.
- **Criterios de aceptación:**
  1. Muestra programa, competencias, fechas, cupo y listado de aprendices matriculados.

---

### EP-06: Módulo 6 — Matrículas

#### **HU-21: Matrícula de aprendices en cursos disponibles**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **matricular aprendices activos en cursos activos**, para **formalizar su inscripción y habilitar el registro de calificaciones**.
- **Criterios de aceptación:**
  1. Solo permite matricular aprendices en estado `activo` dentro de cursos `activos`.
  2. Impide duplicar la matrícula de un mismo aprendiz en un mismo curso.
  3. Inicia con estado `activa` y promedio `0.00`.

#### **HU-22: Validación de cupo máximo en matrículas**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **que el sistema valide el cupo disponible del curso al matricular**, para **evitar sobrepasar la capacidad asignada a la ficha**.
- **Criterios de aceptación:**
  1. Si el total de matrículas activas alcanza el cupo máximo, bloquea nuevas inscripciones y muestra alerta.

#### **HU-23: Consulta de aprendices matriculados por curso**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Instructor, Coordinador académico o Administrador**, quiero **consultar el listado de aprendices matriculados en cada curso**, para **conocer los participantes actuales y su promedio acumulado**.
- **Criterios de aceptación:**
  1. Muestra documento, nombre, estado de matrícula y promedio acumulado actual.

#### **HU-24: Gestión de estado de matrícula e historial**
- **Prioridad:** Media | **Estimación:** 3 pts
- **Historia:** Como **Administrador o Coordinador académico**, quiero **actualizar el estado de una matrícula (`activa`, `retirada`, `aprobada`, `reprobada`)**, para **reflejar la situación real del aprendiz al cierre o retiro del curso**.
- **Criterios de aceptación:**
  1. Registra el cambio de estado y lo refleja inmediatamente en el historial del aprendiz.

---

### EP-07: Módulo 7 — Evaluaciones

#### **HU-25: Creación de actividades evaluativas con ponderación**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Instructor**, quiero **crear actividades evaluativas en mis cursos asignados definiendo título, fecha y porcentaje**, para **establecer los criterios de evaluación del grupo**.
- **Criterios de aceptación:**
  1. Valida que la suma de porcentajes del curso no supere el **100%**.
  2. Muestra el porcentaje acumulado y el porcentaje disponible en el curso.

#### **HU-26: Registro y actualización de calificaciones (escala 0.0 a 5.0)**
- **Prioridad:** Alta | **Estimación:** 8 pts
- **Historia:** Como **Instructor**, quiero **ingresar y editar las calificaciones de mis aprendices entre `0.0` y `5.0` con observaciones**, para **llevar el control académico de cada evaluación**.
- **Criterios de aceptación:**
  1. Rechaza valores menores a `0.0` o mayores a `5.0`.
  2. Permite agregar observaciones cualitativas por cada aprendiz.
  3. Recalcula automáticamente el promedio ponderado (`final_average`) en la matrícula.

#### **HU-27: Detección automática de aprendices en riesgo académico**
- **Prioridad:** Alta | **Estimación:** 5 pts
- **Historia:** Como **Instructor, Coordinador académico o Director académico**, quiero **que el sistema identifique automáticamente a los aprendices con promedio inferior a `3.0`**, para **detectar tempranamente situaciones de bajo rendimiento**.
- **Criterios de aceptación:**
  1. Resalta visualmente con etiqueta `"En riesgo académico"` a quienes tengan promedio `< 3.0`.
  2. Permite filtrar rápidamente por aprendices en riesgo dentro del curso o institución.

#### **HU-28: Consulta de evaluaciones, notas y progreso del aprendiz**
- **Prioridad:** Alta | **Estimación:** 3 pts
- **Historia:** Como **Aprendiz**, quiero **consultar mis cursos, evaluaciones, calificaciones, observaciones y promedio acumulado**, para **hacer seguimiento a mi propio progreso académico**.
- **Criterios de aceptación:**
  1. Muestra cada evaluación con su porcentaje, nota obtenida (`0.0`–`5.0`), observación del instructor y estado frente a la nota mínima (`3.0`).

---

### EP-08: Módulo 8 — Reportes e Inteligencia Artificial

#### **HU-29: Dashboard estadístico por rol con Chart.js**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **usuario de la plataforma**, quiero **visualizar un dashboard inicial adaptado a mi rol con indicadores y gráficos de Chart.js**, para **comprender rápidamente el estado académico que me corresponde**.
- **Criterios de aceptación:**
  1. Incluye gráfico de barras (promedios por curso), gráfico de dona (óptimo / seguimiento / en riesgo) y KPIs principales.
  2. Los datos mostrados corresponden estrictamente al alcance del rol autenticado.

#### **HU-30: Reportes e indicadores institucionales para toma de decisiones**
- **Prioridad:** Media | **Estimación:** 5 pts
- **Historia:** Como **Director académico o Coordinador académico**, quiero **consultar estadísticas generales de aprobación, reprobación, deserción y promedios por programa/curso**, para **tomar decisiones académicas basadas en datos**.
- **Criterios de aceptación:**
  1. Permite filtrar indicadores por programa de formación, curso y rango de fechas.
  2. Muestra listado consolidado de aprendices en riesgo académico.

#### **HU-31: Generación de informes y análisis de rendimiento con IA (solo Administrador)**
- **Prioridad:** Media | **Estimación:** 8 pts
- **Historia:** Como **Administrador**, quiero **generar informes académicos con Inteligencia Artificial por aprendiz o por curso**, para **obtener diagnósticos automáticos de desempeño, nivel de riesgo y recomendaciones pedagógicas**.
- **Criterios de aceptación:**
  1. La funcionalidad de generar nuevos informes con IA es **exclusiva del rol Administrador** (bloqueada para los demás roles).
  2. Envía métricas reales (notas, porcentajes, promedio) a la API de IA y muestra nivel de riesgo (`bajo`, `medio`, `alto`), resumen y recomendaciones.
  3. Maneja errores o timeouts de la API sin interrumpir la aplicación.

#### **HU-32: Historial, consulta e impresión/PDF de informes IA**
- **Prioridad:** Baja | **Estimación:** 3 pts
- **Historia:** Como **Administrador, Director académico o Coordinador académico**, quiero **consultar el historial de informes generados por la IA e imprimirlos o guardarlos en PDF**, para **dar seguimiento a los planes de mejoramiento institucionales**.
- **Criterios de aceptación:**
  1. Todo informe generado queda persistido en `ai_reports` con fecha y usuario solicitante.
  2. Incluye vista optimizada para impresión/exportación a PDF.
