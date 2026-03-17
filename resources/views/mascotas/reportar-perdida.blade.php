@extends('layouts.app')

@section('title', 'Reportar Mascota Perdida - ' . config('app.name'))

@push('styles')
<style>
#mapContainer {
    height: 400px;
    width: 100%;
    border-radius: 12px;
    border: 1px solid #ddd;
    box-shadow: 0 18px 40px rgba(47, 28, 18, 0.08);
}

.upload-dropzone {
    border: 2px dashed rgba(47, 28, 18, 0.18);
    border-radius: 24px;
    background: rgba(255, 247, 236, 0.78);
    transition: all 0.25s ease;
    cursor: pointer;
}

.upload-dropzone.is-active {
    border-color: var(--pp-coffee-base);
    background: rgba(239, 221, 198, 0.6);
}

.coordenadas-panel {
    background: #fff7ec;
    border-radius: 16px;
    border: 1px dashed rgba(47, 28, 18, 0.2);
    padding: 1rem 1.25rem;
}

.cta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1rem;
}

.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 1050;
    padding: 1.5rem;
}

.modal.show {
    display: block;
}

.modal-dialog {
    max-width: 520px;
    margin: auto;
}
</style>
@endpush

@pushOnce('styles', 'mascota-form-styles')
<style>
.form-label--stacked {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    font-weight: 600;
    color: var(--pp-coffee-dark);
}

