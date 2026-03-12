@extends('layouts.app')

@section('title', 'Solicitud en revisión - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <span style="font-size: 5rem;">⏳</span>
                <h1 class="fw-bold mt-3" style="color: var(--pp-primary);">Solicitud enviada</h1>
                <p class="text-muted fs-5 mb-4">
                    Estamos revisando tu pago y los datos de tu negocio.<br>
                    Te notificaremos en <strong>24–48 horas hábiles</strong>.
                </p>

                <div class="auth-card text-start mb-4">
                    <h6 class="fw-semibold mb-3">Estado de tu solicitud</h6>

                    {{-- Paso 1 --}}
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width: 32px; height: 32px; min-width: 32px; background: var(--pp-sage);">✓</div>
                        <div>
                            <div class="fw-semibold">Datos del negocio</div>
                            <div class="text-muted small">Información registrada correctamente</div>
                        </div>
                    </div>

                    {{-- Paso 2 --}}
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width: 32px; height: 32px; min-width: 32px; background: var(--pp-sage);">✓</div>
                        <div>
                            <div class="fw-semibold">Comprobante enviado</div>
                            <div class="text-muted small">Tu pago está siendo verificado</div>
                        </div>
                    </div>

                    {{-- Paso 3 --}}
                    <div class="d-flex gap-3 align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                             style="width: 32px; height: 32px; min-width: 32px; background: #e9ecef; color: #6c757d;">3</div>
                        <div>
                            <div class="fw-semibold text-muted">Aprobación del administrador</div>
                            <div class="text-muted small">Pendiente · en 24–48 horas hábiles</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('mascotas.index') }}" class="btn btn-outline-secondary">
                        Mis mascotas
                    </a>
                    <a href="{{ route('perfil.ver') }}" class="btn btn-primary">
                        Mi perfil
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
