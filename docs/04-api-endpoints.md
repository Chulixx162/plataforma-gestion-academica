# Documentación de Endpoints — API REST

**Base URL:** `http://localhost:8000/api`  
**Autenticación:** `Bearer <token>` (Laravel Sanctum)  
**Especificación OpenAPI 3.0:** [`docs/api/openapi.yaml`](api/openapi.yaml)

---

## 1. Credenciales de Prueba (`DatabaseSeeder`)

Contraseña común para todos los usuarios sembrados: `Password123!`

| Rol | Correo |
| :--- | :--- |
| `administrador` | `admin@pinto.edu.co` |
| `coordinador_academico` | `coordinador@pinto.edu.co` |
| `instructor` | `instructor@pinto.edu.co` |
| `director_academico` | `director@pinto.edu.co` |
| `aprendiz` | `aprendiz@pinto.edu.co` |

---

## 2. Resumen de Endpoints (55 rutas)

### Sistema y Autenticación
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/health` | Público | Estado del servicio |
| `POST` | `/api/auth/login` | Público | Iniciar sesión y obtener token Bearer |
| `POST` | `/api/auth/logout` | Autenticado | Revocar token actual |
| `GET` | `/api/auth/me` | Autenticado | Ver perfil autenticado |
| `PUT` | `/api/auth/profile` | Autenticado | Actualizar nombre, teléfono o dirección |
| `PUT` | `/api/auth/password` | Autenticado | Cambiar contraseña (valida actual) |

### Módulo 1 — Usuarios
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/users` | `administrador` | Listar usuarios (`search`, `role`, `status`) |
| `POST` | `/api/users` | `administrador` | Crear usuario |
| `GET` | `/api/users/{user}` | `administrador` | Ver usuario |
| `PUT` | `/api/users/{user}` | `administrador` | Actualizar usuario |
| `PATCH` | `/api/users/{user}/status` | `administrador` | Cambiar estado (`activo`, `inactivo`, `retirado`, `egresado`) |
| `DELETE` | `/api/users/{user}` | `administrador` | Eliminar usuario sin registros asociados |

### Módulo 2 — Aprendices
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/apprentices` | `administrador`, `coordinador_academico` | Listar aprendices (`search`, `status`) |
| `POST` | `/api/apprentices` | `administrador`, `coordinador_academico` | Registrar aprendiz |
| `GET` | `/api/apprentices/{apprentice}` | `administrador`, `coordinador_academico` | Ver detalle, documentos e historial |
| `PUT` | `/api/apprentices/{apprentice}` | `administrador`, `coordinador_academico` | Actualizar datos personales |
| `PATCH` | `/api/apprentices/{apprentice}/status` | `administrador`, `coordinador_academico` | Cambiar estado académico |
| `GET` | `/api/apprentices/{apprentice}/documents` | `administrador`, `coordinador_academico` | Listar documentos |
| `POST` | `/api/apprentices/{apprentice}/documents` | `administrador`, `coordinador_academico` | Adjuntar/registrar documento |
| `DELETE` | `/api/apprentices/{apprentice}/documents/{document}` | `administrador`, `coordinador_academico` | Eliminar documento |

### Módulo 3 — Instructores
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/instructors` | `administrador`, `coordinador_academico` | Listar instructores (`search`, `status`, `is_active`) |
| `POST` | `/api/instructors` | `administrador`, `coordinador_academico` | Crear instructor y perfil docente |
| `GET` | `/api/instructors/{instructor}` | `administrador`, `coordinador_academico` | Ver detalle y cursos asignados |
| `PUT` | `/api/instructors/{instructor}` | `administrador`, `coordinador_academico` | Actualizar datos y especialidad |
| `PATCH` | `/api/instructors/{instructor}/status` | `administrador`, `coordinador_academico` | Activar o inactivar instructor |
| `GET` | `/api/instructor/courses` | `instructor` | Carga académica del instructor autenticado |

