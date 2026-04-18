@extends('layouts.app')

@section('title', 'Adopciones - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">

        {{-- ENCABEZADO --}}
        <div class="row justify-content-center mb-4">
            <div class="col-md-11">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 style="color: var(--pp-coffee-dark); font-size: 2.2rem; font-weight: 700; margin-bottom: 0.5rem;">
                            Mascotas en Adopción
                        </h1>
                        <p class="text-muted mb-0" style="font-size: 1rem;">
                            Encuentra una mascota para adoptar
                        </p>
                    </div>

                    <a href="{{ route('mascotas.index') }}" class="cta-pill">
                        Ver mis mascotas
                    </a>
                </div>
            </div>
        </div>

        {{-- TARJETAS --}}
        <div class="row justify-content-center">
            <div class="col-md-11">

                @if(isset($adopciones) && $adopciones->count() > 0)

                    <div class="row g-4">

                        @foreach($adopciones as $adopcion)

                            @php
                                $mascota = $adopcion->mascota;
                            @endphp

                            @if($mascota)

                            @php
                                $especie = $mascota->especie?->etiqueta() ?? 'Sin especificar';
                                $raza = $mascota->raza ?? 'Sin especificar';
                                $sexo = $mascota->sexo?->etiqueta() ?? 'Sin especificar';

                                $colorPrimario = ucfirst($mascota->color_primario ?? 'N/A');
                                $colorSecundario = $mascota->color_secundario
                                    ? ucfirst($mascota->color_secundario)
                                    : 'No aplica';

                                // 🔥 FOTO CORREGIDA
                                $foto = $mascota->fotos->first();
                            @endphp

                            <div class="col-md-6 col-lg-4">
                                <article class="mascota-card">

                                    {{-- IMAGEN --}}
                                    <div class="mascota-card__media">

                                        @if($foto && $foto->ruta)
                                            <img src="{{ Storage::url($foto->ruta) }}"
                                                 alt="{{ $mascota->nombre }}"
                                                 loading="lazy">
                                        @else
                                            <div class="mascota-card__media--placeholder">
                                                <i class="bi bi-camera"></i>
                                            </div>
                                        @endif

                                        <span class="mascota-card__chip">
                                            <i class="bi bi-heart-fill"></i>
                                            En adopción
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
                                            <i class="bi bi-eye"></i>
                                            <span>Ver Detalles</span>
                                        </a>

                                        <a href="{{ route('adopciones.solicitar', $mascota) }}"
                                           class="mascota-card__btn mascota-card__btn--success mascota-card__btn--full">
                                            <i class="bi bi-heart-fill"></i>
                                            <span>Solicitar Adopción</span>
                                        </a>

                                    </div>

                                </article>
                            </div>

                            @endif

                        @endforeach

                    </div>

                @else

                    <div class="text-center py-5">
                        <h3>No hay mascotas en adopción</h3>
                        <p class="text-muted">Vuelve más tarde o registra una mascota para adopción</p>
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>
@endsection