# Configuración de Google Maps API

## Obtener API Key de Google Maps

Para que el mapa de ubicación funcione correctamente en el formulario "Reportar como Perdida", necesitas configurar una API Key de Google Maps.

### Pasos para obtener la API Key:

1. **Accede a Google Cloud Console**
   - Ve a: https://console.cloud.google.com/

2. **Crea un Proyecto (si no tienes uno)**
   - Haz clic en "Seleccionar proyecto" → "Nuevo proyecto"
   - Dale un nombre (ej: "Patitas Perdidas")
   - Haz clic en "Crear"

3. **Habilita las APIs necesarias**
   - Ve a "APIs y servicios" → "Biblioteca"
   - Busca y habilita:
     - **Maps JavaScript API** (obligatorio)
     - **Geocoding API** (opcional, para búsqueda de direcciones)
     - **Places API** (opcional, para autocompletado)

4. **Crea la API Key**
   - Ve a "APIs y servicios" → "Credenciales"
   - Haz clic en "Crear credenciales" → "Clave de API"
   - Copia la API Key generada

5. **Configura restricciones (IMPORTANTE para seguridad)**
   - Haz clic en tu API Key recién creada
   - En "Restricciones de aplicación":
     - Selecciona "Referentes HTTP (sitios web)"
     - Agrega tu dominio, por ejemplo:
       - `http://localhost/*` (desarrollo)
       - `https://tudominio.com/*` (producción)
   - En "Restricciones de API":
     - Selecciona "Restringir clave"
     - Marca solo las APIs que habilitaste

6. **Agrega la API Key al proyecto**
   - Abre el archivo: `resources/views/mascotas/reportar-perdida.blade.php`
   - Busca la línea:
     ```html
     <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap&libraries=places" async defer></script>
     ```
   - Reemplaza `YOUR_GOOGLE_MAPS_API_KEY` con tu API Key real

### Ejemplo:
```html
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBx1A2B3C4D5E6F7G8H9I0J1K2L3M4N5O6&callback=initMap&libraries=places" async defer></script>
```

## Costos

- Google Maps ofrece **$200 USD de crédito gratuito mensual**
- Con este crédito puedes hacer aproximadamente:
  - 28,000 cargas de mapa al mes (gratis)
  - Después se cobra $7 USD por cada 1,000 cargas adicionales

Para una aplicación pequeña/mediana, el crédito gratuito es más que suficiente.

## Solución de Problemas

### Error: "Google Maps JavaScript API error: RefererNotAllowedMapError"
**Causa:** Tu dominio no está autorizado en las restricciones
**Solución:** Agrega tu dominio en las restricciones de la API Key

### Error: "This API project is not authorized to use this API"
**Causa:** No habilitaste la Maps JavaScript API
**Solución:** Ve a la biblioteca de APIs y habilita "Maps JavaScript API"

### El mapa no se muestra (pantalla gris)
**Causa:** API Key incorrecta o no configurada
**Solución:** Verifica que copiaste correctamente la API Key

## Debug

Para ver errores de Google Maps en la consola del navegador:
1. Abre DevTools (F12)
2. Ve a la pestaña "Console"
3. Busca errores en rojo relacionados con "Google Maps"

## Alternativa de Desarrollo

Si no quieres configurar Google Maps para desarrollo local, puedes comentar temporalmente la validación de coordenadas en:
- `app/Http/Controllers/MascotaController.php` línea ~220
- Cambiar `'latitud' => 'required'` por `'latitud' => 'nullable'`
- Cambiar `'longitud' => 'required'` por `'longitud' => 'nullable'`

**⚠️ IMPORTANTE:** Esto es SOLO para desarrollo. En producción SIEMPRE debe ser obligatorio.
