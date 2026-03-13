@extends('layouts.app')

@section('title', 'Registrar Mascota - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Card de registro de mascota --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title d-flex align-items-center gap-2">
                            <i class="bi bi-patch-plus-fill text-primary" aria-hidden="true"></i>
                            <span>Registra tu Mascota</span>
                        </h1>
                    </div>

                    {{-- Mostrar errores de validación --}}
                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill text-danger" aria-hidden="true"></i>
                            <div>
                                <strong>Por favor corrige los siguientes errores:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- Formulario de registro --}}
                    <form action="{{ route('mascotas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Fotos de la mascota (mínima 1) --}}
                        <div class="mb-4">
                            <label class="form-label">
                                Fotos de tu mascota <span class="text-danger">*</span>
                                <small class="text-muted fw-normal">(mínima 1)</small>
                            </label>

                            {{-- Área de preview --}}
                            <div id="fotosPreviewContainer" class="d-flex flex-wrap gap-2 mb-3" style="min-height: 110px;">
                                <div id="fotoPlaceholder" class="d-flex align-items-center justify-content-center rounded text-muted text-center flex-column"
                                     style="width: 120px; height: 120px; border: 2px dashed var(--pp-primary); font-size: 0.85rem;">
                                    <i class="bi bi-images mb-1" aria-hidden="true"></i>
                                    <span>Sin fotos</span>
                                </div>
                            </div>

                            <input
                                type="file"
                                class="form-control @error('fotos') is-invalid @enderror @error('fotos.*') is-invalid @enderror"
                                id="fotos"
                                name="fotos[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                required
                                onchange="previewFotos(this)">
                            <small class="text-muted d-inline-flex align-items-center gap-1">
                                <i class="bi bi-info-circle" aria-hidden="true"></i>
                                <span>Selecciona al menos 1 foto. JPG, PNG o WEBP. Máximo 5MB por foto.</span>
                            </small>
                            <div id="contadorFotos" class="mt-1" style="font-size: 0.85rem; color: var(--pp-coffee-mid);" role="status" aria-live="polite"></div>
                            @error('fotos')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('fotos.*')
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
                                value="{{ old('nombre') }}"
                                required
                                placeholder="Ej: Max, Luna, Rocky">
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
                                <option value="perro" {{ old('especie') == 'perro' ? 'selected' : '' }}>Perro</option>
                                <option value="gato" {{ old('especie') == 'gato' ? 'selected' : '' }}>Gato</option>
                                <option value="ave" {{ old('especie') == 'ave' ? 'selected' : '' }}>Ave</option>
                                <option value="conejo" {{ old('especie') == 'conejo' ? 'selected' : '' }}>Conejo</option>
                                <option value="reptil" {{ old('especie') == 'reptil' ? 'selected' : '' }}>Reptil</option>
                                <option value="roedor" {{ old('especie') == 'roedor' ? 'selected' : '' }}>Roedor</option>
                                <option value="otro" {{ old('especie') == 'otro' ? 'selected' : '' }}>Otro</option>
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
                                value="{{ old('raza') }}"
                                placeholder="Ej: Labrador, Siamés, Mestizo">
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
                                        value="{{ old('color_primario') }}"
                                        required
                                        placeholder="Ej: Negro, Café">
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
                                        value="{{ old('color_secundario') }}"
                                        placeholder="Ej: Blanco, Dorado">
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
                                        <option value="desconocido" {{ old('sexo', 'desconocido') == 'desconocido' ? 'selected' : '' }}>Desconocido</option>
                                        <option value="macho" {{ old('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                                        <option value="hembra" {{ old('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>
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
                                        <option value="pequeno" {{ old('tamaño') == 'pequeno' ? 'selected' : '' }}>Pequeño</option>
                                        <option value="mediano" {{ old('tamaño') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                        <option value="grande" {{ old('tamaño') == 'grande' ? 'selected' : '' }}>Grande</option>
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
                                <option value="cachorro" {{ old('edad') == 'cachorro' ? 'selected' : '' }}>Cachorro (0-1 año)</option>
                                <option value="joven" {{ old('edad') == 'joven' ? 'selected' : '' }}>Joven (1-3 años)</option>
                                <option value="adulto" {{ old('edad') == 'adulto' ? 'selected' : '' }}>Adulto (3-7 años)</option>
                                <option value="senior" {{ old('edad') == 'senior' ? 'selected' : '' }}>Senior (7+ años)</option>
                            </select>
                            @error('edad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Estado inicial: perdida con visible=false (privada hasta que se publique) --}}
                        <input type="hidden" name="estado" value="perdida">
                        <input type="hidden" name="visible" value="0">

                        {{-- Botón de submit --}}
                        <button type="submit" class="auth-primary-btn w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-cloud-upload-fill" aria-hidden="true"></i>
                            <span>Registrar Mascota</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
function previewFotos(input) {
    const container = document.getElementById('fotosPreviewContainer');
    const placeholder = document.getElementById('fotoPlaceholder');
    const contador = document.getElementById('contadorFotos');

    // Limpiar previews anteriores (excepto placeholder)
    Array.from(container.querySelectorAll('.foto-preview-item')).forEach(el => el.remove());

    const archivos = Array.from(input.files);
    if (archivos.length === 0) {
        placeholder.style.display = 'flex';
        updateContadorFotos(contador, 0, 0);
        return;
    }

    placeholder.style.display = 'none';

    archivos.forEach((archivo, idx) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const wrapper = document.createElement('div');
            wrapper.className = 'foto-preview-item position-relative';
            wrapper.style.cssText = 'width:100px;height:100px;';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'rounded';
            img.style.cssText = 'width:100px;height:100px;object-fit:cover;border:3px solid ' + (idx === 0 ? 'var(--pp-primary)' : '#ccc') + ';';

            if (idx === 0) {
                const badge = document.createElement('span');
                badge.className = 'position-absolute top-0 start-0 badge';
                badge.style.cssText = 'background:var(--pp-primary);font-size:0.65rem;border-radius:0 0 6px 0;';
                badge.textContent = 'Principal';
                wrapper.appendChild(badge);
            }

            wrapper.appendChild(img);
            container.appendChild(wrapper);
        };
        reader.readAsDataURL(archivo);
    });

    const faltan = Math.max(0, 1 - archivos.length);
    updateContadorFotos(contador, archivos.length, faltan);
}

function updateContadorFotos(element, total, faltan) {
    if (!element) {
        return;
    }

    if (total === 0) {
        element.textContent = '';
        element.style.color = 'var(--pp-coffee-mid)';
        return;
    }

    const plural = total === 1 ? '' : 's';
    const baseText = `${total} foto${plural} seleccionada${plural}`;
    const suffix = faltan > 0
        ? ` · faltan ${faltan} para el mínimo requerido.`
        : ' · requisito cumplido.';
    const iconClass = faltan > 0 ? 'bi-exclamation-circle-fill text-danger' : 'bi-check-circle-fill text-success';

    element.innerHTML = `
        <i class="bi ${iconClass} me-1" aria-hidden="true"></i>
        <span class="visually-hidden">Estado de la selección de fotos</span>
        ${baseText}${suffix}
    `;
    element.style.color = faltan > 0 ? 'var(--pp-terracotta)' : 'var(--pp-sage)';
}
</script>
@endsection
