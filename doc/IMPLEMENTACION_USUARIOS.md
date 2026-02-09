# ✅ Módulo de Usuarios - Implementación Completa

## 📦 Archivos Creados

### Enums (app/Enums/)
1. **UserRole.php** - Roles de usuario
2. **UserStatus.php** - Estados de cuenta
3. **AuthProvider.php** - Proveedores de autenticación
4. **BusinessType.php** - Tipos de negocio

### Migraciones (database/migrations/)
1. **2026_02_09_001417_completar_campos_autenticacion_usuarios.php**
   - Agrega campos de OAuth (proveedor, proveedor_id, proveedor_token)
   - Agrega estado de cuenta
   - Agrega privacidad (acepto_privacidad, fecha_aceptacion_privacidad)
   - Agrega ultimo_acceso

2. **2026_02_09_001424_crear_tabla_perfiles_comerciales.php**
   - Crea tabla completa para perfiles comerciales
   - Incluye geolocalización (latitud, longitud)
   - Horarios en formato JSON
   - Verificación por administrador

### Modelos (app/Models/)
1. **Usuario.php** - Actualizado con:
   - Relación hasOne con PerfilComercial
   - Casts para Enums (proveedor, estado)
   - Métodos helper (estaActivo, usaOAuth, etc.)

2. **PerfilComercial.php** - Nuevo modelo con:
   - Relaciones con Usuario (dueño y verificador)
   - Scopes (verificados, tipaNegocio, cercaDe)
   - Métodos helper (verificar, estaAbiertoHoy, etc.)
   - Cálculo de distancia geográfica

### Documentación (doc/)
1. **DIAGRAMA_ER_USUARIOS.md** - Diagrama completo en Mermaid con toda la estructura

---

## 🗄️ Estructura de Base de Datos

### Tabla: usuarios
```sql
Campos nuevos agregados:
- estado (activo, suspendido, inactivo)
- proveedor (local, google, facebook)
- proveedor_id
- proveedor_token
- acepto_privacidad
- fecha_aceptacion_privacidad
- ultimo_acceso

Campos existentes mantenidos:
- id_usuario (PK)
- nombres, apellidos, telefono
- correo_electronico
- contrasena
- id_google, id_facebook
- foto_perfil, avatar_url
- terminos_aceptados, terminos_aceptados_en
- tipo_usuario (normal, comercial, administrador)
- biografia
- suspendido_en, razon_suspension
- eliminado_en
```

### Tabla: perfiles_comerciales (NUEVA)
```sql
- id (PK)
- usuario_id (FK → usuarios.id_usuario)
- nombre_comercial
- tipo_negocio (veterinaria, tienda_mascotas, etc.)
- rfc_ruc_nit
- telefono_negocio, email_negocio
- descripcion_negocio, logo_negocio
- direccion_completa, ciudad, estado, pais
- latitud, longitud (para geolocalización)
- horarios_atencion (JSON)
- facebook_url, instagram_url, sitio_web, whatsapp
- esta_verificado, fecha_verificacion
- verificado_por (FK → usuarios.id_usuario)
- created_at, updated_at, deleted_at
```

---

## 🎯 Flujos Implementados

### 1. Registro de Usuario Normal
```php
$usuario = Usuario::create([
    'nombres' => 'Juan',
    'apellidos' => 'Pérez',
    'correo_electronico' => 'juan@example.com',
    'contrasena' => 'password', // Se hashea automáticamente
    'telefono' => '555-1234',
    'tipo_usuario' => 'normal',
    'estado' => UserStatus::Activo,
    'proveedor' => AuthProvider::Local,
    'terminos_aceptados' => true,
    'terminos_aceptados_en' => now(),
    'acepto_privacidad' => true,
    'fecha_aceptacion_privacidad' => now(),
]);
```

### 2. Registro con OAuth (Google/Facebook)
```php
$usuario = Usuario::create([
    'nombres' => 'María',
    'apellidos' => 'González',
    'correo_electronico' => 'maria@gmail.com',
    'proveedor' => AuthProvider::Google,
    'proveedor_id' => '1234567890',
    'proveedor_token' => 'google_access_token',
    'tipo_usuario' => 'normal',
    'estado' => UserStatus::Activo,
    'terminos_aceptados' => true,
    'terminos_aceptados_en' => now(),
]);
```