### Módulo 4 — Programas de Formación
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/training-programs` | `administrador`, `coordinador_academico`, `director_academico`, `instructor` | Listar programas (`search`, `level`, `is_active`) |
| `GET` | `/api/training-programs/{trainingProgram}` | `administrador`, `coordinador_academico`, `director_academico`, `instructor` | Detalle con cursos y conteo de aprendices |
| `POST` | `/api/training-programs` | `administrador`, `coordinador_academico` | Crear programa |
| `PUT` | `/api/training-programs/{trainingProgram}` | `administrador`, `coordinador_academico` | Actualizar programa |
| `PATCH` | `/api/training-programs/{trainingProgram}/status` | `administrador`, `coordinador_academico` | Activar o inactivar programa |
| `DELETE` | `/api/training-programs/{trainingProgram}` | `administrador`, `coordinador_academico` | Eliminar programa sin cursos |

### Módulo 5 — Cursos / Fichas
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/courses` | `administrador`, `coordinador_academico`, `director_academico`, `instructor` | Listar cursos (`search`, `training_program_id`, `instructor_id`, `status`) |
| `GET` | `/api/courses/{course}` | `administrador`, `coordinador_academico`, `director_academico`, `instructor` | Detalle, competencias, matriculados y evaluaciones |
| `POST` | `/api/courses` | `administrador`, `coordinador_academico` | Crear curso en programa activo |
| `PUT` | `/api/courses/{course}` | `administrador`, `coordinador_academico` | Actualizar curso |
| `PATCH` | `/api/courses/{course}/status` | `administrador`, `coordinador_academico` | Cambiar estado (`activo`, `finalizado`, `inactivo`) |
| `PATCH` | `/api/courses/{course}/instructor` | `administrador`, `coordinador_academico` | Asignar/reasignar instructor activo |
| `DELETE` | `/api/courses/{course}` | `administrador`, `coordinador_academico` | Eliminar curso sin matrículas |

### Módulo 6 — Matrículas
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/enrollments` | `administrador`, `coordinador_academico`, `instructor`, `director_academico` | Listar matrículas (`course_id`, `apprentice_id`, `status`, `is_at_risk`) |
| `GET` | `/api/enrollments/{enrollment}` | Todos los roles (con alcance propio) | Ver detalle y calificaciones de matrícula |
| `POST` | `/api/enrollments` | `administrador`, `coordinador_academico` | Matricular aprendiz activo en curso activo |
| `PATCH` | `/api/enrollments/{enrollment}/status` | `administrador`, `coordinador_academico` | Cambiar estado (`activa`, `retirada`, `aprobada`, `reprobada`) |
| `GET` | `/api/my-enrollments` | `aprendiz` | Historial y notas propias del aprendiz |

### Módulo 7 — Evaluaciones y Calificaciones
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/courses/{course}/evaluations` | `administrador`, `coordinador_academico`, `instructor`, `aprendiz` | Listar evaluaciones y porcentaje disponible |
| `POST` | `/api/courses/{course}/evaluations` | `instructor`, `administrador`, `coordinador_academico` | Crear evaluación (suma ≤ 100%) |
| `PUT` | `/api/evaluations/{evaluation}` | `instructor`, `administrador`, `coordinador_academico` | Editar evaluación y recalcular promedios |
| `DELETE` | `/api/evaluations/{evaluation}` | `instructor`, `administrador`, `coordinador_academico` | Eliminar evaluación y recalcular promedios |
| `GET` | `/api/evaluations/{evaluation}/grades` | `instructor`, `administrador`, `coordinador_academico` | Listar notas de la evaluación |
| `POST` | `/api/evaluations/{evaluation}/grades` | `instructor`, `administrador`, `coordinador_academico` | Registrar/editar nota (`0.0`–`5.0`) y recalcular `final_average` e `is_at_risk` |
| `GET` | `/api/courses/{course}/at-risk` | `administrador`, `coordinador_academico`, `instructor`, `director_academico` | Listar aprendices en riesgo (`< 3.0`) |

### Módulo 8 — Reportes e Inteligencia Artificial
| Método | Endpoint | Roles permitidos | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/reports/dashboard` | Todos los roles | KPIs, promedios por curso y distribución de desempeño |
| `GET` | `/api/ai-reports` | `administrador`, `coordinador_academico`, `director_academico` | Historial de informes IA |
| `GET` | `/api/ai-reports/{aiReport}` | `administrador`, `coordinador_academico`, `director_academico` | Ver detalle de informe IA |
| `POST` | `/api/ai-reports` | `administrador` | Generar informe IA para curso o aprendiz |

---

## 3. Reglas de Negocio Validadas en la API

- **Cupo y duplicidad:** No se permite matricular dos veces al mismo aprendiz en el mismo curso (`409`) ni superar `max_capacity` (`422`).
- **Ponderación:** La suma de `weight_percentage` de las evaluaciones de un curso no puede superar `100.00%` (`422`).
- **Calificaciones y riesgo:** Escala `0.00` a `5.00`; cada registro/edición recalcula automáticamente `final_average` y marca `is_at_risk = true` si `< 3.00`.
- **RBAC:** Los endpoints administrativos de IA (`POST /api/ai-reports`) están restringidos exclusivamente al rol `administrador` (`403` para otros roles).
