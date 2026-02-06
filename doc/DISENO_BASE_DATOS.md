# Diseño de Base de Datos - PatitasPerdidas

**Versión:** 1.0  
**Fecha:** 6 de febrero de 2026  
**Normalización:** 3NF (Tercera Forma Normal)  
**Motor:** SQLite (desarrollo) / MySQL (producción)

---

## 📋 Índice

1. [Decisiones de Diseño](#decisiones-de-diseño)
2. [Diagrama Relacional](#diagrama-relacional)
3. [Tablas del Sistema](#tablas-del-sistema)
4. [Tablas de Usuario](#tablas-de-usuario)
5. [Tablas de Reportes](#tablas-de-reportes)
6. [Tablas de Catálogo](#tablas-de-catálogo)
7. [Índices y Optimizaciones](#índices-y-optimizaciones)
8. [Queries Comunes](#queries-comunes)

---

## 🎯 Decisiones de Diseño

### 1. ¿Mascotas separadas o dentro de Reportes?

**DECISIÓN: Tabla MASCOTAS separada + Tabla REPORTES** ✅

**Justificación:**
- Los usuarios pueden **registrar sus mascotas ANTES** de que se pierdan
- Cuando se pierde: 1 click "Reportar perdida" (no llenar todo de nuevo)
- Permite gestionar estados: perdido → encontrado → en adopción
- Historial completo: avistamientos, reportes múltiples, timeline
- Soporta AMBOS casos:
  * **Mascota registrada**: Usuario tiene perfil permanente
  * **Reporte anónimo**: Alguien encontró una mascota (sin perfil previo)

**Flujo de usuario:**
```
CASO 1 - Con mascota registrada:
Usuario → Registra mascota (perfil completo)
       → Se pierde → Click "Reportar perdida" 
       → Solo llena: ubicación, fecha, circunstancias
       → Otros reportan avistamientos
       → Actualiza estado: "Encontrada" / "En adopción"

CASO 2 - Sin mascota registrada (anónimo):
Usuario → "Encontré una mascota"
       → Llena formulario completo (sin perfil previo)
       → Sistema crea reporte sin vincular a mascota registrada
```

**Estructura:**
```
mascotas (perfil permanente)
  ├── fotos_mascotas
  ├── caracteristicas_mascotas
  └── reportes (eventos: perdido, encontrado, adopción)
       └── avistamientos (otros usuarios reportan ver la mascota)
```

---

### 2. ¿OAuth en tablas separadas o misma tabla usuarios?

**DECISIÓN: Campos en tabla usuarios** ✅

**Justificación:**
- Es el enfoque estándar de Laravel Breeze/Jetstream
- Más eficiente (1 query vs JOIN)
- Simplifica autenticación
- Campos nullable por si usan email/contraseña

**Campos OAuth:**
```sql
id_google (unique, nullable)
id_facebook (unique, nullable)
avatar_url (para foto OAuth)
```

---

### 3. ¿Tablas de sistema (cache, sessions, jobs) son necesarias?

**RESPUESTA: SÍ, son necesarias** ✅

| Tabla | Función | Eliminar? |
|-------|---------|-----------|
| `cache` | Cache de aplicación | ❌ NO - Mejora performance |
| `cache_locks` | Locks atómicos | ❌ NO - Evita race conditions |
| `sesiones` | Gestión de sesiones | ❌ NO - Requerido para auth |
| `jobs` | Cola de trabajos async | ❌ NO - Para emails, notif |
| `job_batches` | Procesos por lotes | ❌ NO - Para reports masivos |
| `failed_jobs` | Debug de fallos | ❌ NO - Debugging esencial |

**Conclusión:** Mantener todas, son infraestructura Laravel.

---

## 🗂️ Diagrama Relacional

```
┌─────────────────┐
│    usuarios     │
└────────┬────────┘
         │ 1
         │
         │ N
┌────────┴────────┐              ┌──────────────┐
│    mascotas     │◄─────┐       │  especies    │
└────────┬────────┘      │       │  (catálogo)  │
         │ 1             │       └──────────────┘
         │               │ N              ▲
         │          (favoritos)           │ N:1
         │               │                │
         ├── 1:N ──► fotos_mascotas      │
         │                                │
         ├── 1:N ──► caracteristicas_mascotas
         │                                │
         │ 1                              │
         │                         ┌──────┴──────┐
         │ N                       │    razas    │
┌────────┴────────┐                │  (catálogo) │
│    reportes     │                └─────────────┘
│ (perdido/       │                       ▲
│  encontrado/    │                       │
│  adopción)      │                       │ N:1
└────────┬────────┘                       │
         │ 1                              │
         │                         ┌──────┴──────┐
         │ N                       │   colores   │
┌────────┴────────┐                │  (catálogo) │
│  avistamientos  │                └─────────────┘
│  (otros ven     │                       ▲
│   la mascota)   │                       │
└─────────────────┘                       │ N:1
                                          │
                                   ┌──────┴──────┐
                                   │   tamaños   │
                                   │  (catálogo) │
                                   └─────────────┘

┌──────────────────┐
│  notificaciones  │
└──────────────────┘
         │ N:1
         └────► usuarios
```

**Relaciones clave:**
- Usuario → Mascotas (1:N): Un usuario puede registrar varias mascotas
- Mascota → Reportes (1:N): Una mascota puede tener múltiples reportes (perdido, encontrado, etc)
- Reporte → Avistamientos (1:N): Múltiples personas pueden reportar haber visto la mascota
- Reportes sin mascota: Permitido para casos anónimos (alguien encontró una mascota no registrada)

---

## 📊 Tablas del Sistema (No Modificar)

Estas tablas son gestionadas automáticamente por Laravel:

### ✅ `cache`
```sql
CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY,
    value MEDIUMTEXT NOT NULL,
    expiration INTEGER NOT NULL
);
```

### ✅ `cache_locks`
### ✅ `sesiones` 
### ✅ `jobs`
### ✅ `job_batches`
### ✅ `failed_jobs`
### ✅ `tokens_restablecimiento_contrasena`

**Acción:** Mantener todas sin cambios.

---

## 👤 Tablas de Usuario

### 1. `usuarios` (Principal)

```sql
CREATE TABLE usuarios (
    -- Identificador
    id_usuario BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    -- Información personal
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NULL,
    telefono VARCHAR(15) NULL,
    correo_electronico VARCHAR(150) UNIQUE NOT NULL,
    
    -- Autenticación
    contrasena VARCHAR(255) NULL,  -- Nullable por OAuth
    correo_verificado_en TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    
    -- OAuth
    id_google VARCHAR(50) UNIQUE NULL,
    id_facebook VARCHAR(50) UNIQUE NULL,
    avatar_url VARCHAR(500) NULL,  -- URL avatar OAuth
    
    -- Perfil adicional
    foto_perfil VARCHAR(255) NULL,  -- Foto local subida
    biografia TEXT NULL,
    ciudad VARCHAR(100) NULL,
    estado VARCHAR(50) NULL,
    codigo_postal VARCHAR(10) NULL,
    
    -- Tipo de usuario
    tipo_usuario ENUM('individual', 'empresa') DEFAULT 'individual',
    
    -- Preferencias
    perfil_publico BOOLEAN DEFAULT TRUE,
    mostrar_telefono BOOLEAN DEFAULT FALSE,
    notif_email BOOLEAN DEFAULT TRUE,
    notif_sms BOOLEAN DEFAULT FALSE,
    notif_push BOOLEAN DEFAULT TRUE,
    
    -- Control de cuenta
    suspendido_en TIMESTAMP NULL,
    razon_suspension TEXT NULL,
    eliminado_en TIMESTAMP NULL,  -- Soft delete
    
    -- Auditoría
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ultima_sesion TIMESTAMP NULL,
    
    -- Índices
    INDEX idx_correo (correo_electronico),
    INDEX idx_nombres (nombres, apellidos),
    INDEX idx_tipo (tipo_usuario),
    INDEX idx_ciudad_estado (ciudad, estado)
);
```

**Validaciones PHP:**
```php
// Al registrar
'nombres' => 'required|string|max:100',
'apellidos' => 'nullable|string|max:100',
'telefono' => 'nullable|string|max:15|regex:/^[0-9+\-\s()]+$/',
'correo_electronico' => 'required|email|max:150|unique:usuarios',
'contrasena' => 'required|min:8|confirmed',  // Solo si no es OAuth
```

---

## 🐾 Tablas de Mascotas y Reportes

### 2. `mascotas` (Perfil Permanente)

```sql
CREATE TABLE mascotas (
    -- Identificador
    id_mascota BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    -- Dueño
    id_usuario BIGINT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    
    -- Información básica
    nombre VARCHAR(100) NOT NULL,
    id_especie BIGINT NOT NULL,
    FOREIGN KEY (id_especie) REFERENCES especies(id_especie),
    id_raza BIGINT NULL,
    FOREIGN KEY (id_raza) REFERENCES razas(id_raza),
    genero ENUM('macho', 'hembra', 'desconocido') DEFAULT 'desconocido',
    fecha_nacimiento DATE NULL,
    edad_aproximada VARCHAR(50) NULL,  -- "2 años", "cachorro" (si no sabe fecha exacta)
    
    -- Características físicas
    id_tamanio BIGINT NOT NULL,
    FOREIGN KEY (id_tamanio) REFERENCES tamanios(id_tamanio),
    id_color_primario BIGINT NOT NULL,
    FOREIGN KEY (id_color_primario) REFERENCES colores(id_color),
    id_color_secundario BIGINT NULL,
    FOREIGN KEY (id_color_secundario) REFERENCES colores(id_color),
    peso_kg DECIMAL(5, 2) NULL,
    
    -- Descripción
    descripcion TEXT NULL,
    senias_particulares TEXT NULL,  -- Cicatrices, manchas especiales, etc
    
    -- Salud
    esterilizado BOOLEAN NULL,
    vacunado BOOLEAN NULL,
    ultima_vacuna DATE NULL,
    enfermedades_cronicas TEXT NULL,
    alergias TEXT NULL,
    medicamentos_actuales TEXT NULL,
    veterinario_nombre VARCHAR(150) NULL,
    veterinario_telefono VARCHAR(15) NULL,
    
    -- Identificación
    tiene_microchip BOOLEAN DEFAULT FALSE,
    numero_microchip VARCHAR(50) NULL,
    tiene_placa BOOLEAN DEFAULT FALSE,
    texto_placa VARCHAR(255) NULL,
    tatuaje VARCHAR(100) NULL,
    
    -- Comportamiento
    temperamento TEXT NULL,  -- "amigable", "tímido", "agresivo con extraños"
    responde_a VARCHAR(255) NULL,  -- Comandos o apodos que reconoce
    miedos TEXT NULL,  -- "Truenos", "fuegos artificiales"
    habitos TEXT NULL,  -- "Sale a correr todas las mañanas"
    
    -- Estado actual
    estado_actual ENUM('en_casa', 'perdido', 'encontrado', 'fallecido', 'en_adopcion') DEFAULT 'en_casa',
    fecha_cambio_estado TIMESTAMP NULL,
    
    -- Visibilidad
    perfil_publico BOOLEAN DEFAULT FALSE,  -- Si otros pueden ver el perfil completo
    
    -- Auditoría
    registrado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    eliminado_en TIMESTAMP NULL,  -- Soft delete
    
    -- Índices
    INDEX idx_usuario (id_usuario),
    INDEX idx_estado (estado_actual),
    INDEX idx_especie (id_especie),
    INDEX idx_microchip (numero_microchip),
    FULLTEXT INDEX idx_busqueda (nombre, descripcion, senias_particulares)
);
```

**Validaciones PHP:**
```php
'nombre' => 'required|string|max:100',
'id_especie' => 'required|exists:especies,id_especie',
'id_raza' => 'nullable|exists:razas,id_raza',
'genero' => 'in:macho,hembra,desconocido',
'numero_microchip' => 'nullable|string|max:50|unique:mascotas',
```

---

### 3. `fotos_mascotas`

```sql
CREATE TABLE fotos_mascotas (
    id_foto BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_mascota BIGINT NOT NULL,
    FOREIGN KEY (id_mascota) REFERENCES mascotas(id_mascota) ON DELETE CASCADE,
    
    -- Archivo
    ruta_archivo VARCHAR(500) NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    tipo_mime VARCHAR(100) NOT NULL,
    tamanio_bytes INTEGER NOT NULL,
    
    -- Metadata
    es_principal BOOLEAN DEFAULT FALSE,
    orden TINYINT DEFAULT 0,
    descripcion VARCHAR(255) NULL,
    fecha_foto DATE NULL,  -- Cuándo se tomó la foto
    
    -- Auditoría
    subida_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_mascota (id_mascota),
    INDEX idx_principal (id_mascota, es_principal)
);
```

---

### 4. `caracteristicas_mascotas`

```sql
CREATE TABLE caracteristicas_mascotas (
    id_caracteristica BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_mascota BIGINT NOT NULL,
    FOREIGN KEY (id_mascota) REFERENCES mascotas(id_mascota) ON DELETE CASCADE,
    
    -- Categorías
    categoria ENUM('fisica', 'comportamiento', 'medica', 'identificacion', 'personalizada') NOT NULL,
    
    -- Dato
    clave VARCHAR(100) NOT NULL,
    valor TEXT NOT NULL,
    
    INDEX idx_mascota (id_mascota),
    INDEX idx_categoria (categoria)
);
```

**Ejemplos:**
```sql
-- Usuario puede agregar campos personalizados
INSERT INTO caracteristicas_mascotas VALUES 
(NULL, 1, 'fisica', 'cola', 'enroscada'),
(NULL, 1, 'comportamiento', 'actividad_favorita', 'nadar'),
(NULL, 1, 'medica', 'alergia_alimento', 'pollo'),
(NULL, 1, 'personalizada', 'juguete_favorito', 'pelota roja');
```

---

### 5. `reportes` (Eventos de Mascotas)

```sql
CREATE TABLE reportes (
    -- Identificador
    id_reporte BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    -- Vinculación (puede ser con mascota registrada O anónima)
    id_mascota BIGINT NULL,  -- NULL si es reporte anónimo
    FOREIGN KEY (id_mascota) REFERENCES mascotas(id_mascota) ON DELETE SET NULL,
    id_usuario BIGINT NOT NULL,  -- Quien hace el reporte
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    
    -- Tipo de reporte
    tipo_reporte ENUM('perdido', 'encontrado', 'avistamiento', 'adopcion', 'fallecido') NOT NULL,
    estado ENUM('activo', 'resuelto', 'cerrado', 'archivado') DEFAULT 'activo',
    
    -- Si es reporte anónimo (sin mascota registrada), guardar info aquí
    -- Campos duplicados de mascotas para casos sin registro previo
    nombre_temporal VARCHAR(100) NULL,
    id_especie BIGINT NULL,
    FOREIGN KEY (id_especie) REFERENCES especies(id_especie),
    id_raza BIGINT NULL,
    FOREIGN KEY (id_raza) REFERENCES razas(id_raza),
    genero_temporal ENUM('macho', 'hembra', 'desconocido') NULL,
    id_tamanio BIGINT NULL,
    FOREIGN KEY (id_tamanio) REFERENCES tamanios(id_tamanio),
    id_color_primario BIGINT NULL,
    FOREIGN KEY (id_color_primario) REFERENCES colores(id_color),
    descripcion_temporal TEXT NULL,
    
    -- Ubicación del evento (donde se perdió/encontró/vio)
    ubicacion_texto VARCHAR(255) NOT NULL,
    direccion_completa TEXT NULL,
    latitud DECIMAL(10, 8) NULL,
    longitud DECIMAL(11, 8) NULL,
    referencias_ubicacion TEXT NULL,  -- "Cerca del parque X"
    
    -- Fecha/hora del suceso
    fecha_suceso DATE NOT NULL,
    hora_aproximada TIME NULL,
    
    -- Detalles del evento
    descripcion TEXT NOT NULL,  -- Qué pasó, circunstancias
    condicion_fisica TEXT NULL,  -- Estado al momento (lesiones, hambre, etc)
    comportamiento_observado TEXT NULL,
    
    -- Información de contacto (puede diferir del usuario que reporta)
    contacto_nombre VARCHAR(100) NULL,
    contacto_telefono VARCHAR(15) NULL,
    contacto_email VARCHAR(150) NULL,
    contacto_whatsapp VARCHAR(15) NULL,
    
    -- Recompensa (solo para tipo 'perdido')
    ofrece_recompensa BOOLEAN DEFAULT FALSE,
    monto_recompensa DECIMAL(10, 2) NULL,
    
    -- Estadísticas
    vistas INTEGER DEFAULT 0,
    compartido INTEGER DEFAULT 0,
    
    -- Visibilidad
    visible BOOLEAN DEFAULT TRUE,
    destacado BOOLEAN DEFAULT FALSE,
    verificado BOOLEAN DEFAULT FALSE,
    
    -- Resolución
    fecha_resolucion TIMESTAMP NULL,
    resuelto_por BIGINT NULL,  -- Usuario que ayudó a resolver
    FOREIGN KEY (resuelto_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL,
    comentarios_resolucion TEXT NULL,
    
    -- Auditoría
    publicado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    eliminado_en TIMESTAMP NULL,
    
    -- Índices
    INDEX idx_mascota (id_mascota),
    INDEX idx_usuario (id_usuario),
    INDEX idx_tipo_estado (tipo_reporte, estado),
    INDEX idx_ubicacion (latitud, longitud),
    INDEX idx_fecha (fecha_suceso),
    INDEX idx_visible (visible, estado),
    
    -- Restricción: Si id_mascota es NULL, campos temporales son obligatorios
    CHECK (
        (id_mascota IS NOT NULL) OR 
        (nombre_temporal IS NOT NULL AND id_especie IS NOT NULL)
    )
);
```

**Lógica de negocio:**

```php
// CASO 1: Usuario con mascota registrada reporta pérdida
$reporte = Reporte::create([
    'id_mascota' => $mascota->id_mascota,  // ✅ Vinculado
    'id_usuario' => auth()->id(),
    'tipo_reporte' => 'perdido',
    'ubicacion_texto' => 'Col. Roma Norte, CDMX',
    'latitud' => 19.4326,
    'longitud' => -99.1332,
    'fecha_suceso' => '2026-02-05',
    'descripcion' => 'Se escapó por la puerta del jardín',
    // No necesita llenar datos de la mascota, ya están en tabla mascotas
]);

// CASO 2: Usuario anónimo encuentra mascota (sin registro previo)
$reporte = Reporte::create([
    'id_mascota' => null,  // ❌ Sin vincular
    'id_usuario' => auth()->id(),
    'tipo_reporte' => 'encontrado',
    'nombre_temporal' => 'Desconocido',
    'id_especie' => 1,  // Perro
    'genero_temporal' => 'macho',
    'id_tamanio' => 3,
    'id_color_primario' => 5,
    'descripcion_temporal' => 'Perro mestizo encontrado en parque',
    'ubicacion_texto' => 'Parque México, CDMX',
    // ... resto de campos
]);
```

---

### 6. `avistamientos`

```sql
CREATE TABLE avistamientos (
    id_avistamiento BIGINT PRIMARY KEY AUTO_INCREMENT,
    
    -- Relación
    id_reporte BIGINT NOT NULL,  -- Reporte original (perdido)
    FOREIGN KEY (id_reporte) REFERENCES reportes(id_reporte) ON DELETE CASCADE,
    id_usuario BIGINT NOT NULL,  -- Quien reporta el avistamiento
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    
    -- Ubicación del avistamiento
    ubicacion_texto VARCHAR(255) NOT NULL,
    latitud DECIMAL(10, 8) NULL,
    longitud DECIMAL(11, 8) NULL,
    
    -- Fecha/hora
    fecha_avistamiento DATE NOT NULL,
    hora_aproximada TIME NULL,
    
    -- Descripción
    descripcion TEXT NOT NULL,
    condicion_observada VARCHAR(255) NULL,  -- "Se veía bien", "Cojeaba"
    
    -- Fotos del avistamiento
    fotos JSON NULL,  -- Array de rutas: ["path1.jpg", "path2.jpg"]
    
    -- Validación
    verificado BOOLEAN DEFAULT FALSE,
    verificado_por BIGINT NULL,  -- Admin o dueño
    FOREIGN KEY (verificado_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL,
    
    -- Auditoría
    reportado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Índices
    INDEX idx_reporte (id_reporte),
    INDEX idx_usuario (id_usuario),
    INDEX idx_ubicacion (latitud, longitud),
    INDEX idx_fecha (fecha_avistamiento)
);
```

**Uso:**
```php
// Usuario ve mascota perdida y reporta avistamiento
Avistamiento::create([
    'id_reporte' => $reportePerdido->id_reporte,
    'id_usuario' => auth()->id(),
    'ubicacion_texto' => 'Av. Insurgentes Sur 1234',
    'latitud' => 19.3912,
    'longitud' => -99.1702,
    'fecha_avistamiento' => now()->toDateString(),
    'hora_aproximada' => now()->toTimeString(),
    'descripcion' => 'Vi un perro similar cerca del metro',
    'condicion_observada' => 'Se veía bien, corría rápido'
]);

// Dueño recibe notificación automática
```

---

## 📚 Tablas de Catálogo (Normalización)

### 5. `especies`

```sql
CREATE TABLE especies (
    id_especie BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre_especie VARCHAR(50) UNIQUE NOT NULL,
    icono VARCHAR(50) NULL,  -- emoji: 🐕, 🐈, 🐦
    activo BOOLEAN DEFAULT TRUE
);

INSERT INTO especies (nombre_especie, icono) VALUES
('Perro', '🐕'),
('Gato', '🐈'),
('Ave', '🐦'),
('Conejo', '🐰'),
('Otro', '🐾');
```

---

### 6. `razas`

```sql
CREATE TABLE razas (
    id_raza BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_especie BIGINT NOT NULL,
    FOREIGN KEY (id_especie) REFERENCES especies(id_especie),
    nombre_raza VARCHAR(100) NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    
    UNIQUE KEY unique_raza_especie (id_especie, nombre_raza),
    INDEX idx_especie (id_especie)
);

-- Ejemplos para perros
INSERT INTO razas (id_especie, nombre_raza) VALUES
(1, 'Desconocida'),
(1, 'Mestizo'),
(1, 'Chihuahua'),
(1, 'Labrador Retriever'),
(1, 'Golden Retriever'),
(1, 'Pastor Alemán'),
(1, 'Bulldog Francés'),
(1, 'Poodle'),
(1, 'Schnauzer'),
(1, 'Xoloitzcuintle');

-- Ejemplos para gatos
INSERT INTO razas (id_especie, nombre_raza) VALUES
(2, 'Desconocida'),
(2, 'Mestizo'),
(2, 'Persa'),
(2, 'Siamés'),
(2, 'Angora');
```

---

### 7. `colores`

```sql
CREATE TABLE colores (
    id_color BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre_color VARCHAR(50) UNIQUE NOT NULL,
    codigo_hex VARCHAR(7) NULL,  -- Para UI
    activo BOOLEAN DEFAULT TRUE
);

INSERT INTO colores (nombre_color, codigo_hex) VALUES
('Blanco', '#FFFFFF'),
('Negro', '#000000'),
('Café', '#8B4513'),
('Dorado', '#FFD700'),
('Gris', '#808080'),
('Beige', '#F5F5DC'),
('Naranja', '#FFA500'),
('Marrón', '#A52A2A'),
('Crema', '#FFFDD0'),
('Manchado', NULL),
('Atigrado', NULL),
('Tricolor', NULL);
```

---

### 8. `tamanios`

```sql
CREATE TABLE tamanios (
    id_tamanio BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre_tamanio VARCHAR(50) UNIQUE NOT NULL,
    descripcion VARCHAR(255) NULL,
    orden TINYINT DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE
);

INSERT INTO tamanios (nombre_tamanio, descripcion, orden) VALUES
('Muy pequeño', 'Menos de 5 kg (Chihuahua, Yorkshire)', 1),
('Pequeño', '5-10 kg (Pug, Schnauzer mini)', 2),
('Mediano', '10-25 kg (Beagle, Cocker)', 3),
('Grande', '25-45 kg (Labrador, Golden)', 4),
('Muy grande', 'Más de 45 kg (Pastor Alemán, San Bernardo)', 5);
```

---

## 🔔 Tablas de Notificaciones (Fase 2)

### 9. `notificaciones`

```sql
CREATE TABLE notificaciones (
    id_notificacion BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_usuario BIGINT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    
    -- Contenido
    tipo ENUM('comentario', 'avistamiento', 'coincidencia', 'sistema', 'recompensa') NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    mensaje TEXT NOT NULL,
    
    -- Referencia
    id_reporte BIGINT NULL,
    FOREIGN KEY (id_reporte) REFERENCES reportes(id_reporte) ON DELETE CASCADE,
    url VARCHAR(500) NULL,
    
    -- Estado
    leida BOOLEAN DEFAULT FALSE,
    leida_en TIMESTAMP NULL,
    
    -- Auditoría
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_usuario_leida (id_usuario, leida),
    INDEX idx_creada (creada_en)
);
```

---

## 📊 Tablas Adicionales (Fase 3+)

### 10. `favoritos`

```sql
CREATE TABLE favoritos (
    id_usuario BIGINT NOT NULL,
    id_reporte BIGINT NOT NULL,
    guardado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (id_usuario, id_reporte),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_reporte) REFERENCES reportes(id_reporte) ON DELETE CASCADE
);
```

---

## 🔍 Índices y Optimizaciones

### Índices de Búsqueda

```sql
-- Búsqueda geográfica (radio de X km)
CREATE INDEX idx_geo ON reportes(latitud, longitud);

-- Búsqueda por fecha
CREATE INDEX idx_fecha_tipo ON reportes(fecha_suceso, tipo_reporte);

-- Búsqueda full-text
CREATE FULLTEXT INDEX idx_fulltext ON reportes(
    nombre_mascota, 
    descripcion, 
    senias_particulares, 
    ubicacion_texto
);
```

### Query Optimizado: Búsqueda Cercana

```sql
-- Encontrar reportes de perros perdidos en un radio de 5km
SELECT 
    r.*,
    (6371 * acos(
        cos(radians(19.4326)) * 
        cos(radians(r.latitud)) * 
        cos(radians(r.longitud) - radians(-99.1332)) + 
        sin(radians(19.4326)) * 
        sin(radians(r.latitud))
    )) AS distancia_km
FROM reportes r
WHERE r.tipo_reporte = 'perdido'
    AND r.id_especie = 1
    AND r.estado = 'activo'
    AND r.visible = 1
HAVING distancia_km < 5
ORDER BY distancia_km ASC
LIMIT 20;
```

---

## 📈 Estadísticas de Almacenamiento

**Estimación por usuario activo:**

| Tabla | Registros/usuario | Tamaño/registro | Total |
|-------|-------------------|-----------------|-------|
| usuarios | 1 | 2 KB | 2 KB |
| reportes | 2 (promedio) | 5 KB | 10 KB |
| fotos_reportes | 10 | 500 KB* | 5 MB |
| caracteristicas | 5 | 0.5 KB | 2.5 KB |
| notificaciones | 20 | 1 KB | 20 KB |
| **TOTAL** | - | - | **~5 MB** |

*Las fotos se almacenan en filesystem, no en DB

**Para 10,000 usuarios:**
- Base de datos: ~50 MB
- Almacenamiento fotos: ~50 GB
- Total: ~50 GB

---

## ✅ Checklist de Implementación

### Fase 1 - MVP (Actual)
- [x] tabla `usuarios` ✅
- [ ] actualizar `usuarios` (campos perfil) 🔄
- [ ] tabla `especies` 🔄
- [ ] tabla `razas` 🔄
- [ ] tabla `colores` 🔄
- [ ] tabla `tamanios` 🔄
- [ ] **tabla `mascotas`** 🔄 ⭐ NUEVA
- [ ] **tabla `fotos_mascotas`** 🔄 ⭐ NUEVA
- [ ] **tabla `caracteristicas_mascotas`** 🔄 ⭐ NUEVA
- [ ] tabla `reportes` (rediseñada) 🔄
- [ ] **tabla `avistamientos`** 🔄 ⭐ NUEVA

### Fase 2 - Notificaciones
- [ ] tabla `notificaciones`
- [ ] tabla `favoritos`

### Fase 3 - Transacciones
- [ ] tabla `transacciones`
- [ ] tabla `donaciones`
- [ ] tabla `recompensas`

---

## 🚀 Comandos de Migración

```bash
# 1. Catálogos primero (sin dependencias)
php artisan make:migration crear_tablas_catalogos
# Crea: especies, razas, colores, tamanios

# 2. Actualizar usuarios (campos adicionales para perfil)
php artisan make:migration actualizar_tabla_usuarios_perfil

# 3. Mascotas (depende de usuarios + catálogos)
php artisan make:migration crear_tabla_mascotas
php artisan make:migration crear_tabla_fotos_mascotas
php artisan make:migration crear_tabla_caracteristicas_mascotas

# 4. Reportes (depende de mascotas)
php artisan make:migration crear_tabla_reportes
php artisan make:migration crear_tabla_avistamientos

# 5. Seeders para catálogos
php artisan make:seeder EspeciesSeeder
php artisan make:seeder RazasSeeder
php artisan make:seeder ColoresSeeder
php artisan make:seeder TamaniosSeeder

# Ejecutar todo
php artisan migrate --seed

# Rollback si hay error
php artisan migrate:rollback --step=1

# Refrescar (dev only - BORRA TODO)
php artisan migrate:fresh --seed
```

**Orden de ejecución (importante):**
1. ✅ Catálogos (especies, razas, colores, tamaños)
2. ✅ Actualizar usuarios
3. ✅ Mascotas + fotos + características
4. ✅ Reportes
5. ✅ Avistamientos

---

**Diseño aprobado para implementación** ✅  
**Próximo paso:** Crear migraciones
