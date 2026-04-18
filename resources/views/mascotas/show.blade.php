@extends('layouts.app')

@section('title', $mascota->nombre . ' - Detalles - ' . config('app.name'))

@php
    // Obtener el reporte activo de pérdida si existe
    $reporteActivo = $mascota->reporteActivo();
@endphp

@if($reporteActivo && $reporteActivo->latitud && $reporteActivo->longitud)
    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin="" />
    <style>
        #mapaMascota {
            width: 100%;
            height: 360px;
            border-radius: 16px;
            border: 2px solid rgba(47, 28, 18, 0.12);
            box-shadow: 0 12px 25px rgba(47, 28, 18, 0.1);
        }
    </style>
    @endpush
@endif

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                {{-- Card de detalles --}}
                <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                    
                    {{-- Header con nombre y estado --}}
                    <div class="card-header border-0" style="background: var(--pp-coffee-base); padding: 2rem;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="text-white mb-1" style="font-size: 2rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">{{ $mascota->nombre }}</h1>
                                <p class="text-white-50 mb-0" style="font-size: 0.95rem;">Información completa de la mascota</p>
                            </div>
                            @if($mascota->estaPerdida() && $reporteActivo)
                                <span class="badge" style="background-color: rgba(204, 85, 68, 0.95); color: white; font-size: 0.9rem; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 25px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(204, 85, 68, 0.3);">
                                    Perdida
                                </span>
                            @elseif($mascota->fueEncontrada())
                                <span class="badge" style="background-color: rgba(145, 168, 124, 0.95); color: white; font-size: 0.9rem; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 25px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(145, 168, 124, 0.3);">
                                    Encontrada
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body" style="padding: 2rem;">
                        
                        {{-- Foto principal --}}
                        @if($mascota->foto_url)
                            <div class="text-center mb-4">
                                <img id="fotoPrincipalDetalle" src="{{ $mascota->foto_url }}" 
                                     alt="{{ $mascota->nombre }}"
                                     style="width: 100%; max-width: 700px; height: auto; max-height: 400px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                            </div>
                        @endif

                        {{-- Galería de fotos adicionales --}}
                        @if($mascota->fotos->count() > 1)
                            <div class="mb-4">
                                <h5 class="mb-3" style="color: var(--pp-coffee-base); font-weight: 700; font-size: 1rem;">Más fotos</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($mascota->fotos as $foto)
                                        <img src="{{ Storage::url($foto->url_foto) }}"
                                             alt="Foto {{ $loop->iteration }} de {{ $mascota->nombre }}"
                                             class="rounded"
                                             style="width: 110px; height: 90px; object-fit: cover; border: 2px solid rgba(0,0,0,0.1); cursor: pointer;"
                                             onclick="const principal = document.getElementById('fotoPrincipalDetalle'); if(principal){ principal.src = this.src; }">
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Recompensa (si existe) --}}
                        @if($reporteActivo && $reporteActivo->recompensa)
                            <div class="alert mb-4" style="background-color: #fff8e6; border: 2px solid var(--pp-honey); border-radius: 12px; padding: 1.25rem;">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="background-color: var(--pp-honey); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 16 16">
                                            <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="mb-1" style="color: var(--pp-coffee-dark); font-weight: 700;">Recompensa Ofrecida</h5>
                                        <p class="mb-0" style="font-size: 1.5rem; font-weight: 700; color: var(--pp-honey);">
                                            ${{ number_format($reporteActivo->monto_recompensa ?? 0, 2) }}
                                        </p>
                                        @if($reporteActivo->metodo_pago_recomp)
                                            <small style="color: var(--pp-coffee-mid); font-weight: 600;">
                                                Método: {{ $reporteActivo->metodo_pago_recomp }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Sección: Información Básica --}}
                        <h4 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.3rem; border-bottom: 2px solid var(--pp-cream); padding-bottom: 0.5rem;">
                            Información Básica
                        </h4>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Tipo</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->especie ? ucfirst($mascota->especie->value) : 'No especificado' }}</div>
                                </div>
                            </div>
                            
                            @if($mascota->raza)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Raza</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->raza }}</div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-sage);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Sexo</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'No especificado' }}</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-terracotta);">
                                    <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Color Primario</div>
                                    <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst($mascota->color_primario) }}</div>
                                </div>
                            </div>
                            
                            @if($mascota->color_secundario)
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                        <div style="font-size: 0.75rem; color: var(--pp-coffee-mid); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 4px;">Color Secundario</div>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 600; font-size: 1.1rem;">{{ ucfirst($mascota->color_secundario) }}</div>
                                    </div>
                                </div>
                            @endif

                        </div>

                        {{-- Información de Pérdida --}}
                        @if($mascota->estaPerdida() && $reporteActivo)
                            <div class="mb-4">
                                <h4 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.3rem; border-bottom: 2px solid var(--pp-cream); padding-bottom: 0.5rem;">
                                    Reporte de pérdida
                                </h4>
                                <div class="p-4 rounded" style="background-color: #fff5f5; border-left: 4px solid var(--pp-terracotta);">
                                    <small style="font-size: 0.75rem; text-transform: uppercase; color: var(--pp-terracotta); font-weight: 700;">Descripción</small>
                                    <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">
                                        {{ $reporteActivo->descripcion }}
                                    </p>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-sage);">
                                        <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Fecha del extravío</small>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                            {{ optional($reporteActivo->fecha_extravio)->format('d/m/Y') ?? 'Sin dato' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                        <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Lleva collar</small>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                            {{ $reporteActivo->lleva_collar ? 'Sí' : 'No' }}
                                        </div>
                                        <small style="color: var(--pp-coffee-mid);">{{ $reporteActivo->descripcion_collar ?? 'Sin descripción adicional' }}</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                        <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Recompensa</small>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                            {{ $reporteActivo->recompensa ? 'Sí ofrece recompensa' : 'Sin recompensa' }}
                                        </div>
                                        @if($reporteActivo->recompensa)
                                            <small style="color: var(--pp-coffee-mid);">${{ number_format($reporteActivo->monto_recompensa ?? 0, 2) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-clay);">
                                        <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Método de pago sugerido</small>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.05rem;">
                                            {{ $reporteActivo->metodo_pago_recomp ?? 'No especificado' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-terracotta);">
                                        <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Datos de contacto</small>
                                        <div style="color: var(--pp-coffee-dark); font-weight: 700;">{{ $reporteActivo->contacto_nombre }}</div>
                                        <a href="mailto:{{ $reporteActivo->contacto_correo }}" style="color: var(--pp-coffee-mid); text-decoration: underline; font-weight: 600;">
                                            {{ $reporteActivo->contacto_correo }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                            @if($reporteActivo->latitud && $reporteActivo->longitud)
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--pp-coffee-base); font-weight: 700;">Ubicación aproximada</h5>
                                    <div class="p-3 rounded mb-3" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                        <strong style="color: var(--pp-coffee-dark);">{{ $reporteActivo->ubicacion_perdida ?? 'Sin información disponible' }}</strong>
                                        @if($reporteActivo->direccion_manual)
                                            <div class="mt-2 text-muted" style="font-size: 0.9rem;">
                                                @if($reporteActivo->calle)
                                                    <div><strong>Calle:</strong> {{ $reporteActivo->calle }}</div>
                                                @endif
                                                @if($reporteActivo->colonia)
                                                    <div><strong>Colonia:</strong> {{ $reporteActivo->colonia }}</div>
                                                @endif
                                                @if($reporteActivo->estado_rep)
                                                    <div><strong>Estado:</strong> {{ $reporteActivo->estado_rep }}</div>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="d-flex flex-wrap gap-3 mt-2" style="color: var(--pp-coffee-mid); font-size: 0.9rem;">
                                            <span>
                                                Método: {{ $reporteActivo->metodo_ubicacion === 'gps' ? 'GPS del dispositivo' : 'Selección manual' }}
                                            </span>
                                            @if($reporteActivo->precision_metros)
                                                <span>Precisión: ±{{ number_format($reporteActivo->precision_metros, 2) }} m</span>
                                            @endif
                                            <span>Lat: {{ number_format($reporteActivo->latitud, 6) }}</span>
                                            <span>Lng: {{ number_format($reporteActivo->longitud, 6) }}</span>
                                        </div>
                                    </div>
                                    <div class="rounded overflow-hidden">
                                        <div id="mapaMascota"></div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        {{-- Información de Adopción --}}
                        @if($mascota->estaEnAdopcion() && $mascota->adopcion)
                            <div class="mb-4">
                                <h4 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.3rem; border-bottom: 2px solid var(--pp-cream); padding-bottom: 0.5rem;">
                                    Información de Adopción
                                </h4>

                                <div class="p-4 rounded mb-4" style="background-color: #f5f9f6; border-left: 4px solid var(--pp-sage);">
                                    <small style="font-size: 0.75rem; text-transform: uppercase; color: var(--pp-sage); font-weight: 700;">Motivo</small>
                                    <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">
                                        {{ $mascota->adopcion->motivo }}
                                    </p>
                                </div>

                                <div class="p-4 rounded mb-4" style="background-color: #f5f9f6; border-left: 4px solid var(--pp-sage);">
                                    <small style="font-size: 0.75rem; text-transform: uppercase; color: var(--pp-sage); font-weight: 700;">Descripción de la mascota</small>
                                    <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">
                                        {{ $mascota->adopcion->descripcion }}
                                    </p>
                                </div>

                                <h5 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 600;">Condiciones del hogar</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Convive con niños</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ $mascota->adopcion->convive_ninos ? '✓ Sí' : '✗ No' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Convive con otras mascotas</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ $mascota->adopcion->convive_mascotas ? '✓ Sí' : '✗ No' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Nivel de actividad</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ ucfirst($mascota->adopcion->nivel_actividad ?? 'No especificado') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-honey);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Ambiente ideal</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ $mascota->adopcion->ambiente_ideal ?? 'No especificado' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-terracotta);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Requiere patio</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ $mascota->adopcion->requiere_patio ? '✓ Sí' : '✗ No' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-terracotta);">
                                            <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Requiere experiencia</small>
                                            <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                {{ $mascota->adopcion->requiere_experiencia ? '✓ Sí' : '✗ No' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($mascota->adopcion->requisitos_adoptante)
                                    <div class="p-4 rounded mb-4" style="background-color: #f5f9f6; border-left: 4px solid var(--pp-sage);">
                                        <small style="font-size: 0.75rem; text-transform: uppercase; color: var(--pp-sage); font-weight: 700;">Requisitos del adoptante</small>
                                        <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">
                                            {{ $mascota->adopcion->requisitos_adoptante }}
                                        </p>
                                    </div>
                                @endif

                                @if($mascota->adopcion->fecha_entrega)
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-clay);">
                                                <small style="color: var(--pp-coffee-mid); font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Fecha estimada de entrega</small>
                                                <div style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.1rem;">
                                                    {{ $mascota->adopcion->fecha_entrega->format('d/m/Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($mascota->adopcion->notas_entrega)
                                    <div class="p-4 rounded mb-4" style="background-color: #f5f9f6; border-left: 4px solid var(--pp-sage);">
                                        <small style="font-size: 0.75rem; text-transform: uppercase; color: var(--pp-sage); font-weight: 700;">Notas de entrega</small>
                                        <p class="mb-0" style="color: var(--pp-coffee-dark); line-height: 1.7;">
                                            {{ $mascota->adopcion->notas_entrega }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Botones de acción --}}
                        @if(!($mascota->estaEnAdopcion() && request('from') === 'adopciones'))
                        <div class="d-flex flex-column flex-md-row gap-2 mt-4 pt-3" style="border-top: 1px solid #e9ecef;">
                            <a href="{{ route('mascotas.edit', $mascota) }}" 
                               class="btn flex-fill"
                               style="background-color: var(--pp-caramel); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px;">
                                Editar Información
                            </a>
                            <button type="button" 
                                    class="btn flex-fill"
                                    style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px;"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEliminarMascota">
                                Eliminar Mascota
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de confirmación para eliminar --}}
@if(!($mascota->estaEnAdopcion() && request('from') === 'adopciones'))
<div class="modal fade" id="modalEliminarMascota" tabindex="-1" aria-labelledby="modalEliminarMascotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarMascotaLabel">
                    <i class="bi bi-box-arrow-right me-2"></i>Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-warning" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M5.5 5.5A.5.5 0 0 1 6 5h4a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5H6a.5.5 0 0 1-.5-.5v-8z"/>
                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3h11V2h-11v1z"/>
                    </svg>
                </div>
                <h6 class="text-center mb-3">¿Estás seguro?</h6>
                <p class="text-muted text-center mb-3">Estás a punto de eliminar a <strong>{{ $mascota->nombre }}</strong>. Esta acción no se puede deshacer.</p>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-info-circle-fill me-2" aria-hidden="true"></i>
                    <small>Nota: Si esta mascota tiene reportes de pérdida asociados, también serán eliminados.</small>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Sí, Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Scripts para el mapa interactivo --}}
@if($reporteActivo && $reporteActivo->latitud && $reporteActivo->longitud)
    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ $reporteActivo->latitud }};
            const lng = {{ $reporteActivo->longitud }};
            const map = L.map('mapaMascota').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`Última ubicación aproximada de {{ $mascota->nombre }}`).openPopup();
        });
    </script>
    @endpush
@endif

@endsection
