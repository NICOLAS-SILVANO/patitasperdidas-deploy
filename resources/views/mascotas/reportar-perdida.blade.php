@extends('layouts.app')

@section('title', 'Reportar Mascota Perdida - ' . config('app.name'))

{{-- Google Maps API --}}
@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>
<style>
#map {
    height: 400px;
    width: 100%;
    border-radius: 12px;
    border: 3px solid var(--pp-caramel);
    box-shadow: 0 4px 12px rgba(140, 91, 61, 0.3);
}
.map-container {
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    border-radius: 12px;
}
.map-info {
    background-color: #fff8e6;
    border-left: 4px solid var(--pp-honey);
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}
.modal.show {
    display: block;
}
.modal-dialog {
    position: relative;
    width: auto;
    max-width: 500px;
    margin: 1.75rem auto;
}
.modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}
.modal-body {
    padding: 1.5rem;
}
.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}
</style>
@endpush

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                {{-- Card de reporte de pérdida --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title d-flex align-items-center gap-2">
                            <i class="bi bi-megaphone-fill text-primary" aria-hidden="true"></i>
                            <span>Reportar Mascota Perdida</span>
                        </h1>
                        <p class="text-muted mb-0">Completa la información para publicar el reporte de pérdida</p>
                    </div>

                    {{-- Información de la mascota (context) --}}
                    <div class="perfil-alert perfil-alert--success mb-4 d-flex align-items-start gap-3" role="status" aria-live="polite">
                        <i class="bi bi-info-circle-fill text-success fs-4" aria-hidden="true"></i>
                        <div class="d-flex align-items-center gap-3 flex-grow-1">
                            @if($mascota->foto_principal)
                                <img src="{{ $mascota->foto_url }}" 
                                     alt="{{ $mascota->nombre }}" 
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 3px solid var(--pp-coffee-base);">
                            @endif
                            <div>
                                <h3 class="mb-1" style="color: var(--pp-coffee-dark); font-size: 1.3rem;">{{ $mascota->nombre }}</h3>
                                <p class="mb-0" style="color: var(--pp-coffee-mid);">
                                    {{ $mascota->especie?->etiqueta() ?? 'No especificado' }}
                                    @if($mascota->raza) - {{ $mascota->raza }} @endif
                                    @if($mascota->color_primario) - {{ $mascota->color_primario }} @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Errores de validación --}}
                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" role="alert">
                            <i class="bi bi-exclamation-octagon-fill text-danger" aria-hidden="true"></i>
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

                    {{-- Formulario de reporte --}}
                    <form action="{{ route('mascotas.procesar-reporte', $mascota) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Circunstancias de la pérdida --}}
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">
                                ¿Cómo se extravió? <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                class="form-control @error('descripcion') is-invalid @enderror" 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                required
                                maxlength="1000"
                                placeholder="Describe las circunstancias del extravío: ¿cuándo?, ¿dónde?, ¿qué pasó?">{{ old('descripcion') }}</textarea>
                            <small class="text-muted">Máximo 1000 caracteres</small>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha de pérdida --}}
                        <div class="mb-3">
                            <label for="fecha_extravio" class="form-label">
                                Fecha del extravío <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_extravio') is-invalid @enderror" 
                                id="fecha_extravio" 
                                name="fecha_extravio" 
                                value="{{ old('fecha_extravio', date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}"
                                required>
                            @error('fecha_extravio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fotos adicionales del reporte --}}
                        <div class="mb-4">
                            <label for="fotos" class="form-label">
                                Fotos del lugar del extravío <span class="text-danger">*</span>
                            </label>
                            <div class="text-muted small mb-2 d-flex align-items-start gap-2">
                                <i class="bi bi-camera" aria-hidden="true"></i>
                                <span>Sube entre 3 y 5 fotos para ayudar en la búsqueda (máx. 5MB por foto).</span>
                            </div>
                            <div class="text-muted small mb-2 d-flex align-items-start gap-2">
                                <i class="bi bi-lightbulb" aria-hidden="true"></i>
                                <span><strong>Tip:</strong> Selecciona todas a la vez con <kbd>Ctrl</kbd> (Windows) o <kbd>Cmd</kbd> (Mac).</span>
                            </div>
                            
                            {{-- Área de drag and drop --}}
                            <div id="drop-area" 
                                 class="p-4 text-center rounded"
                                 style="border: 2px dashed var(--pp-clay); background-color: #f8f6f3; cursor: pointer; transition: all 0.3s ease;"
                                 onclick="document.getElementById('fotos').click()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="var(--pp-coffee-mid)" viewBox="0 0 16 16" style="margin-bottom: 0.5rem;">
                                    <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                    <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                                </svg>
                                <p class="mb-1" style="color: var(--pp-coffee-dark); font-weight: 600;">
                                    Haz clic aquí o arrastra las fotos
                                </p>
                                <p class="mb-0 small text-muted">
                                    Selecciona entre 3 y 5 imágenes (JPG, PNG) •
                                    <span id="fotos-contador" style="font-weight:600;" role="status" aria-live="polite">0 / mín. 3</span>
                                </p>
                            </div>
                            
                            <input 
                                type="file" 
                                class="form-control d-none @error('fotos.*') is-invalid @enderror" 
                                id="fotos" 
                                name="fotos[]" 
                                multiple
                                accept="image/jpeg,image/png,image/jpg"
                                onchange="previewFotos(event)">
                            @error('fotos.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @if($errors->has('fotos'))
                                <div class="text-danger small mt-1">{{ $errors->first('fotos') }}</div>
                            @endif
                            

                            {{-- Vista previa de fotos --}}
                            <div id="fotos-preview" class="row g-2 mt-3" style="display: none;"></div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3" style="color: var(--pp-coffee-dark);">Ubicación de la Pérdida</h4>


                        {{-- Descripción de la zona --}}
                        <div class="mb-3">
                            <label for="descripcion_zona" class="form-label">
                                Descripción de la zona <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('descripcion_zona') is-invalid @enderror" 
                                id="descripcion_zona" 
                                name="descripcion_zona" 
                                value="{{ old('descripcion_zona') }}"
                                required
                                placeholder="Ej: Parque Central, cerca de la Av. 5 de Mayo, col. Centro">
                            @error('descripcion_zona')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Mapa de Google Maps para ubicación exacta --}}
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700;">
                                Ubicación Exacta en el Mapa <span class="text-danger">*</span>
                            </h5>
                            
                            <div class="map-info d-flex align-items-start gap-3">
                                <i class="bi bi-geo-alt-fill text-warning fs-3" aria-hidden="true"></i>
                                <div>
                                    <strong>IMPORTANTE: Debes marcar la ubicación exacta</strong>
                                    <p class="mb-2 mt-2 small">
                                        <strong>Opción 1:</strong> Haz clic en "Obtener Mi Ubicación Actual" para usar el GPS de tu dispositivo<br>
                                        <strong>Opción 2:</strong> Haz clic directamente en el mapa donde se perdió tu mascota
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="button" 
                                        id="obtenerUbicacion" 
                                        class="btn w-100 mb-3 d-flex align-items-center justify-content-center gap-2"
                                        style="background-color: var(--pp-sage); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px; font-size: 1.05rem;">
                                    <i class="bi bi-crosshair" aria-hidden="true"></i>
                                    <span>Obtener Mi Ubicación Actual</span>
                                </button>
                            </div>

                            <div id="ubicacionStatus" class="alert d-flex align-items-start gap-2" style="background-color: #fff8e6; border-left: 4px solid var(--pp-honey); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;" role="status" aria-live="polite">
                                <i class="bi bi-clock-history text-warning" aria-hidden="true"></i>
                                <div>
                                    <strong style="color: var(--pp-coffee-dark);">Esperando ubicación...</strong>
                                    <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; color: var(--pp-coffee-mid);">Haz clic en el botón de arriba o directamente en el mapa</p>
                                </div>
                            </div>

                            <div id="map"></div>

                            {{-- Campos ocultos para coordenadas --}}
                            <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}" required>
                            <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}" required>
                            
                            <div id="coordenadasDisplay" class="mt-3 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel); display: none;">
                                <strong style="color: var(--pp-coffee-dark);">Ubicación Seleccionada:</strong>
                                <div class="mt-2">
                                    <small style="color: var(--pp-coffee-mid);">
                                        <strong>Latitud:</strong> <span id="latDisplay">-</span><br>
                                        <strong>Longitud:</strong> <span id="lonDisplay">-</span>
                                    </small>
                                </div>
                            </div>

                            @error('latitud')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            @error('longitud')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botón de Recompensa --}}
                        <div class="mb-4">
                            <button type="button" 
                                    id="btnAbrirRecompensa" 
                                    class="btn w-100 d-flex align-items-center justify-content-center gap-2"
                                    style="background-color: var(--pp-honey); color: white; font-weight: 600; border: none; padding: 1rem; border-radius: 10px;">
                                <i class="bi bi-gift-fill" aria-hidden="true"></i>
                                <span id="btnRecompensaTexto">Ofrecer Recompensa (Opcional)</span>
                            </button>
                            <input type="hidden" id="recompensa" name="recompensa" value="0">
                            <input type="hidden" id="metodoPago" name="metodo_pago_recomp" value="">
                            <div id="recompensaActual" class="mt-2 p-3 rounded" style="background-color: #fff8e6; border-left: 4px solid var(--pp-honey); display: none;">
                                <div class="mb-2 d-flex align-items-center gap-2">
                                    <i class="bi bi-cash-stack text-warning" aria-hidden="true"></i>
                                    <div>
                                        <strong style="color: var(--pp-coffee-dark);">Recompensa Ofrecida:</strong> 
                                        <span id="recompensaDisplay" style="color: var(--pp-honey); font-size: 1.2rem; font-weight: 700;">$0.00</span>
                                    </div>
                                </div>
                                <div id="metodoPagoDisplay" style="display: none;">
                                    <strong style="color: var(--pp-coffee-dark); font-size: 0.9rem;">Método de pago:</strong> 
                                    <span id="metodoPagoTexto" style="color: var(--pp-coffee-mid); font-size: 0.9rem;"></span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3" style="color: var(--pp-coffee-dark);">Información de Contacto</h4>
                        <p class="text-muted mb-3">Esta información será visible públicamente para que puedan contactarte</p>

                        {{-- Teléfono y Email de contacto --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contacto_telefono" class="form-label">
                                        Teléfono de contacto <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="tel" 
                                        class="form-control @error('contacto_telefono') is-invalid @enderror" 
                                        id="contacto_telefono" 
                                        name="contacto_telefono" 
                                        value="{{ old('contacto_telefono', Auth::user()->telefono ?? '') }}"
                                        required
                                        placeholder="Ej: +52 81 1234 5678">
                                    @error('contacto_telefono')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contacto_correo" class="form-label">
                                        Email de contacto <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        class="form-control @error('contacto_correo') is-invalid @enderror" 
                                        id="contacto_correo" 
                                        name="contacto_correo" 
                                        value="{{ old('contacto_correo', Auth::user()->correo_electronico ?? '') }}"
                                        required
                                        placeholder="tu@email.com">
                                    @error('contacto_correo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Aviso importante --}}
                        <div class="perfil-alert perfil-alert--danger mb-4 d-flex align-items-start gap-2">
                            <i class="bi bi-shield-exclamation text-danger" aria-hidden="true"></i>
                            <div>
                                <strong>Importante:</strong><br>
                                Al publicar este reporte, tu mascota será visible públicamente para que otras personas puedan ayudar a encontrarla. 
                                Tu información de contacto también será visible.
                            </div>
                        </div>

                        {{-- Botones de acción --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('mascotas.index') }}" 
                               class="btn d-flex align-items-center justify-content-center gap-2" 
                               style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.75rem 2rem; border-radius: 50px; flex: 1;">
                                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                <span>Cancelar</span>
                            </a>
                            <button type="submit" 
                                    class="btn d-flex align-items-center justify-content-center gap-2" 
                                    style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; border: none; padding: 0.75rem 2rem; border-radius: 50px; flex: 2;">
                                <i class="bi bi-flag-fill" aria-hidden="true"></i>
                                <span>Publicar Reporte de Pérdida</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Incluir modal de recompensa --}}
@include('mascotas.partials._modal_recompensa')

@endsection

{{-- Scripts --}}
@push('scripts')
@include('mascotas.partials._scripts_mapa')
@include('mascotas.partials._scripts_modal')

<script>
    let fotosSeleccionadas = [];

    /**
     * Configurar drag and drop
     */
    document.addEventListener('DOMContentLoaded', function() {
        const dropArea = document.getElementById('drop-area');
        actualizarEstadoFotos(document.getElementById('fotos-contador'), 0);
        
        // Prevenir comportamiento por defecto
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Efectos visuales hover
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => {
                dropArea.style.borderColor = 'var(--pp-coffee-base)';
                dropArea.style.backgroundColor = 'var(--pp-sand)';
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => {
                dropArea.style.borderColor = 'var(--pp-clay)';
                dropArea.style.backgroundColor = '#f8f6f3';
            }, false);
        });
        
        // Manejar drop
        dropArea.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }, false);
    });

    /**
     * Manejar archivos (desde input o drag-drop)
     */
    function handleFiles(files) {
        if (files.length > 5) {
            alert('Puedes subir un máximo de 5 fotos');
            return;
        }
        if (files.length < 3) {
            alert('Debes subir al menos 3 fotos del lugar del extravío');
        }
        
        // Actualizar el input file con los archivos
        const input = document.getElementById('fotos');
        const dataTransfer = new DataTransfer();
        
        Array.from(files).forEach(file => {
            // Validar tipo
            if (!file.type.match('image/(jpeg|jpg|png)')) {
                alert(`"${file.name}" no es un formato válido. Solo JPG, JPEG o PNG.`);
                return;
            }
            
            // Validar tamaño
            if (file.size > 5120 * 1024) {
                alert(`"${file.name}" excede el tamaño máximo de 5MB`);
                return;
            }
            
            dataTransfer.items.add(file);
        });
        
        input.files = dataTransfer.files;
        fotosSeleccionadas = Array.from(dataTransfer.files);
        mostrarPreview();
    }

    /**
     * Previsualizar fotos seleccionadas
     */
    function previewFotos(event) {
        const files = event.target.files;
        handleFiles(files);
    }

    /**
     * Mostrar preview de las fotos
     */
    function mostrarPreview() {
        const preview = document.getElementById('fotos-preview');
        const contador = document.getElementById('fotos-contador');
        
        preview.innerHTML = '';
        
        if (fotosSeleccionadas.length === 0) {
            preview.style.display = 'none';
            actualizarEstadoFotos(contador, 0);
            return;
        }
        
        preview.style.display = 'flex';
        actualizarEstadoFotos(contador, fotosSeleccionadas.length);
        
        fotosSeleccionadas.forEach((file, index) => {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3';
                
                const card = document.createElement('div');
                card.className = 'card position-relative';
                card.style.cssText = 'border: 2px solid var(--pp-clay); border-radius: 10px; overflow: hidden;';
                
                // Botón eliminar
                const btnEliminar = document.createElement('button');
                btnEliminar.type = 'button';
                btnEliminar.className = 'btn btn-sm position-absolute top-0 end-0 m-1';
                btnEliminar.style.cssText = 'background-color: rgba(204, 85, 68, 0.9); color: white; border: none; border-radius: 50%; width: 28px; height: 28px; padding: 0; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.3);';
                btnEliminar.innerHTML = '×';
                btnEliminar.title = 'Eliminar foto';
                btnEliminar.onclick = function() {
                    eliminarFoto(index);
                };
                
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

    /**
     * Eliminar una foto de la selección
     */
    function eliminarFoto(index) {
        fotosSeleccionadas.splice(index, 1);
        
        // Actualizar el input
        const input = document.getElementById('fotos');
        const dataTransfer = new DataTransfer();
        
        fotosSeleccionadas.forEach(file => {
            dataTransfer.items.add(file);
        });
        
        input.files = dataTransfer.files;
        mostrarPreview();
    }

    /**
     * Actualiza el contador de fotos con iconografía accesible
     */
    function actualizarEstadoFotos(contador, total) {
        if (!contador) {
            return;
        }

        const faltan = Math.max(0, 3 - total);
        const plural = total === 1 ? '' : 's';

        if (total === 0) {
            contador.style.color = 'var(--pp-coffee-mid)';
            contador.innerHTML = '<i class="bi bi-card-image me-1" aria-hidden="true"></i><span class="visually-hidden">Estado de carga de fotos</span>0 / mín. 3';
            return;
        }

        if (faltan > 0) {
            contador.style.color = 'var(--pp-terracotta)';
            contador.innerHTML = `<i class="bi bi-exclamation-circle-fill me-1" aria-hidden="true"></i><span class="visualmente-hidden">Estado de carga de fotos</span>${total} foto${plural} seleccionada${plural} · faltan ${faltan} para el mínimo de 3`;
        } else {
            contador.style.color = 'var(--pp-sage)';
            contador.innerHTML = `<i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i><span class="visualmente-hidden">Estado de carga de fotos</span>${total} foto${plural} seleccionada${plural} · requisito cumplido`;
        }
    }
</script>
@endpush
