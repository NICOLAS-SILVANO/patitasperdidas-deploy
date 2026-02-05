# 🧭 Documentación del Navbar - PatitasPerdidas

**Fecha de creación:** 4 de febrero de 2026  
**Sistema:** MVC - Modelo Vista Controlador  
**Framework:** Laravel 12 + Bootstrap 5

---

## 📋 Tabla de Contenidos

1. [Descripción General](#descripción-general)
2. [Arquitectura MVC](#arquitectura-mvc)
3. [Archivos del Sistema](#archivos-del-sistema)
4. [Características Implementadas](#características-implementadas)
5. [Estilos y Personalización](#estilos-y-personalización)
6. [Estados del Navbar](#estados-del-navbar)
7. [Sistema de Rutas](#sistema-de-rutas)
8. [Responsive Design](#responsive-design)
9. [Guía de Modificación](#guía-de-modificación)
10. [Solución de Problemas](#solución-de-problemas)

---

## 🎯 Descripción General

El navbar de PatitasPerdidas es un **componente reutilizable** implementado siguiendo el patrón **MVC (Modelo-Vista-Controlador)**. Se muestra en **todas las vistas** de la aplicación y adapta su contenido según el estado de autenticación del usuario.

### Características Principales:
✅ **Componente único reutilizable** (DRY - Don't Repeat Yourself)  
✅ **Totalmente responsive** con Bootstrap 5  
✅ **Estados activos dinámicos** - Indica la página actual  
✅ **Menús desplegables** con efecto hover  
✅ **Botones redondeados** como solicitado  
✅ **Dropdown de perfil** completo (Ver, Editar, Eliminar)  
✅ **Comentarios detallados** en cada línea CSS  
✅ **Accesibilidad** (WCAG AA)

---

## 🏗️ Arquitectura MVC

```
┌─────────────────────────────────────────────────────────┐
│                    VISTA (View)                         │
│  ┌──────────────────────────────────────────────────┐   │
│  │  resources/views/partials/navbar.blade.php       │   │
│  │  - Componente reutilizable                       │   │
│  │  - Lógica de presentación                        │   │
│  │  - Estructura HTML semántica                     │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────┐
│                  CONTROLADOR (Controller)               │
│  ┌──────────────────────────────────────────────────┐   │
│  │  routes/web.php                                  │   │
│  │  - Define rutas disponibles                      │   │
│  │  - Maneja peticiones HTTP                        │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────┐
│                   MODELO (Model)                        │
│  ┌──────────────────────────────────────────────────┐   │
│  │  app/Models/User.php                             │   │
│  │  - Datos del usuario autenticado                 │   │
│  │  - Lógica de negocio                             │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────┐
│                   ESTILOS (Styles)                      │
│  ┌──────────────────────────────────────────────────┐   │
│  │  resources/sass/components/_navbar.scss          │   │
│  │  - Estilos comentados línea por línea            │   │
│  │  - Variables CSS personalizables                 │   │
│  │  - Media queries responsive                      │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

---

## 📁 Archivos del Sistema

### 1. **Vista del Componente**
```
📄 resources/views/partials/navbar.blade.php
```
- **Función:** Estructura HTML del navbar
- **Incluye:** Lógica de menús, estados activos, perfil de usuario
- **Reutilizable:** Se incluye con `@include('partials.navbar')`

### 2. **Estilos CSS (SASS)**
```
📄 resources/sass/components/_navbar.scss
```
- **Función:** Todos los estilos del navbar
- **Comentarios:** Cada línea explicada
- **Variables:** Usa variables CSS de `_variables.scss`

### 3. **Layout Principal**
```
📄 resources/views/layouts/app.blade.php
```
- **Función:** Layout base que incluye el navbar
- **Línea clave:** `@include('partials.navbar')`

### 4. **Rutas**
```
📄 routes/web.php
```
- **Función:** Define todas las rutas del sistema
- **Necesario:** Para estados activos y navegación

---

## ✨ Características Implementadas

### 1️⃣ **Componente Reutilizable (MVC)**

El navbar es un **componente parcial** que se incluye en todas las vistas:

```php
// En cualquier vista
@include('partials.navbar')
```

**Ventajas:**
- ✅ Se modifica una vez, se actualiza en todas partes
- ✅ Código limpio y mantenible
- ✅ Sigue el principio DRY

### 2️⃣ **Menús Desplegables con Hover**

**Comportamiento:**
- Al **pasar el cursor** sobre un menú, cambia a color de contraste
- Se **despliega automáticamente** el submenu
- **Color de fondo:** Cambia a `var(--pp-honey)` (dorado/miel)
- **Color de texto:** Cambia a oscuro para contraste

**Código CSS relevante:**
```scss
// Hover de los links - CAMBIO DE COLOR PARA CONTRASTE
.site-navbar__link:hover,
.site-navbar__link:focus {
    /* Color de fondo al pasar el cursor (dorado/miel) */
    background-color: var(--pp-honey);
    
    /* Color del texto cambia a oscuro para mejor contraste */
    color: var(--pp-coffee-dark) !important;
}
```

### 3️⃣ **Estado Activo Dinámico**

El botón de la **página actual** tiene un color **estático** que indica dónde estás:

**Comportamiento:**
- **Color de fondo:** `var(--pp-terracotta)` (naranja/terracota)
- **Permanece visible:** No desaparece al quitar el cursor
- **Se detecta automáticamente:** Usa `request()->routeIs()`

**Código CSS relevante:**
```scss
// Estado ACTIVO del menú - COLOR ESTÁTICO PARA INDICAR UBICACIÓN
.site-navbar__link.active {
    /* Color de fondo para página activa (naranja/terracota) */
    background-color: var(--pp-terracotta);
    
    /* Color del texto para contraste */
    color: #fff !important;
}
```

### 4️⃣ **Botones Redondeados**

**Todos los botones** tienen bordes redondeados:

**Código CSS relevante:**
```scss
.site-navbar__link {
    /* Bordes redondeados como solicitaste */
    border-radius: 50px;
}

.site-navbar__btn {
    /* Bordes redondeados (como solicitaste) */
    border-radius: 50px;
}
```

### 5️⃣ **Sistema de Autenticación Inteligente**

**Para usuarios NO autenticados (Guest):**
- ✅ Botón "Iniciar sesión"
- ✅ Botón "Crear cuenta"

**Para usuarios autenticados:**
- ✅ Icono de perfil
- ✅ Nombre del usuario
- ✅ Dropdown con opciones:
  - 👤 Ver mi perfil
  - ✏️ Editar perfil
  - 🗑️ Eliminar cuenta
  - 🚪 Cerrar sesión

### 6️⃣ **Dropdown de Perfil (CRUD)**

El menú de perfil incluye todas las operaciones CRUD:

| Acción | Operación CRUD | Ruta | Icono |
|--------|---------------|------|-------|
| Ver mi perfil | **R**ead | `profile.show` | 👤 |
| Editar perfil | **U**pdate | `profile.edit` | ✏️ |
| Eliminar cuenta | **D**elete | `profile.delete` | 🗑️ |
| Cerrar sesión | Logout | `logout` | 🚪 |

**Código relevante:**
```php
{{-- Ver perfil --}}
<a href="{{ route('profile.show') }}">Ver mi perfil</a>

{{-- Editar perfil --}}
<a href="{{ route('profile.edit') }}">Editar perfil</a>

{{-- Eliminar cuenta --}}
<a href="{{ route('profile.delete') }}" 
   onclick="return confirm('¿Estás seguro?');">
   Eliminar cuenta
</a>
```

---

## 🎨 Estilos y Personalización

### Estructura de Colores

```scss
/* PALETA DE COLORES DEL NAVBAR */
--pp-coffee-mid     → Fondo del navbar (café)
--pp-honey          → Color hover (dorado/miel)
--pp-terracotta     → Color activo (naranja/terracota)
--pp-coffee-dark    → Texto sobre fondos claros
```

### Secciones Comentadas

El archivo `_navbar.scss` está dividido en **secciones comentadas**:

```scss
/* ========================================
   CONTENEDOR PRINCIPAL DEL NAVBAR
======================================== */
// Estilos del contenedor...

/* ========================================
   LOGO Y MARCA
======================================== */
// Estilos del logo...

/* ========================================
   MENÚ DE NAVEGACIÓN PRINCIPAL
======================================== */
// Estilos del menú...

/* ========================================
   MENÚ DESPLEGABLE (DROPDOWN)
======================================== */
// Estilos del dropdown...

/* ========================================
   SECCIÓN DE AUTENTICACIÓN
======================================== */
// Estilos de botones...

/* ========================================
   DROPDOWN DE PERFIL
======================================== */
// Estilos del perfil...

/* ========================================
   BOTÓN HAMBURGUESA (Móvil)
======================================== */
// Estilos responsive...

/* ========================================
   RESPONSIVE - ADAPTACIONES MÓVILES
======================================== */
// Media queries...

/* ========================================
   ACCESIBILIDAD
======================================== */
// Estados focus...
```

### Cada Línea CSS Está Comentada

**Ejemplo:**
```scss
.site-navbar__link {
    /* Color del texto (blanco con transparencia) */
    color: rgba(255, 255, 255, 0.9) !important;
    
    /* Peso de la fuente */
    font-weight: 600;
    
    /* Tamaño de fuente */
    font-size: 0.95rem;
    
    /* Espaciado interno (botones redondeados) */
    padding: 0.5rem 1rem !important;
    
    /* Bordes redondeados como solicitaste */
    border-radius: 50px;
    
    /* Transición suave para todos los efectos */
    transition: all 0.3s ease;
}
```

---

## 🔄 Estados del Navbar

### Estado 1: Usuario No Autenticado (Guest)

```
┌────────────────────────────────────────────────────────┐
│  [Logo] PatitasPerdidas  [Explorar▼] [Comunidad▼]     │
│                           [Servicios▼] [Contacto▼]     │
│                           [Iniciar sesión] [Crear cuenta]│
└────────────────────────────────────────────────────────┘
```

### Estado 2: Usuario Autenticado

```
┌────────────────────────────────────────────────────────┐
│  [Logo] PatitasPerdidas  [Explorar▼] [Comunidad▼]     │
│                           [Servicios▼] [Contacto▼]     │
│                           [👤 Juan Pérez ▼]            │
│                              └─ Ver mi perfil          │
│                              └─ Editar perfil          │
│                              └─ ──────────             │
│                              └─ Eliminar cuenta        │
│                              └─ ──────────             │
│                              └─ Cerrar sesión          │
└────────────────────────────────────────────────────────┘
```

### Estado 3: Hover en Menú

```
┌────────────────────────────────────────────────────────┐
│  [Logo]  [Explorar] ← Fondo dorado, texto oscuro       │
│             ├─ Mapa de casos                           │
│             ├─ Alertas activas                         │
│             └─ Centros de apoyo                        │
└────────────────────────────────────────────────────────┘
```

### Estado 4: Página Activa

```
┌────────────────────────────────────────────────────────┐
│  [Logo]  [Explorar] ← Fondo naranja (activo)           │
│          [Comunidad] [Servicios] [Contacto]            │
└────────────────────────────────────────────────────────┘
```

---

## 🗺️ Sistema de Rutas

### Rutas Configuradas en el Navbar

```php
$navItems = [
    [
        'label' => 'Explorar',
        'route' => 'home',
        'items' => [
            ['label' => 'Mapa de casos', 'route' => 'explorar.mapa'],
            ['label' => 'Alertas activas', 'route' => 'explorar.alertas'],
            ['label' => 'Centros de apoyo', 'route' => 'explorar.centros'],
        ],
    ],
    // ...más menús
];
```

### Rutas que Necesitas Definir en `routes/web.php`

```php
// Rutas principales
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/comunidad', [ComunidadController::class, 'index'])->name('comunidad');
Route::get('/servicios', [ServiciosController::class, 'index'])->name('servicios');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');

// Rutas de Explorar
Route::prefix('explorar')->name('explorar.')->group(function () {
    Route::get('/mapa', [ExplorarController::class, 'mapa'])->name('mapa');
    Route::get('/alertas', [ExplorarController::class, 'alertas'])->name('alertas');
    Route::get('/centros', [ExplorarController::class, 'centros'])->name('centros');
});

// Rutas de Perfil (requiere autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.delete');
});
```

### Detección Automática de Ruta Activa

```php
// Helper function en el navbar
$isActive = function($route) {
    return request()->routeIs($route) || request()->routeIs($route . '.*');
};

// Uso en la vista
<a class="site-navbar__link {{ $isActive('explorar') ? 'active' : '' }}"...>
```

---

## 📱 Responsive Design

### Breakpoints de Bootstrap 5

| Dispositivo | Tamaño | Comportamiento |
|------------|--------|----------------|
| 📱 Móvil   | < 576px | Menú hamburguesa |
| 📱 Tablet  | 576px - 991px | Menú hamburguesa |
| 💻 Desktop | > 992px | Menú horizontal |

### Adaptaciones Móviles

```scss
@media (max-width: 991.98px) {
    // Menú principal en móviles
    .site-navbar__menu {
        padding-top: 1rem;
    }
    
    // Items de ancho completo
    .site-navbar__item {
        width: 100%;
    }
    
    // Botones de ancho completo
    .site-navbar__btn {
        width: 100%;
    }
}
```

### Elementos que se Ocultan en Móvil

```scss
// Nombre del usuario (solo icono visible)
.site-navbar__profile-name {
    @media (max-width: 768px) {
        display: none;
    }
}

// Texto de marca (solo logo visible)
.brand-text {
    @media (max-width: 576px) {
        display: none;
    }
}
```

---

## 🛠️ Guía de Modificación

### ¿Cómo Cambiar los Colores?

**Archivo:** `resources/sass/_variables.scss`

```scss
// Cambiar el color del navbar
$pp-palette: (
    'coffee-mid': #6F4E37,  // ← Cambiar este color
    'honey': #F4C430,        // ← Color hover
    'terracotta': #D2691E,   // ← Color activo
);
```

**Después de cambiar:**
```bash
npm run build
```

### ¿Cómo Agregar un Nuevo Menú?

**Archivo:** `resources/views/partials/navbar.blade.php`

**Ubicación:** Línea ~10

```php
$navItems = [
    // ... menús existentes ...
    [
        'label' => 'Nuevo Menú',  // ← Nombre del menú
        'route' => 'nuevo.index',  // ← Ruta principal
        'items' => [
            ['label' => 'Submenú 1', 'route' => 'nuevo.sub1'],
            ['label' => 'Submenú 2', 'route' => 'nuevo.sub2'],
        ],
    ],
];
```

**No olvides definir las rutas en `routes/web.php`:**
```php
Route::get('/nuevo', [NuevoController::class, 'index'])->name('nuevo.index');
Route::get('/nuevo/sub1', [NuevoController::class, 'sub1'])->name('nuevo.sub1');
```

### ¿Cómo Cambiar el Logo?

**Opción 1: Reemplazar la imagen**
```
Reemplazar: public/images/brand/patitas-logo.jpg
Mantener el mismo nombre de archivo
```

**Opción 2: Cambiar la ruta**
```php
// En navbar.blade.php, línea ~66
<img src="{{ asset('images/brand/mi-nuevo-logo.jpg') }}" ...>
```

### ¿Cómo Modificar el Tamaño de los Botones?

**Archivo:** `resources/sass/components/_navbar.scss`

**Buscar la sección:** `MENÚ DE NAVEGACIÓN PRINCIPAL`

```scss
.site-navbar__link {
    /* Cambiar el tamaño de fuente */
    font-size: 0.95rem;  // ← Modificar aquí
    
    /* Cambiar el padding (tamaño del botón) */
    padding: 0.5rem 1rem !important;  // ← Modificar aquí
    
    /* Cambiar el radio de los bordes */
    border-radius: 50px;  // ← Modificar aquí
}
```

### ¿Cómo Cambiar el Comportamiento del Hover?

**Archivo:** `resources/sass/components/_navbar.scss`

**Buscar:** Línea ~160

```scss
.site-navbar__link:hover {
    /* Cambiar color de fondo */
    background-color: var(--pp-honey);  // ← Modificar aquí
    
    /* Cambiar color del texto */
    color: var(--pp-coffee-dark) !important;  // ← Modificar aquí
    
    /* Cambiar el efecto de elevación */
    transform: translateY(-2px);  // ← Modificar aquí
}
```

### ¿Cómo Agregar una Opción al Perfil?

**Archivo:** `resources/views/partials/navbar.blade.php`

**Buscar:** Línea ~180 (dentro del dropdown de perfil)

```php
{{-- Agregar nueva opción --}}
<li>
    <a class="dropdown-item site-navbar__profile-item" 
       href="{{ route('profile.settings') }}">
        <svg>...</svg>  {{-- Agregar icono --}}
        Configuración
    </a>
</li>
```

---

## ⚠️ Solución de Problemas

### Problema 1: El navbar no se muestra

**Solución:**
```bash
# Verifica que el layout incluya el navbar
# En resources/views/layouts/app.blade.php debe existir:
@include('partials.navbar')

# Si no existe, agrégalo después de <body>
```

### Problema 2: Los estilos no se aplican

**Solución:**
```bash
# Compila los assets
npm run build

# O en modo desarrollo
npm run dev

# Limpia caché de Laravel
php artisan view:clear
php artisan config:clear
```

### Problema 3: Los dropdowns no se despliegan

**Solución:**
```bash
# Verifica que Bootstrap JavaScript esté cargado
# En resources/js/app.js debe existir:
import 'bootstrap';

# Recompila
npm run build
```

### Problema 4: El estado activo no funciona

**Solución:**
```php
// Verifica que las rutas tengan nombres definidos
Route::get('/explorar', [...])->name('explorar');  // ← Importante

// Verifica que el helper isActive esté en el navbar
$isActive = function($route) {
    return request()->routeIs($route) || request()->routeIs($route . '.*');
};
```

### Problema 5: El navbar se ve mal en móvil

**Solución:**
```html
<!-- Verifica que exista el meta viewport en layouts/app.blade.php -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Verifica que Bootstrap CSS esté cargado -->
@vite(['resources/sass/app.scss', 'resources/js/app.js'])
```

---

## 📝 Checklist de Implementación

### Para Desarrolladores:

- [ ] El archivo `partials/navbar.blade.php` está creado
- [ ] El navbar está incluido en `layouts/app.blade.php`
- [ ] Los estilos están en `sass/components/_navbar.scss`
- [ ] Todas las rutas están definidas en `routes/web.php`
- [ ] Los assets están compilados (`npm run build`)
- [ ] El navbar muestra botones diferentes según autenticación
- [ ] Los estados activos funcionan correctamente
- [ ] Los dropdowns se despliegan con hover
- [ ] El dropdown de perfil funciona
- [ ] El diseño es responsive en móviles
- [ ] Los comentarios CSS están presentes

### Para Testing:

- [ ] Probar navbar como usuario guest
- [ ] Probar navbar como usuario autenticado
- [ ] Probar todos los menús desplegables
- [ ] Probar el dropdown de perfil
- [ ] Probar en diferentes tamaños de pantalla
- [ ] Probar navegación por teclado (accesibilidad)
- [ ] Verificar que los estados activos funcionan
- [ ] Verificar que los colores tienen buen contraste

---

## 🎓 Conceptos Clave del Sistema

### MVC (Modelo-Vista-Controlador)
- **Modelo:** Datos del usuario (User.php)
- **Vista:** Componente navbar (navbar.blade.php)
- **Controlador:** Rutas y lógica (web.php)

### DRY (Don't Repeat Yourself)
- Un solo componente navbar
- Se reutiliza en todas las vistas
- Se modifica una vez, se actualiza en todas partes

### Responsive Design
- Bootstrap 5 para grillas y componentes
- Media queries para adaptaciones
- Mobile-first approach

### Accesibilidad
- ARIA labels y roles
- Navegación por teclado
- Contraste de colores WCAG AA

---

## 📞 Contacto y Soporte

**¿Preguntas sobre el navbar?**  
Contacta al equipo de desarrollo: ing.developer.patitas@gmail.com

**Documentación adicional:**
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.3/)
- [Laravel Blade Docs](https://laravel.com/docs/12.x/blade)
- [Sass Documentation](https://sass-lang.com/documentation/)

---

**Última actualización:** 4 de febrero de 2026  
**Versión del navbar:** 2.0  
**Mantenedor:** Equipo PatitasPerdidas