### 3. Upgrade a Usuario Comercial
```php
// 1. Cambiar el tipo de usuario
$usuario->convertirAComercial();

// 2. Crear perfil comercial
$perfil = $usuario->perfilComercial()->create([
    'nombre_comercial' => 'Veterinaria San Francisco',
    'tipo_negocio' => BusinessType::Veterinaria,
    'telefono_negocio' => '555-5678',
    'email_negocio' => 'contacto@vetsf.com',
    'descripcion_negocio' => 'Clínica veterinaria con 15 años de experiencia',
    'direccion_completa' => 'Av. Principal #123, Col. Centro',
    'ciudad' => 'Ciudad de México',
    'estado' => 'CDMX',
    'latitud' => 19.4326,
    'longitud' => -99.1332,
    'horarios_atencion' => [
        'lunes' => '09:00-18:00',
        'martes' => '09:00-18:00',
        'miércoles' => '09:00-18:00',
        'jueves' => '09:00-18:00',
        'viernes' => '09:00-18:00',
        'sábado' => '10:00-14:00',
        'domingo' => 'cerrado',
    ],
    'whatsapp' => '5215551234567',
]);
```

### 4. Verificación por Administrador
```php
// Admin obtiene el perfil pendiente
$perfil = PerfilComercial::where('esta_verificado', false)->first();

// Admin verifica el negocio
$perfil->verificar(auth()->user()->id_usuario);

// O rechaza
$perfil->rechazarVerificacion();
```

### 5. Búsqueda de Negocios Cercanos
```php
// Buscar veterinarias en un radio de 5km
$negocios = PerfilComercial::query()
    ->verificados()
    ->tipoNegocio(BusinessType::Veterinaria)
    ->cercaDe($latitud, $longitud, $radiusKm = 5)
    ->get();

foreach ($negocios as $negocio) {
    echo "{$negocio->nombre_comercial} - {$negocio->distancia_km} km";
}
```

---

## 🔐 Seguridad Implementada

✅ **Contraseñas hasheadas** automáticamente con Argon2  
✅ **Soft Deletes** - No se elimina físicamente  
✅ **Email verification** con campo `correo_verificado_en`  
✅ **OAuth seguro** con tokens almacenados  
✅ **Verificación de negocios** por administrador  
✅ **Trazabilidad** con timestamps y usuario verificador  

---

## 📱 Privacidad y Cumplimiento

✅ **Términos y Condiciones** con fecha de aceptación  
✅ **Política de Privacidad** con fecha de aceptación  
✅ **Último acceso** registrado  
✅ **Soft Delete** para derecho al olvido  

---

## 🚀 Siguientes Pasos Recomendados

### 1. Crear Factory y Seeder
```bash
php artisan make:factory PerfilComercialFactory
php artisan make:seeder UsuariosSeeder
```

### 2. Implementar Laravel Socialite
```bash
composer require laravel/socialite
```

### 3. Crear Controllers
```bash
php artisan make:controller Auth/RegistroController
php artisan make:controller Business/PerfilController
php artisan make:controller Admin/VerificacionController
```

### 4. Crear Form Requests
```bash
php artisan make:request RegistroUsuarioRequest
php artisan make:request CrearPerfilComercialRequest
```

### 5. Agregar Middleware
```bash
php artisan make:middleware EnsureUserIsComercial
php artisan make:middleware EnsureBusinessIsVerified
```

---

## 🧪 Testing

Para probar la estructura en Tinker:
```bash
php artisan tinker

# Crear usuario de prueba
$user = Usuario::factory()->create();

# Crear perfil comercial
$perfil = PerfilComercial::factory()->create(['usuario_id' => $user->id_usuario]);

# Verificar relaciones
$user->perfilComercial;
$perfil->usuario;
```

---

## 📊 Índices Creados para Optimización

- `usuarios.correo_electronico` (único)
- `usuarios.estado`
- `usuarios.proveedor`
- `usuarios.correo_electronico + proveedor` (compuesto)
- `perfiles_comerciales.usuario_id` (único)
- `perfiles_comerciales.tipo_negocio`
- `perfiles_comerciales.esta_verificado`
- `perfiles_comerciales.latitud + longitud` (para búsquedas geo)
- `perfiles_comerciales.ciudad`

---

## 📝 Notas Importantes

1. **OAuth**: Los campos `id_google` e `id_facebook` existentes se mantienen por compatibilidad, pero el nuevo sistema usa `proveedor`, `proveedor_id` y `proveedor_token`.

2. **Geolocalización**: La búsqueda geográfica usa la fórmula Haversine para calcular distancias precisas en kilómetros.

3. **Horarios**: Se almacenan en JSON para flexibilidad. El modelo incluye métodos helper para verificar si está abierto.

4. **Verificación**: Los negocios deben ser verificados por un administrador antes de aparecer públicamente.

5. **Soft Deletes**: Tanto usuarios como perfiles comerciales usan eliminación lógica para mantener integridad referencial.

---

¡El módulo de usuarios está completo y listo para usar! 🎉
