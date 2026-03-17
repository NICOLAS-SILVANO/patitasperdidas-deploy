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
    $ubicacionTexto = $reporte->ubicacion_perdida;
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
            @if($mascota->foto_url || $fotos->count() > 0)
                {{-- Carrusel con todas las fotos --}}
                <div id="{{ $idCarrusel }}" class="carousel slide h-100" data-bs-ride="carousel">
                    <div class="carousel-inner h-100">
                        {{-- Foto principal de la mascota primero --}}
                        <div class="carousel-item active h-100">
                            @if($mascota->foto_url)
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
                                <div style="width: 100%; height: 100%; position: relative; background: linear-gradient(135deg, var(--pp-sage) 0%, var(--pp-clay) 100%); display: flex; flex-direction: column; justify-content: center; padding: 2rem; color: white;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 1.1rem; font-weight: 700;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                        </svg>
                                        Última ubicación registrada
                                    </div>
                                    <p style="margin: 1rem 0 0 0; font-size: 1rem; line-height: 1.5; color: rgba(255,255,255,0.9);">
                                        {{ $ubicacionTexto ?? 'Sin detalle disponible' }}
                                    </p>
                                    <div style="margin-top: 1.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Coordenadas aproximadas</div>
                                    <p style="margin: 0.25rem 0 0 0; font-size: 0.95rem;">
                                        Lat {{ number_format($reporte->latitud, 5) }} • Lng {{ number_format($reporte->longitud, 5) }}
                                    </p>
                                    <div style="position: absolute; inset: 0; background: radial-gradient(circle at top, rgba(255,255,255,0.15), transparent 55%); pointer-events: none;"></div>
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
            @if($reporte->recompensa && $reporte->monto_recompensa)
                <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                    <span class="badge" style="background-color: var(--pp-honey); color: white; font-size: 0.85rem; font-weight: 700; padding: 0.6rem 1.2rem; border-radius: 25px; box-shadow: 0 4px 12px rgba(227, 181, 89, 0.4);">
                        Recompensa: ${{ number_format($reporte->monto_recompensa, 2) }}
                    </span>
                </div>
            @endif

            {{-- Contador de fotos y mapa --}}
            @if($fotos->count() > 0 || $tieneUbicacion)
                <div style="position: absolute; bottom: 20px; right: 20px; z-index: 10;">
                    <span class="badge" style="background-color: rgba(255, 255, 255, 0.95); color: var(--pp-coffee-base); font-size: 0.8rem; font-weight: 600; padding: 0.5rem 1rem; border-radius: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        @if($mascota->foto_url)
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
                            {{ $ubicacionTexto ?? 'Ubicación no especificada' }}
                        </span>
                        <span style="color: var(--pp-terracotta); font-size: 0.95rem; font-weight: 700;">
                            {{ $reporte->fecha_extravio ? $reporte->fecha_extravio->diffForHumans() : 'Fecha no especificada' }}
                        </span>
                    </div>
                </div>

                {{-- Datos principales en grid --}}
                <div class="mb-4">
                    <h5 style="color: var(--pp-caramel); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                        Detalles del reporte
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-caramel);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Fecha del extravío</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ optional($reporte->fecha_extravio)->format('d/m/Y') ?? 'Sin dato' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-caramel);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Lleva collar</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $reporte->lleva_collar ? 'Sí' : 'No' }}
                                </div>
                                <small style="color: var(--pp-coffee-mid); font-size: 0.75rem;">
                                    {{ $reporte->descripcion_collar ?? 'Sin descripción adicional' }}
                                </small>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-honey);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Recompensa</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $reporte->recompensa ? '$' . number_format($reporte->monto_recompensa ?? 0, 2) : 'Sin recompensa' }}
                                </div>
                                @if($reporte->recompensa)
                                    <small style="color: var(--pp-coffee-mid); font-size: 0.75rem;">Método: {{ $reporte->metodo_pago_recomp ?? 'No especificado' }}</small>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-clay);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Método de pago sugerido</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $reporte->metodo_pago_recomp ?? 'No especificado' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="p-3" style="background: linear-gradient(135deg, var(--pp-sand) 0%, rgba(250, 241, 233, 0.5) 100%); border-radius: 12px; border-left: 4px solid var(--pp-terracotta);">
                                <small style="color: var(--pp-coffee-mid); font-size: 0.7rem; text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 4px;">Contacto</small>
                                <div style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">
                                    {{ $reporte->contacto_nombre ?? 'Sin nombre' }}
                                </div>
                                <a href="mailto:{{ $reporte->contacto_correo ?? '' }}" style="color: var(--pp-coffee-mid); font-weight: 600; text-decoration: underline;">
                                    {{ $reporte->contacto_correo ?? 'Sin correo' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Descripción --}}
                @if($reporte->descripcion)
                    <div class="mb-4">
                        <div class="p-3" style="background-color: rgba(245, 224, 215, 0.3); border-left: 4px solid var(--pp-terracotta); border-radius: 10px;">
                            <small style="color: var(--pp-terracotta); font-weight: 700; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 6px;">
                                ¿Cómo se perdió?
                            </small>
                            <p class="mb-0" style="color: var(--pp-coffee-base); font-size: 0.95rem; line-height: 1.6;">
                                {{ Str::limit($reporte->descripcion, 180) }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Botones de acción --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 text-center" style="background: linear-gradient(135deg, var(--pp-caramel) 0%, var(--pp-honey) 100%); color: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(215, 154, 98, 0.3);">
                            <small style="font-size: 0.75rem; display: block; opacity: 0.9; font-weight: 600;">Contacto principal</small>
                            <strong style="font-size: 1.05rem; font-weight: 700; display: block;">{{ $reporte->contacto_nombre ?? 'Sin nombre' }}</strong>
                            <a href="mailto:{{ $reporte->contacto_correo ?? '' }}" style="color: white; opacity: 0.9; text-decoration: underline; font-weight: 600;">
                                {{ $reporte->contacto_correo ?? 'Sin correo' }}
                            </a>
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
