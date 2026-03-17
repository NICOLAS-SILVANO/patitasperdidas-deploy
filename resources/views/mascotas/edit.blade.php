@extends('layouts.app')

@section('title', 'Editar ' . $mascota->nombre . ' - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title d-flex align-items-center gap-2">
                            <i class="bi bi-pencil-square text-primary" aria-hidden="true"></i>
                            <span>Actualiza la información de {{ $mascota->nombre }}</span>
                        </h1>
                        <!-- <p class="mb-0 text-muted">Modifica los mismos datos oficiales que usaste al registrarla.</p> -->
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
                        'formAction' => route('mascotas.update', $mascota),
                        'formMethod' => 'PUT',
                        'submitLabel' => 'Guardar cambios',
                        'submitIcon' => 'bi-save-fill',
                        'photoRequired' => false,
                        'cancelRoute' => route('mascotas.show', $mascota),
                        'mascota' => $mascota,
                        'especies' => $especies,
                        'sexos' => $sexos,
                        'isEdit' => true,
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
