# Manual de Marca — AcadIA

**Proyecto:** Plataforma de Gestión Académica con Inteligencia Artificial  
**Marca:** **AcadIA** (*Academia + Inteligencia Artificial*)  
**Versión:** 1.0  

---

## 1. Identidad y Propósito de Marca

**AcadIA** es la identidad visual y verbal de la Plataforma de Gestión Académica. Su propósito es proyectar **confianza institucional, claridad operativa y precisión analítica** para los cinco roles del sistema (`Administrador`, `Coordinador académico`, `Instructor`, `Aprendiz` y `Director académico`).

### Atributos de la Marca
- **Institucional y sobria:** Diseñada para entornos educativos reales, sin distracciones ni ornamentos innecesarios.
- **Clara y legible:** Jerarquía visual nítida orientada a la lectura rápida de indicadores, calificaciones y alertas de riesgo académico.
- **Analítica y moderna:** Integra analítica de datos (Chart.js) e Inteligencia Artificial manteniendo una estética limpia estilo Bootstrap 5 / Slate & Blue.

---

## 2. Logotipo e Isotipo

El identificador visual de **AcadIA** se compone de dos elementos:
1. **Isotipo:** Contenedor cuadrado con esquinas redondeadas (`border-radius: 8px` / `12px`) en azul institucional (`#2563eb`) con el símbolo del birrete académico (*mortarboard*) en blanco (`#ffffff`).
2. **Logotipo (Wordmark):** La palabra **AcadIA** escrita en **Red Hat Text Bold (700)**, acompañando el subtítulo institucional *"Gestión Académica"* cuando se presenta en la barra lateral o portada.

### Versiones Autorizadas
| Versión | Uso recomendado | Fondo |
| :--- | :--- | :--- |
| **Principal (Color)** | Pantalla de inicio de sesión, documentos e informes | Blanco (`#ffffff`) o Pizarra claro (`#f1f5f9`) |
| **Negativa (Sobre oscuro)** | Barra lateral persistente (`sidebar`) y encabezados oscuros | Azul marino oscuro (`#0f172a`) |
| **Monocromática** | Documentos impresos en blanco y negro o sellos | Blanco o escala de grises |

### Área de Respeto y Tamaño Mínimo
- **Área de respeto:** Dejar un margen libre equivalente a **0.5× la altura del isotipo** alrededor de todo el conjunto.
- **Tamaño mínimo digital:** El isotipo no debe mostrarse por debajo de **`28px × 28px`** (en barra lateral estándar se usa `34px × 34px` y en login `52px × 52px`).

### Usos Incorrectos (Prohibido)
- No deformar o estirar las proporciones del isotipo o del texto.
- No sustituir el azul primario (`#2563eb`) por colores no definidos en la paleta.
- No aplicar sombras paralelas pesadas, contornos gruesos ni efectos 3D sobre el logotipo.
- No colocar el logotipo de texto oscuro sobre fondos oscuros sin contraste suficiente.

---

## 3. Paleta Cromática Oficial

### Colores de Marca y Estructura
| Token | Hexadecimal | Uso principal |
| :--- | :--- | :--- |
| **Primary** | `#2563eb` | Botones principales, ícono de marca, estado activo del menú y barras Chart.js |
| **Primary Hover** | `#1d4ed8` | Estado *hover* en botones primarios y acciones destacadas |
| **Primary Container** | `#dbe1ff` | Fondos suaves de resaltado o selección institucional |
| **Sidebar** | `#0f172a` | Barra lateral de navegación persistente y texto principal (`on-surface`) |
| **Sidebar Hover** | `#1e293b` | Estado *hover* de enlaces en la barra lateral |
| **Sidebar Muted** | `#94a3b8` | Texto inactivo y subtítulos dentro de la barra lateral |
| **Surface** | `#f1f5f9` | Fondo general de la aplicación |
| **Surface Card** | `#ffffff` | Tarjetas de KPI, tablas, formularios, modales y gráficos |
| **Outline Variant** | `#e2e8f0` | Bordes sutiles (`1px`) de tarjetas, tablas y divisores |
| **Outline** | `#cbd5e1` | Bordes de campos de formulario (`inputs` y `selects`) |

### Colores Semánticos (Estados Académicos)
| Estado | Token | Hexadecimal | Contenedor | Aplicación en el sistema |
| :--- | :--- | :--- | :--- | :--- |
| **Óptimo / Éxito** | `success` | `#006e2d` | `#c5ffc8` | Promedio ≥ `4.0`, estado `activo` / `aprobada` |
| **Seguimiento / Alerta** | `warning` | `#d97706` | `#ffede3` | Promedio entre `3.0` y `3.99` |
| **Riesgo / Error** | `error` | `#dc2626` | `#ffdad6` | Etiqueta **"En riesgo académico"** (promedio `< 3.0`), errores de validación |

---

## 4. Tipografía Corporativa

| Familia | Peso(s) | Uso en la plataforma |
| :--- | :--- | :--- |
| **Red Hat Text** | `600`, `700` | Títulos de pantalla (`22px–28px`), encabezados de tarjetas (`18px`) y cifras de KPI (`30px–36px`) |
| **Instrument Sans** | `400`, `500`, `600`, `700` | Navegación lateral, etiquetas de formularios, tablas, botones y cuerpo de texto (`14px–16px`) |
| **Red Hat Mono** | `400`, `500`, `600` | Códigos de ficha (`FICHA-299010`), documentos de identidad y calificaciones numéricas (`0.00–5.00`) |

---

## 5. Sistema Visual, Retícula y Gráficos

- **Retícula de escritorio (`>= 1024px`):** Dos columnas fijas: barra lateral izquierda de `260px`–`272px` (`#0f172a`) y área principal fluida sobre `#f1f5f9` con espaciado base de `4px`/`8px` (`padding: 24px`).
- **Radios de borde:**
  - Tarjetas principales y modales: `12px` (`16px` en tarjeta de login).
  - Botones, campos de formulario y enlaces del menú: `8px`.
  - Insignias y etiquetas de estado (`En riesgo académico`, `Óptimo`): `9999px` (píldora).
- **Elevación:** Superficies planas con borde `1px solid #e2e8f0` y sombra sutil (`0 1px 3px rgba(15, 23, 42, 0.05)`), sin desenfoques ni efectos *glassmorphism*.
- **Microinteracciones:** Transiciones breves de `150ms ease-out` en *hover* y *focus*.
- **Visualización de datos (Chart.js):**
  - Gráfico de barras (promedios por curso): `#2563eb`, escala fija `0.0` a `5.0`.
  - Gráfico de dona (distribución de desempeño): `#006e2d` (Óptimo), `#d97706` (Seguimiento), `#dc2626` (En riesgo).

---

## 6. Voz, Tono y Redacción UX

- **Idioma y estilo:** Español claro, directo e institucional. Se usa mayúscula inicial de oración en botones y etiquetas (*"Iniciar sesión"*, *"Registrar aprendiz"*, *"Generar informe IA"*).
- **Terminología oficial del dominio:** *Aprendices*, *Instructores*, *Programas de formación*, *Cursos / Fichas*, *Competencias*, *Matrículas*, *Evaluaciones* y *En riesgo académico*.
- **Formato numérico:** Calificaciones con punto decimal a dos dígitos (`4.20`, `2.30`) y escala explícita (`0.0`–`5.0`, mínima aprobatoria `3.0`).
