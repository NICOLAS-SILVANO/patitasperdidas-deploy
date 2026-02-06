# 🎨 Guía de Estilos - PatitasPerdidas

## 📋 Índice de Archivos SCSS

### ✅ Organización por Vista

Cada vista tiene su propia hoja de estilos para facilitar el mantenimiento:

```
resources/sass/
├── _variables.scss              → Paleta de colores y variables globales
├── app.scss                     → Archivo principal (importa todo)
│
├── components/                  → Componentes reutilizables
│   ├── _accessibility.scss      → Estilos de accesibilidad
│   ├── _brand.scss              → Logo y marca
│   ├── _navbar.scss             → Barra de navegación
│   └── _footer.scss             → Pie de página
│
└── pages/                       → Estilos por página/vista
    ├── _welcome.scss            → Vista: welcome.blade.php (landing)
    ├── _iniciar-sesion.scss     → Vista: auth/iniciar-sesion.blade.php
    ├── _registro.scss           → Vista: auth/registro.blade.php
    ├── _inicio.scss             → Vista: home.blade.php (dashboard)
    ├── _ver-perfil.scss         → Vista: perfil/ver.blade.php
    └── _editar-perfil.scss      → Vista: perfil/editar.blade.php
```

---

## 🎨 Paleta de Colores Definida

### Colores Principales

| Color | Código Hex | Variable SCSS | Variable CSS | Uso |
|-------|------------|--------------|--------------|-----|
| **Coffee Dark** | `#2f1c12` | `$color-text` | `var(--pp-text)` | Texto principal |
| **Coffee Mid** | `#4b2d1d` | `$color-heading` | `var(--pp-heading)` | Encabezados |
| **Coffee Base** | `#8c5b3d` | `$color-primary` | `var(--pp-primary)` | Primario (botones) |
| **Caramel** | `#c7814f` | `$color-accent` | `var(--pp-accent)` | Acentos/enlaces |
| **Honey** | `#e7b478` | `$color-highlight` | `var(--pp-highlight)` | Highlights |
| **Cream** | `#f6ede3` | `$color-background` | `var(--pp-background)` | Fondo principal |
| **Foam** | `#fff8f0` | `$color-surface` | `var(--pp-surface)` | Cards/superficies |

### Colores Funcionales

| Color | Código Hex | Variable SCSS | Variable CSS | Uso |
|-------|------------|--------------|--------------|-----|
| **Sage** | `#8f9b7a` | `$color-success` | `var(--pp-success)` | Éxito |
| **Clay** | `#d89263` | `$color-warning` | `var(--pp-warning)` | Advertencia |
| **Terracotta** | `#bb5a3a` | `$color-error` | `var(--pp-error)` | Error/peligro |

### Colores de Texto (con buen contraste)

| Descripción | Variable CSS | Uso |
|-------------|-------------|-----|
| Texto principal | `var(--pp-text)` = #2f1c12 | Párrafos, contenido |
| Texto secundario | `var(--pp-text-secondary)` = #5a4a42 | Subtítulos, descripciones |
| Texto deshabilitado | `var(--pp-text-muted)` = #7d6d65 | Texto sutil, placeholders |

---

## 📂 Mapa de Vistas y Archivos

### Vistas Públicas (Sin Autenticación)

| Vista | Archivo Blade | Archivo SCSS |
|-------|--------------|--------------|
| Página de aterrizaje | `welcome.blade.php` | `pages/_welcome.scss` |
| Login | `auth/iniciar-sesion.blade.php` | `pages/_iniciar-sesion.scss` |
| Registro | `auth/registro.blade.php` | `pages/_registro.scss` |

### Vistas Autenticadas

| Vista | Archivo Blade | Archivo SCSS |
|-------|--------------|--------------|
| Dashboard/Inicio | `home.blade.php` | `pages/_inicio.scss` |
| Ver perfil | `perfil/ver.blade.php` | `pages/_ver-perfil.scss` |
| Editar perfil | `perfil/editar.blade.php` | `pages/_editar-perfil.scss` |

