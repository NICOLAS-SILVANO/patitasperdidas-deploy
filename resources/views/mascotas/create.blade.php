@extends('layouts.app')

@section('title', 'Registrar Mascota - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title d-flex align-items-center gap-2">
                            <i class="bi bi-patch-plus-fill text-primary" aria-hidden="true"></i>
                            <span>Registra tu Mascota</span>
                        </h1>
                        <p class="mb-0 text-muted">Completa todos el registro, el primer paso para llevar el control de tu mascota.</p>
                    </div>

                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill text-danger" aria-hidden="true"></i>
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

                    @include('mascotas.partials.form', [
                        'formAction' => route('mascotas.store'),
                        'formMethod' => 'POST',
                        'submitLabel' => 'Registrar Mascota',
                        'submitIcon' => 'bi-cloud-upload-fill',
                        'photoRequired' => true,
                        'cancelRoute' => route('mascotas.index'),
                        'mascota' => null,
                        'especies' => $especies,
                        'sexos' => $sexos,
                    ])
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
