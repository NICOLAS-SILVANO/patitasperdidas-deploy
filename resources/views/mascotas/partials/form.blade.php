@php
    $mascotaModel = $mascota ?? null;
    $formMethod = $formMethod ?? 'POST';
    $photoRequired = $photoRequired ?? false;
    $cancelRoute = $cancelRoute ?? route('mascotas.index');
    $submitLabel = $submitLabel ?? 'Guardar información';
    $submitIcon = $submitIcon ?? 'bi-cloud-upload-fill';
    $isEdit = $isEdit ?? false;
    $fotoInicial = $mascotaModel?->foto_url;
@endphp

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="mt-3">
    @csrf
    @if($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="form-section mb-4">
        <p class="form-section__eyebrow">Ficha oficial</p>
        <h2 class="form-section__title">Información básica</h2>
        <!-- <p class="form-section__subtitle">Usa los mismos nombres que verás en las tarjetas públicas de tu mascota.</p> -->
    </div>

    <div class="mb-4 text-center">
        <label for="foto_principal" class="form-label form-label--stacked">
            <span class="form-label__title">Foto de la mascota @if($photoRequired)<span class="text-danger">*</span>@endif</span>
        </label>
        <div id="fotoPreviewWrapper" class="mascota-form__preview">
            <img
                id="fotoPreview"
                src="{{ $fotoInicial }}"
                alt="Vista previa"
                class="{{ $fotoInicial ? '' : 'd-none' }} rounded-4 w-100 h-100"
                data-initial-src="{{ $fotoInicial }}"
                style="object-fit: contain;"
            >
            <div id="fotoPreviewPlaceholder" class="text-center text-muted {{ $fotoInicial ? 'd-none' : '' }}">
                <i class="bi bi-image" aria-hidden="true"></i>
                <p class="mb-0 small">Sin foto</p>
            </div>
        </div>
        <input
            type="file"
            class="form-control @error('foto_principal') is-invalid @enderror"
            id="foto_principal"
            name="foto_principal"
            accept="image/jpeg,image/png,image/webp"
            @if($photoRequired) required @endif
        >
        <small class="text-muted d-inline-flex align-items-center gap-1 mt-2">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <span>Formatos permitidos: JPG, PNG o WEBP. Máximo 5 MB.</span>
        </small>
        @error('foto_principal')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nombre" class="form-label form-label--stacked">
                <span class="form-label__title">Nombre de la mascota <span class="text-danger">*</span></span>
            </label>
            <input
                type="text"
                class="form-control @error('nombre') is-invalid @enderror"
                id="nombre"
                name="nombre"
                value="{{ old('nombre', $mascotaModel->nombre ?? '') }}"
                required
                placeholder="Ej: Max, Luna, Rocky"
            >
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="especie" class="form-label form-label--stacked">
                <span class="form-label__title">Especie <span class="text-danger">*</span></span>
            </label>
            <select
                class="form-control @error('especie') is-invalid @enderror"
                id="especie"
                name="especie"
                required
            >
                <option value="">Selecciona una opción</option>
                @foreach($especies as $especie)
                    <option value="{{ $especie->value }}" @selected(old('especie', $mascotaModel?->especie?->value) === $especie->value)>
                        {{ $especie->etiqueta() }}
                    </option>
                @endforeach
            </select>
            @error('especie')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="raza" class="form-label form-label--stacked">
                <span class="form-label__title">Raza<span class="text-danger">*</span></span>
            </label>
            <input
                type="text"
                class="form-control @error('raza') is-invalid @enderror"
                id="raza"
                name="raza"
                value="{{ old('raza', $mascotaModel->raza ?? '') }}"
                placeholder="Ej: Labrador, Siamés, Mestizo"
                required
            >
            @error('raza')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="sexo" class="form-label form-label--stacked">
                <span class="form-label__title">Sexo <span class="text-danger">*</span></span>
            </label>
            <select
                class="form-control @error('sexo') is-invalid @enderror"
                id="sexo"
                name="sexo"
                required
            >
                <option value="" disabled {{ old('sexo', $mascotaModel?->sexo?->value) ? '' : 'selected' }} hidden>Selecciona una opción</option>
                @foreach($sexos as $sexo)
                    <option value="{{ $sexo->value }}" @selected(old('sexo', $mascotaModel?->sexo?->value) === $sexo->value)>
                        {{ $sexo->etiqueta() }}
                    </option>
                @endforeach
            </select>
            @error('sexo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row g-3 mt-0">
        <div class="col-md-6">
            <label for="color_primario" class="form-label form-label--stacked">
                <span class="form-label__title">Color primario <span class="text-danger">*</span></span>
            </label>
            <input
                type="text"
                class="form-control @error('color_primario') is-invalid @enderror"
                id="color_primario"
                name="color_primario"
                value="{{ old('color_primario', $mascotaModel->color_primario ?? '') }}"
                required
                placeholder="Ej: Negro, Café"
            >
            @error('color_primario')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="color_secundario" class="form-label form-label--stacked">
                <span class="form-label__title">Color secundario</span>
            </label>
            <input
                type="text"
                class="form-control @error('color_secundario') is-invalid @enderror"
                id="color_secundario"
                name="color_secundario"
                value="{{ old('color_secundario', $mascotaModel->color_secundario ?? '') }}"
                placeholder="Ej: Blanco, Dorado"
            >
            @error('color_secundario')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex flex-column flex-md-row gap-2 mt-4">
        <a href="{{ $cancelRoute }}" class="cta-pill w-100 d-inline-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-arrow-left-circle" aria-hidden="true"></i>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="cta-pill w-100 d-inline-flex align-items-center justify-content-center gap-2">
            <i class="bi {{ $submitIcon }}" aria-hidden="true"></i>
            <span>{{ $submitLabel }}</span>
        </button>
    </div>
</form>

@pushOnce('scripts', 'mascota-form-preview')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fotoInput = document.getElementById('foto_principal');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoPlaceholder = document.getElementById('fotoPreviewPlaceholder');
    const initialSrc = fotoPreview?.dataset?.initialSrc;

    const actualizarPreview = (file) => {
        if (!file) {
            if (initialSrc) {
                fotoPreview.src = initialSrc;
                fotoPreview.classList.remove('d-none');
                fotoPlaceholder.classList.add('d-none');
                return;
            }
            fotoPreview.classList.add('d-none');
            fotoPlaceholder.classList.remove('d-none');
            fotoPreview.removeAttribute('src');
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            fotoPreview.src = event.target.result;
            fotoPreview.classList.remove('d-none');
            fotoPlaceholder.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    };

    fotoInput?.addEventListener('change', (event) => {
        actualizarPreview(event.target.files[0]);
    });

    if (initialSrc) {
        fotoPreview.classList.remove('d-none');
        fotoPlaceholder.classList.add('d-none');
    }
});
</script>
@endPushOnce

@pushOnce('styles', 'mascota-form-styles')
<style>
.mascota-form__preview {
    border-radius: 1rem;
    border: 1px dashed rgba(47, 28, 18, 0.15);
    padding: 1rem;
    margin: 0 auto 1rem;
    width: 100%;
    max-width: 320px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--pp-cream, #fff7ec);
}

.form-section__eyebrow {
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-size: 0.75rem;
    color: var(--pp-text-secondary, #5a4a42);
    margin-bottom: 0.35rem;
    font-weight: 600;
}

.form-section__title {
    font-size: 1.65rem;
    color: var(--pp-coffee-dark, #2f1c12);
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.form-section__subtitle {
    color: var(--pp-text-secondary, #5a4a42);
    margin: 0;
}

.form-label--stacked {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
    font-weight: 600;
}

.form-label__title {
    color: var(--pp-coffee-dark, #2f1c12);
}
</style>
@endPushOnce
