{{--
    Componente Card de Reporte de Mascota Perdida  
    Layout horizontal rectangular grande con carrusel de imágenes y mapa
--}}
@props(['reporte'])

@php
    $mascota = $reporte->mascota;
    $fotos = $reporte->fotos;
    $idCarrusel = 'carrusel-' . $reporte->id;
    $tieneUbicacion = $reporte->latitud && $reporte->longitud;
@endphp

{{-- Si no hay mascota asociada, no mostrar el card --}}
@if(!$mascota)
    <div class="alert alert-warning" style="max-width: 1200px; margin: auto;">
        <strong>Error:</strong> Este reporte no tiene una mascota asociada. Por favor, contacta al administrador.
    </div>
@else
<div class="card border-0 mb-4" style="max-width: 800x; margin-left: auto; margin-right: auto; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 30px rgba(204, 85, 68, 0.15); background-color: white;">
    <div class="row g-0">
        {{-- Columna de imágenes con carrusel --}}
        <div class="col-md-5" style="position: relative; min-height: 450px;">
            @if($mascota->foto_principal || $fotos->count() > 0)
                {{-- Carrusel con todas las fotos --}}
                <div id="{{ $idCarrusel }}" class="carousel slide h-100" data-bs-ride="carousel">
                    <div class="carousel-inner h-100">
                        {{-- Foto principal de la mascota primero --}}
                        <div class="carousel-item active h-100">
                            @if($mascota->foto_principal)
                                <img src="{{ $mascota->foto_url }}" 
                                     alt="{{ $mascota->nombre }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--pp-sand) 0%, var(--pp-honey) 100%); display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.5" viewBox="0 0 16 16">
                                        <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Fotos adicionales del reporte (solo fotos de mascota) --}}
                        @foreach($fotos->take(4) as $foto)
                            <div class="carousel-item h-100">
                                <img src="{{ asset('storage/' . $foto->ruta_foto) }}" 
                                     alt="Foto adicional de {{ $mascota->nombre }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @endforeach
                        
                        {{-- Mapa de ubicación donde se perdió --}}
                        @if($tieneUbicacion && $fotos->count() < 4)
                            <div class="carousel-item h-100">
                                <div style="width: 100%; height: 100%; position: relative;">
                                    @if(config('services.google_maps.api_key'))
                                        <iframe 
                                            width="100%" 
                                            height="100%" 
                                            frameborder="0" 
                                            style="border:0"
                                            referrerpolicy="no-referrer-when-downgrade"
                                            src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google_maps.api_key') }}&q={{ $reporte->latitud }},{{ $reporte->longitud }}&zoom=15"
                                            allowfullscreen>
                                        </iframe>
                                    @else
                                        {{-- Mapa estático sin API key --}}
                                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--pp-sage) 0%, var(--pp-clay) 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.8" viewBox="0 0 16 16">
                                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                            </svg>
                                            <p style="color: white; font-size: 1.2rem; font-weight: 600; margin-top: 1rem; text-align: center;">Ubicación registrada</p>
                                            <p style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin: 0; text-align: center;">{{ $reporte->ubicacion_perdida }}</p>
                                        </div>
                                    @endif
                                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%); padding: 1.5rem; color: white;">
                                        <strong style="font-size: 0.9rem;">
                                            <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>
                                            Última ubicación vista
                                        </strong>
                                        <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem;">{{ $reporte->ubicacion_perdida }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Controles del carrusel --}}
                    @if($fotos->count() > 0)
                        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="prev" style="width: 10%;">
                            <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.6));"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide="next" style="width: 10%;">
                            <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.6));"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                        
                        {{-- Indicadores --}}
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide-to="0" class="active" aria-current="true"></button>
                            @foreach($fotos->take(4) as $index => $foto)
                                <button type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide-to="{{ $index + 1 }}"></button>
                            @endforeach
                            @if($tieneUbicacion && $fotos->count() < 4)
                                <button type="button" data-bs-target="#{{ $idCarrusel }}" data-bs-slide-to="{{ $fotos->count() + 1 }}"></button>
                            @endif
                        </div>
                    @endif
                </div>
            @else
                {{-- Fallback sin fotos --}}
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--pp-sand) 0%, var(--pp-honey) 100%); display: flex; align-items: center; justify-content: center; position: absolute; top: 0; left: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.5" viewBox="0 0 16 16">
                        <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                        <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                    </svg>
                </div>
            @endif
            
            {{-- Badge PERDIDA --}}
            <div style="position: absolute; top: 20px; right: 20px; z-index: 10;">
                <span class="badge" style="background-color: var(--pp-terracotta); color: white; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.2rem; border-radius: 25px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.4);">
                    PERDIDA
                </span>
            </div>

            {{-- Badge de recompensa --}}
            @if($reporte->ofrece_recompensa && $reporte->monto_recompensa > 0)
                <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                    <span class="badge" style="background-color: var(--pp-honey); color: white; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.2rem; border-radius: 25px; box-shadow: 0 4px 12px rgba(227, 181, 89, 0.4);">
                        Recompensa: ${{ number_format($reporte->monto_recompensa, 0) }}
                    </span>
                </div>
            @endif

            {{-- Contador de fotos y mapa --}}
            @if($fotos->count() > 0 || $tieneUbicacion)
                <div style="position: absolute; bottom: 20px; right: 20px; z-index: 10;">
                    <span class="badge" style="background-color: rgba(255, 255, 255, 0.95); color: var(--pp-coffee-base); font-size: 0.8rem; font-weight: 600; padding: 0.5rem 1rem; border-radius: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        @if($mascota->foto_principal)
                            {{ min($fotos->count() + 1, 5) }} {{ $tieneUbicacion ? '+ mapa' : '' }}
                        @else
                            {{ min($fotos->count(), 4) }} {{ $tieneUbicacion ? '+ mapa' : '' }}
                        @endif
                    </span>
                </div>
            @endif
        </div>

        {{-- Columna de contenido --}}
        <div class="col-md-7">
            <div class="p-4 p-lg-5">
                {{-- Header con nombre y ubicación --}}
                <div class="mb-4">
                    <h2 class="mb-2" style="color: var(--pp-coffee-base); font-weight: 800; font-size: 2.2rem; line-height: 1.2;">
                        {{ $mascota->nombre }}
                    </h2>
                    
                    <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
                        <span style="color: var(--pp-coffee-mid); font-size: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                            </svg>
                            {{ $reporte->ubicacion_perdida ?? 'Ubicación no especificada' }}
                        </span>
                        <span style="color: var(--pp-terracotta); font-size: 0.95rem; font-weight: 700;">
                            {{ $reporte->fecha_perdida ? $reporte->fecha_perdida->diffForHumans() : 'Fecha no especificada' }}
                        </span>
                    </div>
                </div>

                {{-- Datos principales en grid --}}
                <div class="mb-4">
                    <h5 style="color: var(--pp-caramel); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                        Datos para Identificar
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-caramel);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Tipo</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->especie ? ucfirst($mascota->especie->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>
                        
                        @if($mascota->raza)
                            <div class="col-6 col-md-4">
                                <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-honey);">
                                    <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Raza</small>
                                    <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                        {{ Str::limit($mascota->raza, 20) }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-sage);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Color</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ ucfirst($mascota->color_primario) }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-clay);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Sexo</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-terracotta);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Tamaño</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->tamaño ? ucfirst($mascota->tamaño->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-honey);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Edad</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $mascota->edad ? ucfirst($mascota->edad->value) : 'N/E' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Descripción --}}
                @if($reporte->descripcion_momento)
                    <div class="mb-4">
                        <div class="p-3" style="background-color: rgba(245, 224, 215, 0.3); border-left: 4px solid var(--pp-terracotta); border-radius: 10px;">
                            <small style="color: var(--pp-terracotta); font-weight: 700; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 6px;">
                                ¿Cómo se perdió?
                            </small>
                            <p class="mb-0" style="color: var(--pp-coffee-base); font-size: 0.95rem; line-height: 1.6;">
                                {{ Str::limit($reporte->descripcion_momento, 150) }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Botones de acción --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 text-center" style="background: linear-gradient(135deg, var(--pp-caramel) 0%, var(--pp-honey) 100%); color: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(215, 154, 98, 0.3);">
                            <small style="font-size: 0.75rem; display: block; opacity: 0.9; font-weight: 600;">Contacto</small>
                            <strong style="font-size: 1.2rem; font-weight: 700;">{{ $reporte->telefono_contacto_emergencia }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('reportes.show', $reporte) }}" 
                           class="btn w-100"
                           style="background-color: var(--pp-terracotta); color: white; font-weight: 700; border: none; padding: 1rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.3);">
                            Ver Detalles
                        </a>
                    </div>
                    <div class="col-md-4">
                        <button type="button" 
                                class="btn w-100"
                                style="background-color: var(--pp-honey); color: white; font-weight: 700; border: none; padding: 1rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(227, 181, 89, 0.3);">
                            Reportar Avistamiento
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
