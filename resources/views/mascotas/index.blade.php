@extends('layouts.app')

@section('title', 'Mis Mascotas - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center mb-4">
            <div class="col-md-11">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 style="color: var(--pp-coffee-dark); font-size: 2.2rem; font-weight: 700; margin-bottom: 0.5rem;">Mis Mascotas</h1>
                        <p class="text-muted mb-0" style="font-size: 1rem;">Administra toda la información de tus mascotas</p>
                    </div>
                    <a href="{{ route('mascotas.create') }}" 
                       class="btn" 
                       style="background-color: var(--pp-caramel); color: white; font-weight: 600; padding: 0.9rem 2rem; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);">
                        + Registrar Mascota
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-11">
                @if($mascotas->count() > 0)
                    <div class="row g-4">
                        @foreach($mascotas as $mascota)
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-0 h-100" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                                    
                                    {{-- Foto con badge de estado --}}
                                    <div style="position: relative; height: 240px; overflow: hidden;">
                                        @if($mascota->foto_principal)
                                            <img src="{{ $mascota->foto_url }}" 
                                                 alt="{{ $mascota->nombre }}"
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div style="width: 100%; height: 100%; background: var(--pp-honey-light); display: flex; align-items: center; justify-content: center;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="white" opacity="0.6" viewBox="0 0 16 16">
                                                    <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5z"/>
                                                    <path d="M8 7c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        {{-- Badge de estado --}}
                                        <div style="position: absolute; top: 12px; right: 12px;">
                                            @if($mascota->estaPerdida() && $mascota->reporteActivo())
                                                <span class="badge" style="background-color: rgba(204, 85, 68, 0.95); color: white; font-size: 0.75rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 20px;">
                                                    Perdida
                                                </span>
                                            @elseif($mascota->fueEncontrada())
                                                <span class="badge" style="background-color: rgba(145, 168, 124, 0.95); color: white; font-size: 0.75rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 20px;">
                                                    Encontrada
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Contenido de la card --}}
                                    <div class="card-body" style="padding: 1.5rem;">
                                        <h5 class="card-title mb-3" style="color: var(--pp-coffee-dark); font-weight: 700; font-size: 1.4rem;">
                                            {{ $mascota->nombre }}
                                        </h5>

                                        {{-- Info --}}
                                        <div class="d-flex flex-column gap-2 mb-3">
                                            <div class="p-3 rounded" style="background-color: #f8f6f3;">
                                                <div style="font-size: 0.7rem;">Tipo y Raza</div>
                                                <div>
                                                    {{ $mascota->especie ? ucfirst($mascota->especie->value) : 'No especificado' }}
                                                    @if($mascota->raza) - {{ $mascota->raza }}@endif
                                                </div>
                                            </div>

                                            <div class="p-3 rounded" style="background-color: #f8f6f3;">
                                                <div style="font-size: 0.7rem;">Edad y Sexo</div>
                                                <div>
                                                    {{ $mascota->edad ? ucfirst($mascota->edad->value) : 'No especificada' }}
                                                    - {{ $mascota->sexo ? ucfirst($mascota->sexo->value) : 'N/E' }}
                                                </div>
                                            </div>

                                            <div class="p-3 rounded" style="background-color: #f8f6f3;">
                                                <div style="font-size: 0.7rem;">Tamaño y Color</div>
                                                <div>
                                                    {{ $mascota->tamaño ? ucfirst(str_replace('pequeno', 'pequeño', $mascota->tamaño->value)) : 'N/E' }}
                                                    - {{ ucfirst($mascota->color_primario) }}
                                                </div>
                                            </div>
                                        </div>

                                        {{-- BOTONES --}}
                                        <a href="{{ route('mascotas.show', $mascota) }}" 
                                           class="btn btn-sm w-100"
                                           style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                            Ver Detalles
                                        </a>

                                        {{-- SI ESTA REGISTRADA --}}
                                        @if($mascota->estaRegistrada())
                                            <a href="{{ route('mascotas.reportar-perdida', $mascota) }}" 
                                               class="btn btn-sm w-100 mt-2"
                                               style="background-color: var(--pp-terracotta); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Reportar como Perdida
                                            </a>
                                        @endif

                                        {{-- SI ESTA PERDIDA --}}
                                        @if($mascota->estaPerdida())
                                            <a href="{{ route('mascotas.dar-adopcion', $mascota) }}" 
                                               class="btn btn-sm w-100 mt-2"
                                               style="background-color: #6c9f6c; color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                                <i class="bi bi-heart-fill me-1"></i> Dar en Adopción
                                            </a>

                                            <form action="{{ route('mascotas.marcar-recuperada', $mascota) }}" method="POST" class="mt-2">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm w-100"
                                                        style="background-color: var(--pp-sage); color: white; font-weight: 600; border: none; padding: 0.7rem; border-radius: 8px; font-size: 0.85rem;">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Reportar como Recuperada
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                @else
                    <div class="text-center py-5">
                        <h3>No tienes mascotas registradas</h3>
                        <a href="{{ route('mascotas.create') }}" class="btn btn-primary mt-3">
                            Registrar Mascota
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12) !important;
}
</style>

@endsection