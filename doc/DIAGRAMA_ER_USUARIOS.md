# Diagrama de Entidad-Relación - Módulo de Usuarios

## Diagrama ER en Mermaid

```mermaid
erDiagram
    usuarios ||--o| perfiles_comerciales : "tiene_uno"
    usuarios ||--o{ perfiles_comerciales : "verifica"

    usuarios {
        bigint id_usuario PK
        string nombres
        string apellidos
        string telefono
        string correo_electronico UK
        string contrasena
        string id_google UK
        string id_facebook UK
        string proveedor
        string proveedor_id
        text proveedor_token
        string foto_perfil
        string avatar_url
        timestamp correo_verificado_en
        timestamp ultimo_acceso
        string remember_token
        boolean terminos_aceptados
        timestamp terminos_aceptados_en
        boolean acepto_privacidad
        timestamp fecha_aceptacion_privacidad
        enum tipo_usuario "normal|comercial|administrador"
        enum estado "activo|suspendido|inactivo"
        text biografia
        timestamp suspendido_en
        text razon_suspension
        timestamp fecha_registro
        timestamp fecha_actualizacion
        timestamp eliminado_en
    }

    perfiles_comerciales {
        bigint id PK
        bigint usuario_id FK
        string nombre_comercial
        enum tipo_negocio "veterinaria|tienda_mascotas|refugio|paseador|hotel_guarderia|estetica_canina|adiestramiento|otro"
        string rfc_ruc_nit
        string telefono_negocio
        string email_negocio
        text descripcion_negocio
        string logo_negocio
        text direccion_completa
        string ciudad
        string estado
        string pais
        decimal latitud
        decimal longitud
        json horarios_atencion
        string facebook_url
        string instagram_url
        string sitio_web
        string whatsapp
        boolean esta_verificado
        timestamp fecha_verificacion
        bigint verificado_por FK
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    tokens_restablecimiento_contrasena {
        string correo_electronico PK
        string token
        timestamp creado_en
    }
```

## Descripción de Relaciones

### 1. usuarios ↔ perfiles_comerciales
- **Tipo:** Uno a Uno (1:1)
- **Descripción:** Un usuario puede tener un perfil comercial cuando su `tipo_usuario` es 'comercial'
- **Foreign Key:** `perfiles_comerciales.usuario_id` → `usuarios.id_usuario`
- **Cascada:** Al eliminar un usuario, se elimina su perfil comercial

### 2. usuarios ↔ perfiles_comerciales (verificador)
- **Tipo:** Uno a Muchos (1:N)
- **Descripción:** Un administrador puede verificar múltiples perfiles comerciales
- **Foreign Key:** `perfiles_comerciales.verificado_por` → `usuarios.id_usuario`
- **Cascada:** Al eliminar el admin, el campo `verificado_por` se establece en NULL

## Índices Importantes

### Tabla: usuarios
- `correo_electronico` - Único, para login
- `id_google` - Único, para OAuth Google
- `id_facebook` - Único, para OAuth Facebook
- `(correo_electronico, proveedor)` - Compuesto, para búsqueda de autenticación
- `tipo_usuario` - Para filtrar por rol
- `estado` - Para filtrar usuarios activos/suspendidos
- `proveedor` - Para estadísticas de OAuth
- `eliminado_en` - Para soft deletes

### Tabla: perfiles_comerciales
- `usuario_id` - Único, relación 1:1
- `tipo_negocio` - Para filtrar por categoría
- `esta_verificado` - Para mostrar solo negocios aprobados
- `(latitud, longitud)` - Para búsquedas geoespaciales
- `ciudad` - Para filtrar por ubicación

## Enums Definidos

### UserRole (tipo_usuario)
- `normal` (usuario) - Puede reportar mascotas
- `comercial` - Puede publicar productos/servicios
- `administrador` (admin) - Control total

### UserStatus (estado)
- `activo` - Cuenta activa
- `suspendido` - Suspendido por admin
- `inactivo` - Usuario desactivó su cuenta

### AuthProvider (proveedor)
- `local` - Registro con email/contraseña
- `google` - OAuth con Google
- `facebook` - OAuth con Facebook

### BusinessType (tipo_negocio)
- `veterinaria`
- `tienda_mascotas`
- `refugio`
- `paseador`
- `hotel_guarderia`
- `estetica_canina`
- `adiestramiento`
- `otro`

## Campos JSON

### horarios_atencion
Estructura esperada:
```json
{
  "lunes": "09:00-18:00",
  "martes": "09:00-18:00",
  "miércoles": "09:00-18:00",
  "jueves": "09:00-18:00",
  "viernes": "09:00-20:00",
  "sábado": "10:00-14:00",
  "domingo": "cerrado"
}
```

## Consideraciones de Seguridad

1. **Contraseñas:** Hasheadas con Bcrypt/Argon2
2. **Soft Deletes:** Los usuarios nunca se eliminan físicamente
3. **Email Verificación:** Campo `correo_verificado_en` para seguridad
4. **Tokens OAuth:** Almacenados en `proveedor_token`
5. **Verificación de Negocios:** Los admin aprueban negocios antes de publicarlos

## Privacidad y Cumplimiento

✅ Campos de consentimiento:
- `terminos_aceptados` + `terminos_aceptados_en`
- `acepto_privacidad` + `fecha_aceptacion_privacidad`

✅ Trazabilidad:
- `ultimo_acceso` - Última vez que ingresó
- `fecha_registro` - Cuándo se registró
- `fecha_actualizacion` - Última modificación

✅ Derecho al olvido:
- Soft deletes con `eliminado_en`
- Mantiene integridad referencial