.form-label__title {
    font-weight: 600;
    color: var(--pp-coffee-dark);
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.form-hint {
    color: var(--pp-text-secondary, #5a4a42);
    font-size: 0.85rem;
}

.form-divider {
    height: 1px;
    width: 100%;
    background: rgba(47, 28, 18, 0.08);
    margin: 2.5rem 0;
}
</style>
@endPushOnce

@section('content')
@php($googleMapsApiKey = config('services.google_maps.api_key'))
<script>
    window.MAP_CONTEXT = 'reporte-perdida';
    window.GOOGLE_MAPS_API_KEY = '{{ $googleMapsApiKey ?? '' }}';
</script>
@vite('resources/js/map/comercial-map.js')

<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Reportar Mascota Perdida</h1>
                        <p class="text-muted mb-0">Comparte información de como se perdio tu mascota</p>
                    </div>

                    <div class="perfil-alert perfil-alert--success mb-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($mascota->foto_url)
                                <img src="{{ $mascota->foto_url }}" alt="{{ $mascota->nombre }}" class="rounded" style="width: 88px; height: 88px; object-fit: cover; border: 3px solid var(--pp-coffee-base);">
                            @endif
                            <div>
                                <h3 class="mb-1" style="color: var(--pp-coffee-dark);">{{ $mascota->nombre }}</h3>
                                <p class="mb-0" style="color: var(--pp-coffee-mid);">
                                    {{ $mascota->especie?->etiqueta() ?? 'Sin especie registrada' }}
                                    @if($mascota->raza) • {{ $mascota->raza }} @endif
                                    @if($mascota->color_primario) • {{ $mascota->color_primario }} @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger">
                            <strong>Por favor corrige los siguientes campos:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="formReportePerdida" action="{{ route('mascotas.procesar-reporte', $mascota) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        @php($metodoOld = old('metodo_ubicacion', 'manual'))

                        <div class="form-section mb-4">
                            <!-- <p class="form-section__eyebrow">Ficha oficial</p> -->
                            <h2 class="form-section__title">Información del extravío</h2>
                            <p class="form-section__subtitle">Describe con claridad qué sucedió para que la comunidad pueda ayudarte.</p>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12">
                                <label for="descripcion" class="form-label form-label--stacked">
                                    <span class="form-label__title">¿Cómo se extravió? <span class="text-danger">*</span></span>
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="5" maxlength="1000" required placeholder="Describe las circunstancias del extravío">{{ old('descripcion') }}</textarea>
                                <small class="form-hint">Máximo 1000 caracteres.</small>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label for="fecha_extravio" class="form-label form-label--stacked">
                                    <span class="form-label__title">Fecha del extravío <span class="text-danger">*</span></span>
                                </label>
                                <input type="date" class="form-control @error('fecha_extravio') is-invalid @enderror" id="fecha_extravio" name="fecha_extravio" value="{{ old('fecha_extravio', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                                @error('fecha_extravio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="hora_aproximada" class="form-label form-label--stacked">
                                    <span class="form-label__title">Hora aproximada</span>
                                </label>
                                <input type="time" class="form-control @error('hora_aproximada') is-invalid @enderror" id="hora_aproximada" name="hora_aproximada" value="{{ old('hora_aproximada') }}">
                                <small class="form-hint">Si no lo recuerdas con exactitud puedes dejarlo vacío.</small>
                                @error('hora_aproximada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-divider"></div>

                        <div class="mb-4">
                            <!-- <p class="form-section__eyebrow mb-1">Evidencia</p> -->
                            <h3 class="form-section__title h4 mb-1">Fotos del incidente <span class="text-danger">*</span></h3>
                            <p class="form-section__subtitle">Carga entre 3 y 5 fotos recientes que ayuden a ubicar el lugar y momento del extravío.</p>
                        </div>

                        <div id="drop-area" class="upload-dropzone p-4 text-center" onclick="document.getElementById('fotos').click()">
                            <i class="bi bi-cloud-arrow-up" style="font-size: 2.6rem; color: var(--pp-coffee-mid);"></i>
                            <p class="mb-1 fw-semibold" style="color: var(--pp-coffee-dark);">Haz clic o arrastra tus fotografías</p>
                            <p class="mb-0 form-hint">Formatos JPG/PNG • Máx. 5MB • <span id="fotos-contador">0 / mín. 3</span></p>
                        </div>
                        <input type="file" class="form-control d-none @error('fotos.*') is-invalid @enderror" id="fotos" name="fotos[]" multiple accept="image/jpeg,image/png" onchange="previewFotos(event)">
                        @error('fotos.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @if($errors->has('fotos'))
                            <div class="text-danger small mt-1">{{ $errors->first('fotos') }}</div>
                        @endif

                        <div id="fotos-preview" class="row g-3 mt-3" style="display: none;"></div>

                        <div class="form-divider"></div>

                        <div class="mb-4">
                            <!-- <p class="form-section__eyebrow mb-1">Ubicación</p> -->
                            <h3 class="form-section__title h4 mb-1">Zona del extravío</h3>
                            <p class="form-section__subtitle">Usa el mapa para fijar el punto exacto.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="calle" class="form-label form-label--stacked">
                                    <span class="form-label__title">Calle y número <span class="text-danger">*</span></span>
                                </label>
                                <input type="text" class="form-control @error('calle') is-invalid @enderror" id="calle" name="calle" value="{{ old('calle') }}" placeholder="Ej: Av. Constitución 123" required>
                                @error('calle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="colonia" class="form-label form-label--stacked">
                                    <span class="form-label__title">Colonia <span class="text-danger">*</span></span>
                                </label>
                                <input type="text" class="form-control @error('colonia') is-invalid @enderror" id="colonia" name="colonia" value="{{ old('colonia') }}" placeholder="Ej: Centro" required>
                                @error('colonia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="estado_rep" class="form-label form-label--stacked">
                                    <span class="form-label__title">Estado <span class="text-danger">*</span></span>
                                </label>
                                <input type="text" class="form-control @error('estado_rep') is-invalid @enderror" id="estado_rep" name="estado_rep" value="{{ old('estado_rep') }}" placeholder="Ej: Nuevo León" required>
                                @error('estado_rep')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <small class="form-hint d-block mt-2">Estos datos se guardan tal cual,y nos permiten ubicar el punto cuando el GPS no funcione.</small>

                        <div class="google-maps-container mb-4 mt-3">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                <label class="form-label mb-0 d-flex align-items-center gap-2">
                                    <i class="bi bi-map" aria-hidden="true"></i>
                                    <span>Ubicación en Google Maps</span>
                                </label>
                                <button type="button" id="btnObtenerUbicacion" class="btn btn-sm" style="background: var(--pp-primary); color: white; border: none; font-weight: 600; border-radius: 999px; padding: 0.55rem 1.25rem;">
                                    <i class="bi bi-geo" aria-hidden="true"></i>
                                    <span>Obtener mi ubicación</span>
                                </button>
                            </div>

                            <div id="mapContainer"></div>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle" aria-hidden="true"></i>
                                haz clic en "Obtener Ubicación", o haz clic en el mapa para seleccionar manualmente.
                            </small>

                            <div id="ubicacionStatus" class="alert alert-info mt-3 mb-0" role="status">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                Usa el GPS o toca el mapa para fijar el punto exacto.
                            </div>

                            <!-- <div id="coordenadasDisplay" class="coordenadas-panel mt-3" style="display: {{ old('latitud') ? 'block' : 'none' }};">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <strong class="d-block" style="color: var(--pp-coffee-dark);">Coordenadas seleccionadas</strong>
                                        <small style="color: var(--pp-coffee-mid);">Latitud: <span id="latDisplay">{{ old('latitud', '-') }}</span> • Longitud: <span id="lonDisplay">{{ old('longitud', '-') }}</span></small>
                                    </div>
                                    <span id="metodoUbicacionBadge" class="badge {{ $metodoOld === 'gps' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                        {{ $metodoOld === 'gps' ? 'GPS del dispositivo' : 'Marcador manual' }}
                                    </span>
                                </div>
                                <p class="mb-1 mt-3" style="color: var(--pp-coffee-dark); font-weight: 600;">Dirección estimada</p>
                                <p class="mb-1 text-muted" id="direccionFormateadaTexto">{{ old('direccion_formateada', 'Aún no se ha calculado una dirección precisa.') }}</p>
                                <small class="text-muted" id="precisionUbicacionTexto">
                                    @if(old('precision_metros'))
                                        Precisión estimada ±{{ number_format(old('precision_metros'), 2) }} m
                                    @else
                                        La precisión aparecerá cuando uses el GPS.
                                    @endif
                                </small>
                            </div>
                        </div> -->

                        <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}" required>
                        <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}" required>
                        <input type="hidden" id="direccion_formateada" name="direccion_formateada" value="{{ old('direccion_formateada') }}">
                        <input type="hidden" id="metodo_ubicacion" name="metodo_ubicacion" value="{{ $metodoOld }}">
                        <input type="hidden" id="precision_metros" name="precision_metros" value="{{ old('precision_metros') }}">

                        <div class="form-divider"></div>

                        <div class="mb-4">
                            <!-- <p class="form-section__eyebrow mb-1">Detalles</p> -->
                            <h3 class="form-section__title h4 mb-1">Identificadores visibles</h3>
                            <p class="form-section__subtitle">Identificador adicionalque llevaba la mascota.</p>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="lleva_collar_checkbox" name="lleva_collar" value="1" {{ old('lleva_collar') ? 'checked' : '' }}>
                            <label class="form-check-label" for="lleva_collar_checkbox">La mascota llevaba collar o placa</label>
                        </div>

                        <label for="descripcion_collar" class="form-label form-label--stacked">Describe el collar (opcional)</label>
                        <input type="text" class="form-control @error('descripcion_collar') is-invalid @enderror" id="descripcion_collar" name="descripcion_collar" maxlength="200" value="{{ old('descripcion_collar') }}" placeholder="Ej: Collar rojo con placa en forma de hueso">
                        @error('descripcion_collar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-divider"></div>

                        <div class="mb-4">
                            <!-- <p class="form-section__eyebrow mb-1">Contacto</p> -->
                            <h3 class="form-section__title h4 mb-1">Contacto y recompensa</h3>
                            <p class="form-section__subtitle">Confirma quién dará seguimiento y si ofrecerás recompensa.</p>
                        </div>

                        <button type="button" id="btnAbrirRecompensa" class="btn w-100 d-flex justify-content-center align-items-center gap-2 mb-3" style="background-color: var(--pp-honey); color: white; font-weight: 600; border: none; padding: 1rem 1.5rem; border-radius: 999px;">
                            <i class="bi bi-coin" aria-hidden="true"></i>
                            <span id="btnRecompensaTexto">Ofrecer recompensa (opcional)</span>
                        </button>
                        <input type="hidden" id="recompensa" name="recompensa" value="{{ old('recompensa', 0) }}">
                        <input type="hidden" id="montoRecompensaInput" name="monto_recompensa" value="{{ old('monto_recompensa', 0) }}">
                        <input type="hidden" id="metodoPago" name="metodo_pago_recomp" value="{{ old('metodo_pago_recomp') }}">

                        <div id="recompensaActual" class="mt-3 p-3 rounded" style="background-color: #fff8e6; border-left: 4px solid var(--pp-honey); display: {{ old('recompensa', 0) ? 'block' : 'none' }};">
                            <div>
                                <strong style="color: var(--pp-coffee-dark);">Recompensa ofrecida:</strong>
                                <span id="recompensaDisplay" style="color: var(--pp-honey); font-size: 1.2rem; font-weight: 700;">
                                    ${{ number_format(old('monto_recompensa', 0), 2) }}
                                </span>
                            </div>
                            <div id="metodoPagoDisplay" class="mt-2" style="display: {{ old('metodo_pago_recomp') ? 'block' : 'none' }};">
                                <strong style="color: var(--pp-coffee-dark); font-size: 0.9rem;">Método de pago:</strong>
                                <span id="metodoPagoTexto" style="color: var(--pp-coffee-mid); font-size: 0.9rem;">{{ old('metodo_pago_recomp') }}</span>
                            </div>
                        </div>

                        <div class="row g-3 mt-4">
                            <div class="col-md-6">
                                <label for="contacto_nombre" class="form-label form-label--stacked">Nombre de contacto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('contacto_nombre') is-invalid @enderror" id="contacto_nombre" name="contacto_nombre" value="{{ old('contacto_nombre', Auth::user()->nombre ?? '') }}" required placeholder="Persona que dará seguimiento">
                                @error('contacto_nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contacto_correo" class="form-label form-label--stacked">Email de contacto <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('contacto_correo') is-invalid @enderror" id="contacto_correo" name="contacto_correo" value="{{ old('contacto_correo', Auth::user()->correo_electronico ?? '') }}" required placeholder="tu@email.com">
                                @error('contacto_correo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="perfil-alert perfil-alert--danger mt-4 mb-0">
                            <strong>Importante:</strong> Estos datos quedan visibles para agilizar el contacto.
                        </div>

                        <div class="cta-grid mt-5">
                            <a href="{{ route('mascotas.index') }}" class="cta-pill d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                <span>Cancelar</span>
                            </a>
                            <button type="submit" class="cta-pill d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
                                <span>Publicar reporte de pérdida</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@include('mascotas.partials._modal_recompensa')

@push('scripts')
@include('mascotas.partials._scripts_modal')

<script>
    let fotosSeleccionadas = [];

    document.addEventListener('DOMContentLoaded', function() {
        const dropArea = document.getElementById('drop-area');
        if (!dropArea) {
            return;
        }

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('is-active'), false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('is-active'), false);
        });

        dropArea.addEventListener('drop', function(e) {
            handleFiles(e.dataTransfer.files);
        }, false);
    });

    function handleFiles(files) {
        if (files.length > 5) {
            alert('Puedes subir un máximo de 5 fotos.');
            return;
        }
        if (files.length < 3) {
            alert('Debes subir al menos 3 fotos del lugar del extravío.');
        }

        const input = document.getElementById('fotos');
        const dataTransfer = new DataTransfer();

        Array.from(files).forEach(file => {
            if (!file.type.match('image/(jpeg|jpg|png)')) {
                alert(`"${file.name}" no es un formato válido.`);
                return;
            }
            if (file.size > 5120 * 1024) {
                alert(`"${file.name}" excede 5MB.`);
                return;
            }
            dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;
        fotosSeleccionadas = Array.from(dataTransfer.files);
        mostrarPreview();
    }

    function previewFotos(event) {
        handleFiles(event.target.files);
    }

    function mostrarPreview() {
        const preview = document.getElementById('fotos-preview');
        const contador = document.getElementById('fotos-contador');
        preview.innerHTML = '';

        if (fotosSeleccionadas.length === 0) {
            preview.style.display = 'none';
            contador.textContent = '0 / mín. 3';
            contador.style.color = 'var(--pp-coffee-mid)';
            return;
        }

        preview.style.display = 'flex';
        contador.textContent = `${fotosSeleccionadas.length} / mín. 3`;
        const faltan = Math.max(0, 3 - fotosSeleccionadas.length);
        if (faltan > 0) {
            contador.style.color = 'var(--pp-terracotta)';
            contador.textContent += ` — faltan ${faltan}`;
        } else {
            contador.style.color = 'var(--pp-sage)';
            contador.textContent += ' ✓';
        }

        fotosSeleccionadas.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3';

                const card = document.createElement('div');
                card.className = 'card position-relative';
                card.style.cssText = 'border: 2px solid var(--pp-clay); border-radius: 12px; overflow: hidden;';

                const btnEliminar = document.createElement('button');
                btnEliminar.type = 'button';
                btnEliminar.className = 'btn btn-sm position-absolute top-0 end-0 m-1';
                btnEliminar.style.cssText = 'background-color: rgba(204, 85, 68, 0.9); color: white; border: none; border-radius: 50%; width: 28px; height: 28px; padding: 0; z-index: 10;';
                btnEliminar.innerHTML = '×';
                btnEliminar.title = 'Eliminar foto';
                btnEliminar.onclick = function() { eliminarFoto(index); };

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'card-img-top';
                img.style.cssText = 'height: 150px; object-fit: cover;';
                img.alt = `Foto ${index + 1}`;

                const cardBody = document.createElement('div');
                cardBody.className = 'card-body p-2 text-center';
                cardBody.style.cssText = 'background-color: var(--pp-sand);';

                const text = document.createElement('small');
                text.className = 'text-muted fw-semibold';
                text.textContent = `Foto ${index + 1}`;

                const size = document.createElement('div');
                size.className = 'text-muted';
                size.style.fontSize = '0.7rem';
                size.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;

                cardBody.appendChild(text);
                cardBody.appendChild(size);
                card.appendChild(btnEliminar);
                card.appendChild(img);
                card.appendChild(cardBody);
                col.appendChild(card);
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    function eliminarFoto(index) {
        fotosSeleccionadas.splice(index, 1);
        const input = document.getElementById('fotos');
        const dataTransfer = new DataTransfer();
        fotosSeleccionadas.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
        mostrarPreview();
    }
</script>
@endpush