---

## 🔧 Cómo Editar Estilos

### 1. Para cambiar colores globales:
```scss
// Editar: resources/sass/_variables.scss
$color-primary: #8c5b3d;  // Cambia el color primario
```

### 2. Para modificar estilos de una vista específica:
```scss
// Editar el archivo SCSS correspondiente a la vista
// Ejemplo: resources/sass/pages/_iniciar-sesion.scss

.auth-card {
    background: var(--pp-surface);  // Usa variables CSS
    padding: 2.5rem;
}
```

### 3. Compilar cambios:
```bash
npm run dev      # Desarrollo (sin minificar)
npm run build    # Producción (optimizado)
```

---

## ✅ Contraste de Colores (WCAG 2.1)

### Combinaciones Aprobadas

| Fondo | Texto | Ratio | Estado |
|-------|-------|-------|--------|
| `#fff8f0` (foam) | `#2f1c12` (coffee-dark) | 14.5:1 | ✅ AAA |
| `#f6ede3` (cream) | `#2f1c12` (coffee-dark) | 12.8:1 | ✅ AAA |
| `#fff8f0` (foam) | `#5a4a42` (text-secondary) | 8.2:1 | ✅ AAA |
| `#fff8f0` (foam) | `#7d6d65` (text-muted) | 5.1:1 | ✅ AA |
| `#8c5b3d` (primary) | `#ffffff` (blanco) | 4.8:1 | ✅ AA |

### ⚠️ Problemas Corregidos

**ANTES** (texto claro sobre fondo claro):
```html
<!-- Problema: texto-muted tenía poco contraste -->
<p class="text-muted">Autentícate para ingresar</p>
```

**DESPUÉS** (corregido con mejor color):
```scss
// _variables.scss - Nueva definición
$color-text-secondary: #5a4a42;  // Más oscuro = mejor contraste

// app.scss - Override
.text-muted {
    color: var(--pp-text-secondary) !important;  // En vez de gris claro
}
```

---

## 📝 Convenciones de Nomenclatura

### Clases CSS por Vista

| Vista | Prefijo de Clase | Ejemplo |
|-------|-----------------|---------|
| Welcome | `.welcome-` | `.welcome-hero`, `.welcome-nav` |
| Login | `.auth-` | `.auth-card`, `.auth-form` |
| Registro | `.auth-` | `.auth-card--registro` |
| Inicio (home) | `.inicio-` | `.inicio-hero`, `.inicio-cards` |
| Ver perfil | `.perfil-` | `.perfil-card`, `.perfil-header` |
| Editar perfil | `.editar-perfil-` | `.editar-perfil-form` |

### Modificadores BEM

```scss
// Bloque
.auth-card { }

// Elemento
.auth-card__header { }

// Modificador
.auth-card--registro { }
```

---

## 🚀 Compilación de Assets

### Comandos disponibles:

```bash
# Desarrollo (con watch)
npm run dev

# Build único
npm run build

# Formatear código PHP
vendor/bin/pint
```

### Archivos generados:

```
public/build/
├── manifest.json
└── assets/
    ├── app-[hash].css    → CSS compilado
    └── app-[hash].js     → JavaScript compilado
```

---

## 📞 Referencia Rápida

### Variables más usadas:

```scss
// Colores
var(--pp-primary)      // #8c5b3d - Botones
var(--pp-accent)       // #c7814f - Enlaces
var(--pp-text)         // #2f1c12 - Texto principal
var(--pp-text-secondary) // #5a4a42 - Texto secundario
var(--pp-background)   // #f6ede3 - Fondo body
var(--pp-surface)      // #fff8f0 - Cards
var(--pp-border)       // rgba() - Bordes sutiles

// Sombras
var(--shadow-soft)     // Sombra suave
var(--shadow-medium)   // Sombra media
var(--shadow-strong)   // Sombra fuerte
```

---

**Última actualización:** 05 de febrero de 2026  
**Versión:** 1.0.0
