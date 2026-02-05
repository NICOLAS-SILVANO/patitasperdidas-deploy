# Instrucciones para la Imagen del Hero

## Ubicación
Coloca tu imagen de fondo en: `public/images/hero-background.jpg`

## Especificaciones Recomendadas

### Dimensiones
- **Ancho mínimo:** 1920px
- **Alto mínimo:** 800px
- **Relación de aspecto:** 16:9 o 21:9
- **Formato:** JPG, JPEG, PNG o WebP

### Contenido Sugerido
- Mascotas (perros, gatos) en escenas emotivas
- Familias con mascotas
- Paisajes con animales
- Escenas de reencuentro o búsqueda
- Comunidad ayudando a mascotas

### Optimización
- **Peso máximo:** 300-500 KB (comprimida)
- **Calidad:** 70-85% (balance entre calidad y rendimiento)
- Usa herramientas como TinyPNG o Squoosh para comprimir

## Cambiar la Imagen

### Opción 1: Usar tu propia imagen
1. Coloca tu imagen en `public/images/hero-background.jpg`
2. Reemplaza el archivo existente o renombra tu archivo a `hero-background.jpg`

### Opción 2: Cambiar la ruta en el CSS
Si prefieres usar otro nombre o ubicación, edita el archivo:
`resources/sass/pages/_home.scss`

Busca la línea:
```scss
background-image: url('/images/hero-background.jpg');
```

Y cámbiala por tu ruta:
```scss
background-image: url('/images/tu-imagen.jpg');
```

## Ajustar el Desvanecimiento

El overlay (capa de desvanecimiento) se puede personalizar en `_home.scss`:

```scss
.home-hero__overlay {
    background: linear-gradient(
        to right,                         // Dirección: izquierda a derecha
        rgba(47, 28, 18, 0.95) 0%,       // Más opaco izquierda
        rgba(47, 28, 18, 0.85) 25%,      // Menos opaco
        rgba(47, 28, 18, 0.75) 50%,      // Centro más transparente
        rgba(47, 28, 18, 0.85) 75%,      // Menos opaco
        rgba(47, 28, 18, 0.95) 100%      // Más opaco derecha
    );
}
```

### Cambiar Dirección del Degradado:
- `to right` = De izquierda a derecha (horizontal) ← **actual**
- `to bottom` = De arriba hacia abajo (vertical)
- `to bottom right` = Diagonal
- `135deg` = Ángulo personalizado

### Valores de opacidad:
- `0.5` = 50% transparente (más luz, se ve más la imagen)
- `0.75` = 75% transparente (balance)
- `0.95` = 95% transparente (muy oscuro, texto muy legible)

## Recursos de Imágenes Gratuitas

- **Unsplash:** https://unsplash.com/s/photos/pets
- **Pexels:** https://www.pexels.com/search/dogs%20cats/
- **Pixabay:** https://pixabay.com/images/search/pets/
- **Freepik:** https://www.freepik.com/search?query=pets

## Compilar Cambios

Después de agregar o cambiar la imagen, ejecuta:
```bash
npm run build
```

O para desarrollo con recarga automática:
```bash
npm run dev
```
