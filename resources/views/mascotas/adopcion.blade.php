@extends('layouts.app')

@section('title', 'Dar Mascota en Adopción - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Dar Mascota en Adopción</h1>
                        <p class="text-muted mb-0">Completa la información para publicar la adopción</p>
                    </div>

                    {{-- INFORMACIÓN DE LA MASCOTA --}}
                    <div class="perfil-alert perfil-alert--success mb-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($mascota->foto_url)
                                <img src="{{ $mascota->foto_url }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:3px solid var(--pp-coffee-base);">
                            @endif

                            <div>
                                <h3 class="mb-1" style="color: var(--pp-coffee-dark); font-size: 1.3rem;">
                                    {{ $mascota->nombre }}
                                </h3>
                                <p class="mb-0" style="color: var(--pp-coffee-mid);">
                                    {{ $mascota->especie?->etiqueta() ?? 'No especificado' }}
                                    @if($mascota->raza) - {{ $mascota->raza }} @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- 🔥 ERRORES --}}
                    @if ($errors->any())
                        <div style="background:red;color:white;padding:10px;margin-bottom:15px;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mascotas.guardar-adopcion', $mascota) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- MOTIVO --}}
                        <div class="mb-4">
                            <label class="form-label">
                                Motivo de la adopción <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" name="motivo" rows="3" required>{{ old('motivo') }}</textarea>
                        </div>

                        {{-- DESCRIPCION --}}
                        <div class="mb-4">
                            <label class="form-label">
                                Descripción de la mascota <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" name="descripcion" rows="4" required>{{ old('descripcion') }}</textarea>
                        </div>

                        <hr class="my-4">

                        <h4 style="color:var(--pp-coffee-dark)">Condiciones del hogar</h4>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="convive_ninos" value="1">
                            <label class="form-check-label">Convive con niños</label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="convive_mascotas" value="1">
                            <label class="form-check-label">Convive con otras mascotas</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nivel de actividad</label>
                            <select name="nivel_actividad" class="form-control">
                                <option value="">Seleccionar</option>
                                <option value="sedentario">Sedentario</option>
                                <option value="moderado">Moderado</option>
                                <option value="activo">Activo</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ambiente ideal</label>
                            <input type="text" name="ambiente_ideal" class="form-control">
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="requiere_patio" value="1">
                            <label class="form-check-label">Requiere patio</label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="requiere_experiencia" value="1">
                            <label class="form-check-label">Requiere experiencia</label>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Requisitos del adoptante</label>
                            <textarea class="form-control" name="requisitos_adoptante" rows="3"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Fotos adicionales</label>
                            <input type="file" name="fotos_adicionales[]" multiple class="form-control">
                        </div>

                        <hr class="my-4">

                        <h4 style="color:var(--pp-coffee-dark)">Entrega</h4>

                        <div class="mb-3">
                            <label class="form-label">Fecha estimada</label>
                            <input type="date" name="fecha_entrega" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Notas</label>
                            <textarea name="notas_entrega" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('mascotas.index') }}" class="btn" style="background-color: gray; color:white; flex:1;">
                                Cancelar
                            </a>

                            <button type="submit" class="btn" style="background-color: green; color:white; flex:2;">
                                Publicar en Adopción
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection