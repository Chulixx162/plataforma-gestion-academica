# Manual de Identidad Visual y Marca — AcadIA

**Proyecto:** Plataforma de Gestión Académica con Inteligencia Artificial  
**Marca:** **AcadIA** (*Academia + Inteligencia Artificial*)  
**Versión:** 2.0 (Referencia estructural corporativa)  

---

## Índice

1. [Introducción y ADN de Marca](#1-introducción-y-adn-de-marca)
2. [El Logotipo](#2-el-logotipo)
   - 2.1 Componentes
   - 2.2 Retícula constructiva y parametrización
   - 2.3 Área de protección y tamaños mínimos
   - 2.4 Versiones cromáticas (Positivo, Negativo y Monocromático)
   - 2.5 Usos incorrectos
3. [Paleta Cromática (HEX, RGB, CMYK)](#3-paleta-cromática-hex-rgb-cmyk)
4. [Tipografía Corporativa](#4-tipografía-corporativa)
5. [Arquitectura de Marca y Cierres](#5-arquitectura-de-marca-y-cierres)
6. [Aplicaciones y Redacción UX](#6-aplicaciones-y-redacción-ux)

---

## 1. Introducción y ADN de Marca

Este manual establece las normas gráficas, tipográficas y de comunicación que protegen la identidad de **AcadIA**, asegurando coherencia visual tanto en entornos digitales (aplicación web, dashboards e informes) como en piezas impresas y presentaciones institucionales.

- **Propósito:** Centralizar y potenciar la gestión académica mediante datos claros e Inteligencia Artificial.
- **Personalidad:** Institucional, precisa, transparente, analítica y accesible para los 5 roles (`Administrador`, `Coordinador académico`, `Instructor`, `Aprendiz` y `Director académico`).

---

## 2. El Logotipo

### 2.1 Componentes
El identificador visual de **AcadIA** está compuesto por tres elementos integrados:
1. **Isotipo:** Contenedor cuadrado de esquinas redondeadas (`20%` del ancho) en azul institucional (`#2563eb`) con el símbolo del birrete académico en blanco (`#ffffff`).
2. **Wordmark (Logotipo):** El nombre **AcadIA** en **Red Hat Text Bold (700)**.
3. **Descriptor institucional (opcional):** *"Gestión Académica"* en **Instrument Sans Regular (400)**, alineado a la izquierda bajo el wordmark.

### 2.2 Retícula Constructiva y Parametrización
Tomando como unidad modular **`X`** el ancho total del isotipo (`1X × 1X`):
- **Separación isotipo–texto:** `0.25X`.
- **Altura del wordmark:** `0.55X` respecto a la altura del isotipo.
- **Radio de esquina del isotipo:** `0.20X` (equivalente a `8px`–`12px` en UI).

### 2.3 Área de Protección y Tamaños Mínimos
- **Área de protección (reserva):** Ningún texto, borde o elemento gráfico puede invadir un perímetro libre equivalente a **`0.5X`** alrededor del conjunto completo.
- **Tamaño mínimo digital:** Isotipo de **`28px × 28px`** (conjunto completo mínimo **`120px`** de ancho).
- **Tamaño mínimo impreso:** Isotipo de **`8mm × 8mm`** (conjunto completo mínimo **`32mm`** de ancho).

### 2.4 Versiones Cromáticas
| Versión | Fondo permitido | Aplicación |
| :--- | :--- | :--- |
| **Positivo Principal** | Blanco (`#ffffff`) o Pizarra claro (`#f1f5f9`) | Pantalla de login, informes PDF, papelería y presentaciones |
| **Negativo (Sobre oscuro)** | Azul marino oscuro (`#0f172a`) o `#1e293b` | Barra lateral persistente (`sidebar`) y cabeceras oscuras |
| **Monocromática** | Blanco o escala de grises | Sellos, impresiones B/N y documentos formales |

### 2.5 Usos Incorrectos
Queda estrictamente prohibido:
1. **Deformar o estirar** horizontal o verticalmente las proporciones del isotipo o la tipografía.
2. **Alterar los colores** oficiales por tonos fuera de la paleta.
3. **Rotar o inclinar** el logotipo.
4. **Aplicar sombras paralelas pesadas**, contornos gruesos o efectos 3D.
5. **Colocar la versión positiva sobre fondos oscuros** o con bajo contraste.

---

## 3. Paleta Cromática (HEX, RGB, CMYK)

### Colores Institucionales (Mandatorios)
| Color / Token | HEX | RGB | CMYK (Impresión) | Uso |
| :--- | :--- | :--- | :--- | :--- |
| **Azul AcadIA (`primary`)** | `#2563eb` | `37, 99, 235` | `84, 58, 0, 8` | Botones principales, isotipo, enlaces activos y barras Chart.js |
| **Azul Profundo (`primary-hover`)** | `#1d4ed8` | `29, 78, 216` | `87, 64, 0, 15` | Estados *hover* y énfasis interactivo |
| **Pizarra Oscuro (`sidebar`)** | `#0f172a` | `15, 23, 42` | `64, 45, 0, 84` | Barra lateral persistente y texto principal |
| **Pizarra Claro (`surface`)** | `#f1f5f9` | `241, 245, 249` | `3, 2, 0, 2` | Lienzo base de la aplicación |
| **Blanco Puro (`surface-card`)** | `#ffffff` | `255, 255, 255` | `0, 0, 0, 0` | Tarjetas, modales, tablas y formularios |
| **Gris Borde (`outline-variant`)** | `#e2e8f0` | `226, 232, 240` | `6, 3, 0, 6` | Bordes sutiles (`1px`) y divisores |

### Colores Semánticos (Indicadores Académicos)
| Estado | HEX | RGB | CMYK | Aplicación |
| :--- | :--- | :--- | :--- | :--- |
| **Óptimo / Éxito** | `#006e2d` | `0, 110, 45` | `100, 0, 59, 57` | Promedio ≥ `4.00`, estados `activo` / `aprobada` |
| **Seguimiento** | `#d97706` | `217, 119, 6` | `0, 45, 97, 15` | Promedio entre `3.00` y `3.99` |
| **En riesgo académico** | `#dc2626` | `220, 38, 38` | `0, 83, 83, 14` | Promedio `< 3.00` y alertas críticas |

---

## 4. Tipografía Corporativa

| Rol tipográfico | Familia oficial | Pesos | Sustituta de sistema | Uso |
| :--- | :--- | :--- | :--- | :--- |
| **Primaria (Títulos y KPIs)** | **Red Hat Text** | `600`, `700` | `Segoe UI` / `Arial Bold` | Encabezados (`22–28px`), títulos de tarjetas (`18px`) y cifras KPI (`30–36px`) |
| **Secundaria (Interfaz y Cuerpo)** | **Instrument Sans** | `400`, `500`, `600`, `700` | `Segoe UI` / `Helvetica` | Menú lateral, etiquetas de formularios, tablas y párrafos (`14–16px`) |
| **Técnica (Métricas y Códigos)** | **Red Hat Mono** | `400`, `500`, `600` | `Consolas` / `Courier New` | Códigos de ficha (`FICHA-299010`), documentos y notas (`0.00–5.00`) |

---

## 5. Arquitectura de Marca y Cierres

### Arquitectura
**AcadIA** opera bajo un modelo **monolítico** (marca madre única con descriptores funcionales):
- **AcadIA** — Plataforma principal de Gestión Académica.
- **AcadIA · Analítica & IA** — Módulo de reportes estadísticos e informes predictivos con IA.

### Cierres y Endosos
En pies de página de informes, presentaciones y documentos oficiales, el cierre debe incluir el logotipo en versión positiva o negativa acompañado de la leyenda institucional:  
> *"AcadIA — Plataforma de Gestión Académica con Inteligencia Artificial"*

---

## 6. Aplicaciones y Redacción UX

- **Interfaz Web:** Estructura de 2 columnas en escritorio (`sidebar` `260px` en `#0f172a` + área de contenido sobre `#f1f5f9`), tarjetas blancas con borde `1px solid #e2e8f0` y radio `12px`, transiciones de `150ms ease-out`.
- **Gráficos (Chart.js):** Barras en `#2563eb` (escala `0.0–5.0`) y dona semántica (`#006e2d`, `#d97706`, `#dc2626`).
- **Voz y tono:** Español institucional claro y directo, mayúscula inicial de oración (*"Iniciar sesión"*, *"Generar informe IA"*), y formato numérico con punto decimal (`4.20 / 5.00`).
