@extends('layouts.app')

@section('title', 'Realizar Pago - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="text-center mb-4">
                    <i class="bi bi-credit-card" style="font-size: 3rem;"></i>
                    <h1 class="fw-bold mt-2" style="color: var(--pp-primary);">Realiza tu pago</h1>
                    <p class="text-muted">Paso 2 de 2 — Confirma tu suscripción mensual</p>
                </div>

                <div class="auth-card">

                    {{-- Resumen del perfil --}}
                    <div class="d-flex align-items-center gap-3 p-3 mb-4 rounded-3"
                         style="background: var(--bs-light, #f8f9fa); border: 1px solid var(--bs-border-color, #dee2e6);">
                        @if($perfil->logo)
                            <img src="{{ asset('storage/' . $perfil->logo) }}"
                                 alt="{{ $perfil->nombre_negocio }}"
                                 class="rounded-circle"
                                 style="width: 56px; height: 56px; object-fit: cover;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                 style="width: 56px; height: 56px; font-size: 1.5rem; background: var(--pp-primary);">
                                {{ mb_substr($perfil->nombre_negocio, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <div class="fw-semibold">{{ $perfil->nombre_negocio }}</div>
                            <div class="text-muted small">{{ $perfil->tipo_negocio?->etiqueta() }}</div>
                        </div>
                        <div class="ms-auto text-end">
                            <div class="fw-bold fs-5" style="color: var(--pp-primary);">${{ number_format($monto, 2) }} MXN</div>
                            <div class="text-muted small">/ mes</div>
                        </div>
                    </div>

                    {{-- Referencia de pago --}}
                    <div class="alert alert-info d-flex align-items-center gap-3 mb-4">
                        <i class="bi bi-bookmark-check" style="font-size: 1.5rem;"></i>
                        <div>
                            <div class="fw-semibold">Tu referencia de pago:</div>
                            <div class="font-monospace fs-5 fw-bold">{{ $referencia }}</div>
                            <div class="small text-muted">Inclúyela en la descripción de tu transferencia u OXXO</div>
                        </div>
                    </div>

                    {{-- Instrucciones de pago --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="p-3 rounded-3 h-100" style="background: #f0f7f4; border: 1px solid #b2dfdb;">
                                <div class="fw-semibold mb-2 d-flex align-items-center gap-1">
                                    <i class="bi bi-bank"></i>
                                    Transferencia / SPEI
                                </div>
                                <div class="small">
                                    <div><span class="text-muted">Banco:</span> <strong>BBVA</strong></div>
                                    <div><span class="text-muted">CLABE:</span> <strong>012 345 678 901 234 56</strong></div>
                                    <div><span class="text-muted">Titular:</span> <strong>PatitasPerdidas S.A.</strong></div>
                                    <div class="mt-2"><span class="text-muted">Concepto:</span> <strong class="font-monospace">{{ $referencia }}</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background: #fff8e1; border: 1px solid #ffe082;">
                                <div class="fw-semibold mb-2 d-flex align-items-center gap-1">
                                    <i class="bi bi-shop"></i>
                                    Pago en OXXO
                                </div>
                                <div class="small">
                                    <p>Solicita el servicio <strong>OXXO Pay</strong> y proporciona tu referencia:</p>
                                    <div class="font-monospace fw-bold fs-6 text-center py-2"
                                         style="background: white; border-radius: 6px; letter-spacing: 2px;">
                                        {{ $referencia }}
                                    </div>
                                    <p class="mt-2 mb-0 text-muted">Monto: <strong>${{ number_format($monto, 2) }} MXN</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Formulario para subir comprobante --}}
                    <form action="{{ route('comercial.procesar-pago', $perfil) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">
                                Método de pago utilizado <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('metodo_pago') is-invalid @enderror"
                                    id="metodo_pago" name="metodo_pago" required>
                                <option value="">Selecciona...</option>
                                <option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>
                                    Transferencia bancaria / SPEI
                                </option>
                                <option value="oxxo" @selected(old('metodo_pago') === 'oxxo')>
                                    Pago en OXXO
                                </option>
                            </select>
                            @error('metodo_pago')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="comprobante" class="form-label">
                                Comprobante de pago
                                <small class="text-muted">(opcional pero acelera la revisión)</small>
                            </label>
                            <input type="file"
                                   class="form-control @error('comprobante') is-invalid @enderror"
                                   id="comprobante" name="comprobante"
                                   accept="image/jpeg,image/jpg,image/png,application/pdf">
                            <div class="form-text">JPG, PNG o PDF · máx. 4MB</div>
                            @error('comprobante')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('comercial.formulario') }}" class="btn btn-link text-muted">← Volver</a>
                            <button type="submit" class="btn btn-primary px-5 d-inline-flex align-items-center gap-2">
                                <span>Ya pagué, enviar solicitud</span>
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </div>

                    </form>

                </div>

                <p class="text-center text-muted small mt-3">
                    Tu perfil será activado en un plazo de <strong>24–48 horas hábiles</strong>
                    una vez que verifiquemos tu pago.
                </p>

            </div>
        </div>
    </div>
</div>
@endsection
