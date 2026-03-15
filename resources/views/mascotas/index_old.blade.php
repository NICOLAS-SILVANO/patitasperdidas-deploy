@extends('layouts.app')

@section('title', 'Tus Mascotas - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="auth-card__title mb-2" style="font-size: 2rem; color: var(--pp-coffee-dark);">Tus Mascotas</h1>
                <p class="text-muted mb-0">Administra la información de tus mascotas registradas</p>
            </div>

            @if($mascotas->count() > 0)
            <a href="{{ route('mascotas.create') }}" 
               class="btn"
               style="background-color: var(--pp-coffee-base); color: var(--pp-cream); font-weight: 600; border: none; padding: 0.75rem 1.5rem; border-radius: 50px;">
                Registrar Mascota
            </a>
            @endif
        </div>

        {{-- Mensaje --}}
        @if(session('success'))
        <div class="perfil-alert perfil-alert--success">
            {{ session('success') }}
        </div>
        @endif

        {{-- GRID --}}
        @if($mascotas->count() > 0)
        <div class="row g-4">

            @foreach($mascotas as $mascota)

            <div class="col-12 col-md-6 col-lg-4">

                <div class="auth-card" style="height:100%; overflow:hidden;">

                    {{-- FOTO --}}
                    <div style="position:relative">

                        @if($mascota->foto_principal)
                        <img src="{{ $mascota->foto_url }}"
                             alt="{{ $mascota->nombre }}"
                             style="width:100%; height:200px; object-fit:cover;">
                        @else
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='200' viewBox='0 0 400 200'%3E%3Crect fill='%23f6ede3' width='400' height='200'/%3E%3C/svg%3E"
                             style="width:100%; height:200px; object-fit:cover;">
                        @endif

                        {{-- BADGE --}}
                        @if($mascota->estado === 'perdida')
                        <span class="badge position-absolute top-0 end-0 m-3"
                              style="background-color: var(--pp-terracotta); color:white;">
                              Perdida
                        </span>
                        @elseif($mascota->estado === 'encontrada')
                        <span class="badge position-absolute top-0 end-0 m-3"
                              style="background-color: var(--pp-sage); color:white;">
                              Encontrada
                        </span>
                        @endif

                    </div>

                    {{-- CONTENIDO --}}
                    <div class="p-3">

                        <h3 class="mb-3"
                            style="color: var(--pp-coffee-dark); font-size:1.4rem; font-weight:700;">
                            {{ $mascota->nombre }}
                        </h3>

                        <div class="mb-3">

                            <div class="d-flex mb-1">
                                <span style="min-width:70px; font-weight:600;">Tipo:</span>
                                <span>{{ ucfirst($mascota->tipo) }}</span>
                            </div>

                            @if($mascota->raza)
                            <div class="d-flex mb-1">
                                <span style="min-width:70px; font-weight:600;">Raza:</span>
                                <span>{{ $mascota->raza }}</span>
                            </div>
                            @endif

                            @if($mascota->sexo !== 'desconocido')
                            <div class="d-flex mb-1">
                                <span style="min-width:70px; font-weight:600;">Sexo:</span>
                                <span>{{ ucfirst($mascota->sexo) }}</span>
                            </div>
                            @endif

                            @if($mascota->color_primario)
                            <div class="d-flex mb-1">
                                <span style="min-width:70px; font-weight:600;">Color:</span>
                                <span>
                                    {{ ucfirst($mascota->color_primario) }}
                                    @if($mascota->color_secundario)
                                    , {{ ucfirst($mascota->color_secundario) }}
                                    @endif
                                </span>
                            </div>
                            @endif

                        </div>

                        {{-- BOTONES --}}
                        <div class="d-flex gap-2">

                            <a href="{{ route('mascotas.show', $mascota) }}"
                               class="btn btn-sm flex-fill"
                               style="background:var(--pp-honey); font-weight:600;">
                               Ver detalles
                            </a>

                            <a href="{{ route('mascotas.edit', $mascota) }}"
                               class="btn btn-sm flex-fill"
                               style="background:var(--pp-caramel); color:white; font-weight:600;">
                               Editar
                            </a>

                        </div>

                        {{-- BOTONES NUEVOS --}}
                        <div class="d-flex flex-column gap-2 mt-2">

                            <a href="{{ route('mascotas.reportar-perdida',$mascota) }}"
                               class="btn btn-sm w-100"
                               style="background:var(--pp-terracotta); color:white; font-weight:600;">
                               Reportar como Perdida
                            </a>

                            <a href="{{ route('mascotas.dar-adopcion',$mascota) }}"
                               class="btn btn-sm w-100"
                               style="background:var(--pp-sage); color:white; font-weight:600;">
                               Dar en Adopción
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>
        @endif

    </div>
</div>
@endsection