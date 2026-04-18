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
                            @endphp

                            <div class="col-md-6 col-lg-4">
                                <article class="mascota-card">

                                    {{-- IMAGEN --}}
                                    <div class="mascota-card__media">

                                        @if($mascota->foto_url)
                                            <img src="{{ $mascota->foto_url }}" alt="{{ $mascota->nombre }}">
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

                                        <a href="{{ route('mascotas.show', $mascota) }}?from=adopciones"
                                           class="mascota-card__btn mascota-card__btn--primary">
                                            <i class="bi bi-eye"></i>
                                            <span>Ver Detalles</span>
                                        </a>

                                        {{-- BOTÓN MODAL--}}
                                        <button type="button"
                                            class="mascota-card__btn mascota-card__btn--success mascota-card__btn--full"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAdopcion"
                                            data-nombre="{{ $mascota->usuario->name ?? '' }}"
                                            data-email="{{ $mascota->usuario->email ?? '' }}"
                                            data-telefono="{{ $mascota->usuario->telefono ?? '' }}">
                                            
                                            <i class="bi bi-heart-fill"></i>
                                            <span>Solicitar Adopción</span>
                                        </button>

                                    </div>

                                </article>
                            </div>

                            @endif
                        @endforeach

                    </div>

                @else

                    <div class="text-center py-5">
                        <h3>No hay mascotas en adopción</h3>
                        <p class="text-muted">Vuelve más tarde o registra una mascota</p>
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

        {{--  MODAL DE ADOPCIÓN --}}
        <div class="modal fade" id="modalAdopcion" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0" style="background-color: var(--color-text); color: white;">
                    <h5 class="modal-title">
                        <i class="bi bi-heart-fill"></i> Solicitar adopción
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input id="modalNombre" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input id="modalEmail" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input id="modalTelefono" class="form-control" readonly>
                        </div>

                        <div class="alert alert-info mt-3">
                            Contacta directamente con el responsable para continuar con la adopción.
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Cerrar
                        </button>
                    </div>

                </div>
            </div>
        </div>
        @endsection

        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('modalAdopcion');

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                document.getElementById('modalNombre').value = button.getAttribute('data-nombre');
                document.getElementById('modalEmail').value = button.getAttribute('data-email');
                document.getElementById('modalTelefono').value = button.getAttribute('data-telefono');
            });
        });
        </script>
@endpush