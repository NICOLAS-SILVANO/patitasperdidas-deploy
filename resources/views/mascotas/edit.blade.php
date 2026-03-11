@extends('layouts.app')

@section('title', 'Editar ' . $mascota->nombre . ' - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Card de edición --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Editar Mascota</h1>
                    </div>

                    {{-- Errores de validación --}}
                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario de edición --}}
                    <form action="{{ route('mascotas.update', $mascota) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Galería de fotos actual --}}
                        <div class="mb-4">
                            <label class="form-label">Fotos de la mascota</label>

                            @if($mascota->fotos->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($mascota->fotos as $foto)
                                        <div class="position-relative">
                                            <img src="{{ Storage::url($foto->url_foto) }}"
                                                 alt="Foto {{ $loop->iteration }}"
                                                 class="rounded"
                                                 style="width: 100px; height: 90px; object-fit: cover; border: 3px solid {{ $foto->es_principal ? 'var(--pp-primary)' : '#ddd' }};">
                                            @if($foto->es_principal)
                                                <span class="position-absolute top-0 start-0 badge"
                                                      style="background:var(--pp-primary);font-size:0.6rem;border-radius:0 0 6px 0;">
                                                    Principal
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted small mb-2">Esta mascota aún no tiene fotos.</p>
                            @endif

                            {{-- Agregar más fotos (opcional) --}}
                            <label for="fotos_nuevas" class="form-label small text-muted">Agregar más fotos (opcional)</label>
                            <input
                                type="file"
                                class="form-control @error('fotos_nuevas.*') is-invalid @enderror"
                                id="fotos_nuevas"
                                name="fotos_nuevas[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                onchange="previewNuevasFotos(this)">
                            <small class="text-muted">JPG, PNG o WEBP. Máximo 5MB por foto.</small>
                            <div id="nuevasPreviewContainer" class="d-flex flex-wrap gap-2 mt-2"></div>
                            @error('fotos_nuevas.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre de la mascota <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nombre') is-invalid @enderror" 
                                id="nombre" 
                                name="nombre" 
                                value="{{ old('nombre', $mascota->nombre) }}"
                                required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tipo --}}
                        <div class="mb-3">
                            <label for="especie" class="form-label">
                                Tipo de mascota <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-control @error('especie') is-invalid @enderror" 
                                id="especie" 
                                name="especie"
                                required>
                                <option value="">Selecciona el tipo</option>
                                <option value="perro" {{ old('especie', $mascota->especie?->value) == 'perro' ? 'selected' : '' }}>Perro</option>
                                <option value="gato" {{ old('especie', $mascota->especie?->value) == 'gato' ? 'selected' : '' }}>Gato</option>
                                <option value="otro" {{ old('especie', $mascota->especie?->value) == 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('especie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Raza --}}
                        <div class="mb-3">
                            <label for="raza" class="form-label">Raza</label>
                            <input 
                                type="text" 
                                class="form-control @error('raza') is-invalid @enderror" 
                                id="raza" 
                                name="raza" 
                                value="{{ old('raza', $mascota->raza) }}">
                            @error('raza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Colores --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_primario" class="form-label">
                                        Color primario <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_primario') is-invalid @enderror" 
                                        id="color_primario" 
                                        name="color_primario" 
                                        value="{{ old('color_primario', $mascota->color_primario) }}"
                                        required>
                                    @error('color_primario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_secundario" class="form-label">Color secundario</label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_secundario') is-invalid @enderror" 
                                        id="color_secundario" 
                                        name="color_secundario" 
                                        value="{{ old('color_secundario', $mascota->color_secundario) }}">
                                    @error('color_secundario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Sexo y Tamaño --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sexo" class="form-label">
                                        Sexo <span class="text-danger">*</span>
                                    </label>
                                    <select 
                                        class="form-control @error('sexo') is-invalid @enderror" 
                                        id="sexo" 
                                        name="sexo"
                                        required>
                                        <option value="desconocido" {{ old('sexo', $mascota->sexo?->value) == 'desconocido' ? 'selected' : '' }}>Desconocido</option>
                                        <option value="macho" {{ old('sexo', $mascota->sexo?->value) == 'macho' ? 'selected' : '' }}>Macho</option>
                                        <option value="hembra" {{ old('sexo', $mascota->sexo?->value) == 'hembra' ? 'selected' : '' }}>Hembra</option>
                                    </select>
                                    @error('sexo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tamaño" class="form-label">Tamaño</label>
                                    <select 
                                        class="form-control @error('tamaño') is-invalid @enderror" 
                                        id="tamaño" 
                                        name="tamaño">
                                        <option value="">Sin especificar</option>
                                        <option value="pequeno" {{ old('tamaño', $mascota->tamaño?->value) == 'pequeno' ? 'selected' : '' }}>Pequeño</option>
                                        <option value="mediano" {{ old('tamaño', $mascota->tamaño?->value) == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                        <option value="grande" {{ old('tamaño', $mascota->tamaño?->value) == 'grande' ? 'selected' : '' }}>Grande</option>
                                    </select>
                                    @error('tamaño')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Edad aproximada --}}
                        <div class="mb-3">
                            <label for="edad" class="form-label">Edad aproximada</label>
                            <select 
                                class="form-control @error('edad') is-invalid @enderror" 
                                id="edad" 
                                name="edad">
                                <option value="">Sin especificar</option>
                                <option value="cachorro" {{ old('edad', $mascota->edad?->value) == 'cachorro' ? 'selected' : '' }}>Cachorro (0-1 año)</option>
                                <option value="joven" {{ old('edad', $mascota->edad?->value) == 'joven' ? 'selected' : '' }}>Joven (1-3 años)</option>
                                <option value="adulto" {{ old('edad', $mascota->edad?->value) == 'adulto' ? 'selected' : '' }}>Adulto (3-7 años)</option>
                                <option value="senior" {{ old('edad', $mascota->edad?->value) == 'senior' ? 'selected' : '' }}>Senior (7+ años)</option>
                            </select>
                            @error('edad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('mascotas.show', $mascota) }}" 
                               class="btn flex-fill"
                               style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.75rem;">
                                Cancelar
                            </a>
                            <button type="submit" class="btn flex-fill" style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; border: none; padding: 0.75rem; flex: 2;">
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script para preview de nuevas fotos --}}
<script>
function previewNuevasFotos(input) {
    const container = document.getElementById('nuevasPreviewContainer');
    container.innerHTML = '';
    Array.from(input.files).forEach(archivo => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'rounded';
            img.style.cssText = 'width:100px;height:90px;object-fit:cover;border:2px solid #ccc;';
            container.appendChild(img);
        };
        reader.readAsDataURL(archivo);
    });
}
</script>
@endsection
