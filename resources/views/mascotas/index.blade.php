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
                    <a href="{{ route('mascotas.create') }}" class="cta-pill">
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
                            @php
                                $estado = $mascota->estado_actual;
                                $estadoValor = $estado?->value ?? 'registrada';
                                $estadoTitulo = $estado?->etiqueta() ?? 'En Casa';
                                $estadoIcono = $estado?->icono() ?? 'bi-paw';
                                $especie = $mascota->especie?->etiqueta() ?? 'Sin especificar';
                                $colorPrimario = ucfirst($mascota->color_primario);
                                $colorSecundario = $mascota->color_secundario
                                    ? ucfirst($mascota->color_secundario)
                                    : 'No aplica';
                                $raza = $mascota->raza ?? 'Sin especificar';
                                $sexo = $mascota->sexo?->etiqueta() ?? 'Sin especificar';
                            @endphp

                            <div class="col-md-6 col-lg-4">
                                <article class="mascota-card" data-estado="{{ $estadoValor }}">

                                    {{-- IMAGEN --}}
                                    <div class="mascota-card__media">
                                        @if($mascota->foto_url)
                                            <img src="{{ $mascota->foto_url }}" alt="{{ $mascota->nombre }}" loading="lazy">
                                        @else
                                            <div class="mascota-card__media--placeholder">
                                                <i class="bi bi-camera"></i>
                                            </div>
                                        @endif

                                        <span class="mascota-card__chip">
                                            <i class="bi {{ $estadoIcono }}"></i>
                                            {{ $estadoTitulo }}
                                        </span>
                                    </div>

                                    {{-- INFO --}}
                                    <div class="mascota-card__body">
                                        <div class="mascota-card__summary">
                                            <p class="mascota-card__eyebrow">Nombre de la mascota</p>
                                            <p class="mascota-card__name">{{ $mascota->nombre }}</p>
                                        </div>

                                        <div class="mascota-card__details">

                                            <div class="mascota-card__detail">
                                                <span class="mascota-card__detail-label">Especie</span>
                                                <span class="mascota-card__detail-value">{{ $especie }}</span>
                                            </div>

                                            <div class="mascota-card__detail">
                                                <span class="mascota-card__detail-label">Raza</span>
                                                <span class="mascota-card__detail-value">{{ $raza }}</span>
                                            </div>

                                            <div class="mascota-card__detail">
                                                <span class="mascota-card__detail-label">Sexo</span>
                                                <span class="mascota-card__detail-value">{{ $sexo }}</span>
                                            </div>

                                            <div class="mascota-card__detail">
                                                <span class="mascota-card__detail-label">Color primario</span>
                                                <span class="mascota-card__detail-value">{{ $colorPrimario }}</span>
                                            </div>

                                            <div class="mascota-card__detail">
                                                <span class="mascota-card__detail-label">Color secundario</span>
                                                <span class="mascota-card__detail-value">{{ $colorSecundario }}</span>
                                            </div>

                                        </div>
                                    </div>

                                    {{-- ACCIONES --}}
                                    <div class="mascota-card__actions">

                                        <a href="{{ route('mascotas.show', $mascota) }}"
                                           class="mascota-card__btn mascota-card__btn--primary">
                                            <i class="bi bi-folder2-open"></i>
                                            <span>Ver Detalles</span>
                                        </a>

                                        @if($mascota->estaPerdida())
                                            <form action="{{ route('mascotas.marcar-recuperada', $mascota) }}" method="POST" class="w-100">
                                                @csrf
                                                <button type="submit" class="mascota-card__btn mascota-card__btn--success w-100">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    <span>Reportar Encontrada</span>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('mascotas.reportar-perdida', $mascota) }}"
                                               class="mascota-card__btn mascota-card__btn--alert">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                <span>Reportar Pérdida</span>
                                            </a>
                                        @endif

                                        {{-- BOTÓN MODAL --}}
                                        @if($mascota->estaEnAdopcion())
                                            <button type="button"
                                                class="mascota-card__btn mascota-card__btn--alert w-100"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEliminarAdopcion{{ $mascota->id }}">
                                                
                                                <i class="bi bi-trash"></i>
                                                <span>Eliminar Adopción</span>
                                            </button>
                                        @else
                                            <a href="{{ route('mascotas.dar-adopcion', $mascota) }}"
                                               class="mascota-card__btn mascota-card__btn--ghost mascota-card__btn--full">
                                                <i class="bi bi-heart-fill"></i>
                                                <span>Reportar en Adopción</span>
                                            </a>
                                        @endif

                                    </div>

                                </article>
                            </div>

                            {{-- MODAL ELIMINAR ADOPCIÓN --}}
                            @if($mascota->estaEnAdopcion())
                            <div class="modal fade" id="modalEliminarAdopcion{{ $mascota->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header" style="background-color: var(--color-error); color: white;">
                                            <h5 class="modal-title">
                                                <i class="bi bi-trash"></i> Eliminar adopción
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">

                                            <div class="mb-3">
                                                <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3rem;"></i>
                                            </div>

                                            <h5>¿Estás seguro?</h5>

                                            <p class="text-muted">
                                                Estás a punto de eliminar la adopción de 
                                                <strong>{{ $mascota->nombre }}</strong>.
                                            </p>

                                            <div class="alert alert-warning">
                                                Esta acción no se puede deshacer.
                                            </div>

                                        </div>

                                        <div class="modal-footer justify-content-center">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>

                                            <form action="{{ route('adopciones.eliminar', $mascota) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-trash"></i> Sí, eliminar
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @endif

                        @endforeach
                    </div>

                @else
                    <div class="text-center py-5">
                        <h3>No tienes mascotas registradas</h3>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection