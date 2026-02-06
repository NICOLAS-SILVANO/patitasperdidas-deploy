# Diagnóstico: Formulario de Editar Perfil

## Cambios Realizados

### 1. Correcciones de Diseño ✅
- ✅ **Gradientes eliminados**: Avatar ahora usa color sólido `var(--pp-primary)`
- ✅ **Alertas con paleta**: Fondos sólidos `cream` con borde izquierdo de color
- ✅ **Cajitas para datos**: Sistema de grid con `.perfil-data-box` para cada campo
- ✅ **Borde del perfil**: Profile toggle ahora tiene `border: 2px solid rgba(255,255,255,0.6)`
- ✅ **Acciones críticas**: Botón peligro usa `terracotta` con hover `coffee-dark`
- ✅ **Assets compilados**: `npm run build` ejecutado correctamente

### 2. Debug del Formulario de Edición

He agregado **logging temporal** al controlador para diagnosticar el problema "editar perfil no funciona":

```php
// En PerfilController@actualizar()
\Log::info('=== ACTUALIZAR PERFIL ===');
\Log::info('Datos recibidos', $request->all());
\Log::info('Datos validados', $validated);
\Log::info('Usuario guardado correctamente');
```

También agregué visualización de todos los errores de validación en el formulario:

```blade
@if($errors->any())
    <div class="perfil-alert perfil-alert--danger">
        <strong>Hay errores en el formulario:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

## Cómo Probar el Formulario

### Paso 1: Iniciar el Servidor
```powershell
php artisan serve
```

### Paso 2: Acceder al Perfil
1. Inicia sesión en la aplicación
2. Ve a `/perfil/editar`
3. Intenta editar cualquier campo
4. Haz clic en "Guardar Cambios"

### Paso 3: Observar Comportamiento

**Si funciona correctamente:**
- Deberías ver mensaje verde: "Perfil actualizado correctamente"
- Serás redirigido a `/perfil` (ver perfil)
- Los cambios se reflejan en la vista

**Si hay errores de validación:**
- Aparecerá caja roja con lista de errores
- Los campos con error tendrán borde rojo
- Mensaje específico debajo de cada campo

**Si no pasa nada:**
- Revisa los logs (ver abajo)
- Revisa la consola del navegador (F12)
- Verifica que el botón no esté deshabilitado

### Paso 4: Revisar Logs

Los logs se guardan en: `storage/logs/laravel.log`

```powershell
# Ver últimas líneas del log
Get-Content storage\logs\laravel.log -Tail 50
```

**Busca estas líneas:**
- `=== ACTUALIZAR PERFIL ===` - Confirma que el método se ejecutó
- `Datos recibidos` - Muestra lo que llegó del formulario
- `Datos validados` - Muestra lo que pasó la validación
- `Usuario guardado correctamente` - Confirma que se guardó

**Si NO ves esas líneas:**
- El formulario no está enviando datos al servidor
- Posible problema: JavaScript bloqueando, CSRF token, ruta incorrecta

**Si ves errores de validación:**
- Revisa qué campo está fallando
- Posible problema: `correo_electronico` unique rule (si el correo ya existe)

## Posibles Problemas y Soluciones

### Problema 1: No se envía el formulario
**Síntomas:** Click en "Guardar" no hace nada

**Solución:**
1. Abre DevTools (F12) → Consola
2. Busca errores de JavaScript
3. Verifica que el botón `type="submit"` esté correcto
4. Revisa que el formulario tenga `action="{{ route('perfil.actualizar') }}"`

### Problema 2: Error 419 (CSRF Token)
**Síntomas:** Página de error al enviar

**Solución:**
- Verifica que el formulario tenga `@csrf`
- Recarga la página e intenta de nuevo
- Revisa que las cookies estén habilitadas

### Problema 3: Error 404 (Not Found)
**Síntomas:** "Ruta no encontrada" al enviar

**Solución:**
```powershell
php artisan route:list --name=perfil
```
Debe mostrar:
- `PUT /perfil` → PerfilController@actualizar

### Problema 4: Correo ya existe
**Síntomas:** Error de validación "El correo ya está en uso"

**Solución:**
- Esto es normal si otro usuario tiene ese correo
- Deja el correo sin cambiar o usa uno único
- El controlador excluye el correo del usuario actual: `unique:usuarios,correo_electronico,{id},id_usuario`

### Problema 5: Foto no se sube
**Síntomas:** Perfil se actualiza pero foto no cambia

**Solución:**
1. Verifica que el formulario tenga `enctype="multipart/form-data"`
2. Verifica tamaño (máx 2MB) y formato (JPG, PNG, WEBP)
3. Verifica permisos: `storage/app/public/perfiles/` debe ser escribible
4. Verifica symlink: `php artisan storage:link` (ya está creado)

## Verificaciones Técnicas

### Rutas Configuradas ✅
```php
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilController::class, 'ver'])->name('perfil.ver');
    Route::get('/perfil/editar', [PerfilController::class, 'editar'])->name('perfil.editar');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar'); // ← Esta
    Route::post('/perfil/suspender', [PerfilController::class, 'suspender'])->name('perfil.suspender');
    Route::delete('/perfil/eliminar', [PerfilController::class, 'eliminarDefinitivamente'])->name('perfil.eliminar');
});
```

### Campos del Formulario ✅
- ✅ `nombres` (requerido)
- ✅ `apellidos` (opcional)
- ✅ `correo_electronico` (requerido, email, único)
- ✅ `telefono` (opcional)
- ✅ `biografia` (opcional, máx 500 caracteres)
- ✅ `foto_perfil` (opcional, imagen, máx 2MB)

### Modelo Usuario ✅
Todos los campos están en `$fillable`:
```php
protected $fillable = [
    'nombres', 'apellidos', 'telefono', 'correo_electronico',
    'tipo_usuario', 'biografia', 'foto_perfil', 'avatar_url',
    'razon_suspension',
];
```

## Eliminar Debug (Cuando Todo Funcione)

Una vez que el formulario funcione correctamente, **elimina los logs temporales**:

```php
// REMOVER estas 4 líneas de PerfilController@actualizar()
\Log::info('=== ACTUALIZAR PERFIL ===');
\Log::info('Datos recibidos', $request->all());
\Log::info('Datos validados', $validated);
\Log::info('Usuario guardado correctamente');
```

El bloque `@if($errors->any())` puede quedarse, es útil para mostrar errores.

## Siguiente Paso

**Una vez que el formulario funcione:**
1. ✅ Prueba subir una foto (verifica que se redimensione a 400x400)
2. ✅ Prueba cambiar email (verifica validación unique)
3. ✅ Prueba actualizar biografía (máx 500 chars)
4. ✅ Verifica que los nuevos datos aparezcan en `/perfil`
5. ✅ Verifica que las cajitas muestren correctamente los datos
6. ✅ Verifica que no haya gradientes en ningún lado
7. ✅ Verifica que el toggle del perfil tenga borde blanco

## Resumen de Estado

| Item | Estado |
|------|--------|
| Diseño respeta paleta | ✅ |
| Sin gradientes | ✅ |
| Cajitas implementadas | ✅ |
| Borde perfil toggle | ✅ |
| Assets compilados | ✅ |
| **Formulario funciona** | ⚠️ NECESITA PRUEBA |
| Debug agregado | ✅ |
| Errores visibles | ✅ |

---

**Nota:** Este archivo contiene debug temporal. Una vez resuelto el problema, elimina los `\Log::info()` del controlador.
