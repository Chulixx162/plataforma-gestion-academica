---
name: "AcadIA - Sistema de Diseño"
description: "Sistema de diseño limpio y estructurado estilo Bootstrap 5 / Slate & Blue para la plataforma de gestión académica AcadIA."
---

## Overview

AcadIA es una plataforma web de gestión académica diseñada para administradores, instructores y aprendices. Su lenguaje visual combina la claridad funcional de una interfaz corporativa moderna (inspirada en Bootstrap 5 y Slate) con una jerarquía tipográfica nítida y superficies limpias de alto contraste.

La experiencia prioriza la legibilidad inmediata de métricas institucionales, la navegación persistente mediante una barra lateral oscura (`#0f172a`) y el uso enfocado del azul institucional (`#2563eb`) para acciones primarias y estados activos sobre un lienzo gris pizarra claro (`#f1f5f9`) con tarjetas blancas redondeadas.

## Colors

La paleta preserva los colores exactos de marca solicitados: azul primario (`#2563eb`), azul marino oscuro para la barra lateral (`#0f172a`) y fondo general pizarra claro (`#f1f5f9`), complementados con tonos neutros y semánticos de alto contraste para estados de riesgo académico, éxito y advertencia.

- **Primary (`#2563eb`):** Botones principales, estados activos de navegación y barras de datos principales.
- **Sidebar (`#0f172a`):** Contenedor de navegación lateral persistente con texto claro de alto contraste.
- **Surface (`#f1f5f9`) & Surface Card (`#ffffff`):** Lienzo base claro y tarjetas blancas elevadas para agrupar métricas, formularios y gráficos.
- **Error (`#dc2626`):** Indicadores críticos y tarjetas destacadas de aprendices en riesgo académico.

```yaml
colors:
  primary: "#2563eb"
  on-primary: "#ffffff"
  primary-hover: "#1d4ed8"
  primary-container: "#dbe1ff"
  on-primary-container: "#00174b"
  sidebar: "#0f172a"
  on-sidebar: "#f8fafc"
  sidebar-hover: "#1e293b"
  sidebar-muted: "#94a3b8"
  surface: "#f1f5f9"
  on-surface: "#0f172a"
  surface-card: "#ffffff"
  on-surface-card: "#0f172a"
  surface-subtle: "#f8fafc"
  on-surface-subtle: "#334155"
  on-surface-variant: "#475569"
  outline: "#cbd5e1"
  outline-variant: "#e2e8f0"
  error: "#dc2626"
  on-error: "#ffffff"
  error-container: "#ffdad6"
  on-error-container: "#410002"
  warning: "#d97706"
  on-warning: "#0f172a"
  warning-container: "#ffede3"
  on-warning-container: "#4d2600"
  success: "#006e2d"
  on-success: "#ffffff"
  success-container: "#c5ffc8"
  on-success-container: "#002109"
```

## Typography

Se emplea **Red Hat Text** para títulos, encabezados de sección y cifras de KPI por su geometría firme y clara; **Instrument Sans** para etiquetas de navegación, formularios y cuerpo de texto; y **Red Hat Mono** para códigos de ficha, promedios numéricos tabulares e identificadores técnicos.

```yaml
typography:
  display-md:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-md-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.2px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Red Hat Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

En escritorio (`>= 1024px`), la aplicación utiliza una estructura fija de dos columnas: una barra lateral izquierda persistente de `272px` (`#0f172a`) y un área principal fluida sobre `#f1f5f9` con relleno exterior de `24px` a `32px`. La pantalla de autenticación omite la barra lateral y centra una tarjeta única (`max-w-md`) sobre el lienzo claro. Se usa una escala base de `4px`/`8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 24px
  page-margin: 32px
```

## Elevation & Depth

Las tarjetas blancas (`#ffffff`) se separan del fondo `#f1f5f9` mediante bordes sutiles de `1px` (`outline-variant: #e2e8f0`) combinados con sombras suaves y difusas (`shadow-sm`), manteniendo una estética limpia estilo Bootstrap 5 sin sombras pesadas ni desenfoques de vidrio.

## Shapes

Los contenedores principales (tarjetas de KPI, tarjetas de gráficos y tarjeta de inicio de sesión) utilizan esquinas redondeadas de `12px` (`rounded-md`). Los botones, campos de formulario y enlaces activos de la barra lateral usan `8px` (`rounded`), mientras que insignias y etiquetas de estado emplean `9999px` (`rounded-full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Las transiciones son breves y precisas (`150ms ease-out`) en cambios de color de fondo, bordes y estados de enfoque de controles interactivos. No hay animaciones continuas ni decorativas.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Toda la interfaz se redacta en español claro, institucional y directo. Se utiliza mayúscula inicial de oración en etiquetas y botones de acción con verbos concretos ("Iniciar Sesión"), manteniendo la terminología académica oficial ("Aprendices", "Fichas", "Competencias", "Promedio Institucional") y formato numérico decimal con punto (`3.85/5.0`) y `tabular-nums` en métricas.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Select** → `@components/select.html` — `select-native`, `select-custom`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
